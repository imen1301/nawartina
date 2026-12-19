<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Media;
use Illuminate\Http\Request;
class SettingController extends Controller {
    public function edit() { return view('admin.settings', ['groups' => Setting::FIELDS, 'c' => Setting::content()]); }
    public function update(Request $r) {
        $rules = [];
        foreach (Setting::fields() as $k => [$label, $default, $type]) {
            $rules[$k] = match ($type) {
                'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:6144',
                'checkbox' => 'nullable',
                'number' => 'nullable|numeric|min:0|max:100000',
                'textarea' => 'nullable|string|max:600',
                default => 'nullable|string|max:300',
            };
        }
        $r->validate($rules);
        $current = Setting::content();
        foreach (Setting::fields() as $k => [$label, $default, $type]) {
            if ($type === 'image') {
                if ($r->hasFile($k)) {
                    Media::delete($current[$k]);
                    Setting::put($k, Media::store($r->file($k), 'homepage'));
                } elseif ($r->boolean('remove_' . $k) && $current[$k]) {
                    Media::delete($current[$k]);
                    Setting::put($k, null);
                }
            } elseif ($type === 'checkbox') {
                Setting::put($k, $r->boolean($k) ? '1' : '0');
            } elseif ($type === 'number') {
                Setting::put($k, (string) ($r->filled($k) ? $r->input($k) : $default));
            } else {
                Setting::put($k, (string) $r->input($k, ''));
            }
        }
        return back()->with('ok', 'Contenu enregistré.');
    }
    public function reset() {
        $keys = array_keys(array_filter(Setting::fields(), fn ($f) => $f[2] !== 'image'));
        Setting::whereIn('key', $keys)->delete();
        Setting::forget();
        return back()->with('ok', 'Textes remis par défaut (les photos sont conservées).');
    }
}
