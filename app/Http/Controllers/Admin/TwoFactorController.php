<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\Totp;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TwoFactorController extends Controller {
    public function index(Request $r) {
        $user = $r->user();
        $secret = null; $uri = null;
        if (!$user->hasTwoFactor()) {
            $secret = session('tfa_pending') ?: tap(Totp::secret(), fn ($s) => session(['tfa_pending' => $s]));
            $uri = Totp::uri($secret, $user->email, config('app.name', 'Nawartina'));
        }
        return view('admin.security', ['enabled' => $user->hasTwoFactor(), 'secret' => $secret, 'uri' => $uri, 'codes' => session('tfa_codes')]);
    }

    public function enable(Request $r) {
        $r->validate(['otp' => 'required|string|max:10']);
        $secret = session('tfa_pending');
        if (!$secret || !Totp::verify($secret, $r->otp)) return back()->withErrors(['otp' => 'Code incorrect. Vérifiez l’heure de votre téléphone et réessayez.']);
        $plain = collect(range(1, 8))->map(fn () => strtoupper(Str::random(5) . '-' . Str::random(5)))->all();
        $r->user()->forceFill([
            'two_factor_secret' => $secret, 'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => array_map(fn ($c) => hash('sha256', preg_replace('/\s+/', '', $c)), $plain),
        ])->save();
        session()->forget('tfa_pending');
        session()->flash('tfa_codes', $plain);
        ActivityLog::record('Double authentification activée');
        return redirect()->route('admin.security.edit')->with('ok', 'Double authentification activée.');
    }

    public function disable(Request $r) {
        $r->validate(['current_password' => ['required', 'current_password'], 'otp' => 'required|string|max:10']);
        if (!Totp::verify($r->user()->two_factor_secret, $r->otp)) return back()->withErrors(['otp' => 'Code incorrect.']);
        $r->user()->forceFill(['two_factor_secret' => null, 'two_factor_confirmed_at' => null, 'two_factor_recovery_codes' => null])->save();
        ActivityLog::record('Double authentification désactivée');
        return redirect()->route('admin.security.edit')->with('ok', 'Double authentification désactivée.');
    }
}
