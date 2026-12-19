<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Subscriber;
class SubscriberController extends Controller {
    public function index() { return view('admin.subscribers', ['subscribers' => Subscriber::latest()->paginate(30), 'total' => Subscriber::count()]); }
    public function destroy(Subscriber $subscriber) { $subscriber->delete(); return back()->with('ok', 'Abonné supprimé.'); }
    public function export() {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['email', 'date_inscription'], ';');
            Subscriber::orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $s) fputcsv($out, [$s->email, $s->created_at?->format('Y-m-d H:i')], ';');
            });
            fclose($out);
        }, 'newsletter-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
