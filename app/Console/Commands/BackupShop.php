<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class BackupShop extends Command {
    protected $signature = 'shop:backup {--keep=14 : nombre de sauvegardes à conserver}';
    protected $description = 'Sauvegarde la base de données (PostgreSQL ou SQLite) et les photos envoyées.';

    public function handle(): int {
        $dir = storage_path('app/backups');
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        $stamp = date('Ymd-His');
        $conn = config('database.default');
        $cfg = config("database.connections.$conn");

        if (($cfg['driver'] ?? '') === 'pgsql') {
            $file = "$dir/db-$stamp.sql.gz";
            $gz = gzopen($file, 'wb9');
            $p = new Process(['pg_dump', '--no-owner', '--no-privileges', '-h', $cfg['host'], '-p', (string) $cfg['port'], '-U', $cfg['username'], $cfg['database']], null, ['PGPASSWORD' => $cfg['password'] ?? '', 'PGSSLMODE' => $cfg['sslmode'] ?? 'prefer'], null, 600);
            $p->run(function ($type, $buffer) use ($gz) { if ($type === Process::OUT) gzwrite($gz, $buffer); });
            gzclose($gz);
            if (!$p->isSuccessful()) { @unlink($file); $this->error('pg_dump a échoué : ' . trim($p->getErrorOutput()) . ' (installez postgresql-client).'); return self::FAILURE; }
            $this->info("Base sauvegardée : $file");
        } elseif (($cfg['driver'] ?? '') === 'sqlite' && is_file($cfg['database'])) {
            $file = "$dir/db-$stamp.sqlite";
            copy($cfg['database'], $file);
            $this->info("Base sauvegardée : $file");
        } else {
            $this->warn('Pilote de base non géré : sauvegarde de la base ignorée.');
        }

        $pub = storage_path('app/public');
        if (config('shop.disk') === 'public' && is_dir($pub) && class_exists(\ZipArchive::class)) {
            $zipFile = "$dir/photos-$stamp.zip";
            $zip = new \ZipArchive();
            if ($zip->open($zipFile, \ZipArchive::CREATE) === true) {
                $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($pub, \FilesystemIterator::SKIP_DOTS));
                foreach ($it as $f) if ($f->isFile()) $zip->addFile($f->getPathname(), substr($f->getPathname(), strlen($pub) + 1));
                $zip->close();
                $this->info("Photos sauvegardées : $zipFile");
            }
        }

        foreach (['db-*', 'photos-*'] as $pattern) {
            $files = glob("$dir/$pattern") ?: [];
            rsort($files);
            foreach (array_slice($files, (int) $this->option('keep')) as $old) @unlink($old);
        }
        return self::SUCCESS;
    }
}
