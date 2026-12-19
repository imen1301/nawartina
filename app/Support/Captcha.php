<?php
namespace App\Support;
use Illuminate\Http\Request;
/** Anti-robot léger : question simple + champ piège + délai minimum. Aucun service externe. */
class Captcha {
    public static function question(): string {
        $a = random_int(2, 9); $b = random_int(2, 9);
        session(['captcha_answer' => $a + $b, 'captcha_time' => time()]);
        return "$a + $b";
    }
    public static function passes(Request $r): bool {
        $answer = session()->pull('captcha_answer');
        $time = (int) session()->pull('captcha_time', 0);
        if ($r->filled('website')) return false;               // champ piège rempli par les robots
        if ($answer === null || time() - $time < 3) return false; // trop rapide
        return (int) $r->input('captcha') === (int) $answer;
    }
}
