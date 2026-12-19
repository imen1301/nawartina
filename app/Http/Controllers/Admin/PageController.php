<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class PageController extends Controller {
    public function index() { return view('admin.pages.index', ['pages' => Page::ordered()->get()]); }
    public function create() { return view('admin.pages.form', ['page' => new Page(['is_published' => true, 'footer_group' => 'about'])]); }
    public function edit(Page $page) { return view('admin.pages.form', ['page' => $page]); }
    private function rules(?Page $page = null): array {
        return [
            'title' => 'required|string|max:120', 'content' => 'nullable|string|max:60000',
            'slug' => ['nullable', 'alpha_dash', 'max:80', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'footer_group' => ['nullable', Rule::in(['care', 'about'])], 'position' => 'nullable|integer|min:0|max:999',
        ];
    }
    public function store(Request $r) {
        $d = $r->validate($this->rules());
        Page::create($this->data($d, $r));
        return redirect()->route('admin.pages.index')->with('ok', 'Page créée.');
    }
    public function update(Request $r, Page $page) {
        $d = $r->validate($this->rules($page));
        $page->update($this->data($d, $r, $page));
        return redirect()->route('admin.pages.index')->with('ok', 'Page enregistrée.');
    }
    public function destroy(Page $page) { $page->delete(); return back()->with('ok', 'Page supprimée.'); }
    private function data(array $d, Request $r, ?Page $page = null): array {
        return ['title' => $d['title'], 'content' => $d['content'] ?? '', 'slug' => Str::slug($d['slug'] ?? '') ?: ($page?->slug ?? Str::slug($d['title'])),
            'footer_group' => $d['footer_group'] ?? null, 'position' => (int) ($d['position'] ?? 0), 'is_published' => $r->boolean('is_published')];
    }
}
