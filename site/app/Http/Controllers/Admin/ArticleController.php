<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('admin.articles.index', [
            'articles' => Article::orderBy('sort_order')->orderByDesc('published_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', ['article' => new Article(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Article::create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('painel.articles.index')->with('flash.banner', 'Artigo criado.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', ['article' => $article]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $article->update($this->validated($request, $article));

        return redirect()->route('painel.articles.index')->with('flash.banner', 'Artigo atualizado.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()->route('painel.articles.index')->with('flash.banner', 'Artigo excluído.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?Article $article = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $image = $article?->image;
        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file')->store('artigos', 'public');
        } elseif ($request->filled('image_url')) {
            $image = $data['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $image = null;
        }

        if ($article && $request->input('title') !== $article->title) {
            $article->slug = null; // regenera o endereço a partir do novo título
        }

        return [
            'title' => $data['title'],
            'category' => $data['category'] ?? null,
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'] ?? null,
            'image' => $image,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
