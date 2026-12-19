<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
class AccountController extends Controller {
    public function edit() { return view('admin.account'); }
    public function update(Request $r) {
        $r->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers(), 'different:current_password'],
        ]);
        $r->user()->update(['password' => $r->password]);
        $r->session()->regenerate();
        return back()->with('ok', 'Mot de passe modifié.');
    }
}
