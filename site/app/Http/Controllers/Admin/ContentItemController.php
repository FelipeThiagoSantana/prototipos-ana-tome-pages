<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContentItemController extends Controller
{
    public function index(string $section): View
    {
        $config = $this->section($section);

        return view('admin.items.index', [
            'section' => $section,
            'config' => $config,
            'sections' => config('site.sections'),
            'items' => ContentItem::section($section)->get(),
        ]);
    }

    public function create(string $section): View
    {
        return view('admin.items.form', [
            'section' => $section,
            'config' => $this->section($section),
            'item' => new ContentItem(['section' => $section, 'is_active' => true, 'sort_order' => ContentItem::where('section', $section)->max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request, string $section): RedirectResponse
    {
        $config = $this->section($section);
        ContentItem::create($this->validated($request, $config) + ['section' => $section]);

        return redirect()->route('painel.items.index', $section)->with('flash.banner', 'Item criado.');
    }

    public function edit(ContentItem $item): View
    {
        return view('admin.items.form', [
            'section' => $item->section,
            'config' => $this->section($item->section),
            'item' => $item,
        ]);
    }

    public function update(Request $request, ContentItem $item): RedirectResponse
    {
        $item->update($this->validated($request, $this->section($item->section)));

        return redirect()->route('painel.items.index', $item->section)->with('flash.banner', 'Item atualizado.');
    }

    public function destroy(ContentItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('painel.items.index', $item->section)->with('flash.banner', 'Item excluído.');
    }

    /** @return array<string, mixed> */
    private function section(string $section): array
    {
        $config = config("site.sections.$section");
        abort_unless($config, 404);

        return $config;
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, array $config): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:5000'],
            'list' => ['nullable', 'string', 'max:5000'],
            'url' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];

        if (($config['fields']['icon'][1] ?? null) === 'icon') {
            $rules['icon'] = ['required', Rule::in(array_keys(config('site.icons')))];
        }

        $fields = array_keys($config['fields']);
        $data = collect($request->validate(array_intersect_key($rules, array_flip([...$fields, 'sort_order']))))
            ->only([...$fields, 'sort_order'])
            ->all();

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        if (in_array('highlight', $fields, true)) {
            $data['highlight'] = $request->boolean('highlight');
        }

        return $data;
    }
}
