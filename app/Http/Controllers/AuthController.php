<?php
namespace App\Http\Controllers;
use App\Models\{ActivityLog, User};
use App\Support\{Captcha, Cart, Favorites, Totp};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, RateLimiter};
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r) {
        $c = $r->validate(['email' => 'required|email|max:190', 'password' => 'required|string|max:200']);
        $key = 'login:' . strtolower($c['email']) . '|' . $r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Trop de tentatives. Réessayez dans ' . RateLimiter::availableIn($key) . ' secondes.'])->onlyInput('email');
        }
        $user = User::where('email', strtolower($c['email']))->first();
        if (!$user || !Hash::check($c['password'], $user->password)) {
            RateLimiter::hit($key, 300);
            if ($user && $user->isAdmin()) ActivityLog::record('Échec de connexion (admin)', $user->email, $user->id);
            return back()->withErrors(['email' => 'Identifiants incorrects.'])->onlyInput('email');
        }
        RateLimiter::clear($key);
        if ($user->hasTwoFactor()) {
            $r->session()->regenerate();
            session(['tfa_user' => $user->id, 'tfa_remember' => $r->boolean('remember'), 'tfa_at' => time()]);
            return redirect()->route('two-factor');
        }
        return $this->finishLogin($r, $user, $r->boolean('remember'));
    }

    public function showTwoFactor() {
        abort_unless(session('tfa_user'), 404);
        return view('auth.two-factor');
    }

    public function verifyTwoFactor(Request $r) {
        $id = session('tfa_user');
        if (!$id || time() - (int) session('tfa_at', 0) > 600) { session()->forget(['tfa_user', 'tfa_remember', 'tfa_at']); return redirect()->route('login')->withErrors(['email' => 'Session expirée. Reconnectez-vous.']); }
        $r->validate(['otp' => 'required|string|max:20']);
        $key = 'tfa:' . $id . '|' . $r->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) return back()->withErrors(['otp' => 'Trop de tentatives. Réessayez plus tard.']);
        $user = User::findOrFail($id);
        $code = trim($r->otp);
        $ok = Totp::verify($user->two_factor_secret, $code);
        if (!$ok) { // code de secours
            $hash = hash('sha256', strtoupper(preg_replace('/\s+/', '', $code)));
            $codes = (array) $user->two_factor_recovery_codes;
            if (($i = array_search($hash, $codes, true)) !== false) {
                unset($codes[$i]); $user->forceFill(['two_factor_recovery_codes' => array_values($codes)])->save(); $ok = true;
                ActivityLog::record('Code de secours 2FA utilisé', null, $user->id);
            }
        }
        if (!$ok) { RateLimiter::hit($key, 300); ActivityLog::record('Échec du code 2FA', $user->email, $user->id); return back()->withErrors(['otp' => 'Code incorrect.']); }
        RateLimiter::clear($key);
        $remember = (bool) session('tfa_remember');
        session()->forget(['tfa_user', 'tfa_remember', 'tfa_at']);
        return $this->finishLogin($r, $user, $remember);
    }

    private function finishLogin(Request $r, User $user, bool $remember) {
        Auth::login($user, $remember);
        $r->session()->regenerate();
        Cart::mergeOnLogin($user);
        Favorites::mergeOnLogin($user);
        if ($user->isAdmin()) ActivityLog::record('Connexion admin', null, $user->id);
        return redirect()->intended($user->isAdmin() ? route('admin.dashboard') : route('shop.home'));
    }

    public function showRegister() { return view('auth.register', ['question' => Captcha::question()]); }

    public function register(Request $r) {
        $d = $r->validate([
            'name' => 'required|max:120', 'email' => 'required|email|max:190|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);
        if (!Captcha::passes($r)) return back()->withInput($r->except('password', 'password_confirmation'))->withErrors(['captcha' => 'Vérification anti-robot incorrecte. Réessayez.']);
        $user = User::create(['name' => $d['name'], 'email' => strtolower($d['email']), 'password' => $d['password'], 'role' => 'client']);
        Auth::login($user);
        $r->session()->regenerate();
        Cart::mergeOnLogin($user);
        Favorites::mergeOnLogin($user);
        return redirect()->route('shop.home')->with('ok', 'Bienvenue ! Votre compte a été créé.');
    }

    public function logout(Request $r) {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('shop.home');
    }
}
