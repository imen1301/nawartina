<?php
namespace App\Http\Controllers;
use App\Models\{ContactMessage, Page};
use App\Support\Captcha;
use Illuminate\Http\Request;
class PageController extends Controller {
    public function show(Page $page) {
        abort_unless($page->is_published, 404);
        return view('page', ['page' => $page]);
    }
    public function contact() { return view('contact', ['question' => Captcha::question()]); }
    public function send(Request $r) {
        $d = $r->validate([
            'name' => 'required|string|max:120', 'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:30', 'message' => 'required|string|min:10|max:2000',
        ]);
        if (!Captcha::passes($r)) return back()->withInput()->withErrors(['captcha' => 'Vérification anti-robot incorrecte. Réessayez.']);
        ContactMessage::create($d);
        return redirect()->route('contact')->with('ok', 'Merci ! Votre message a bien été envoyé. Nous vous répondons rapidement.');
    }
}
