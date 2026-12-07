<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\ContentItem;
use App\Models\Vacancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $items = ContentItem::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')
            ->get()
            ->groupBy('section');

        return view('site.home', [
            'items' => $items,
            'vacancies' => Vacancy::visible()->with('company')->get(),
            'articles' => Article::published()->take(3)->get(),
        ]);
    }

    public function articles(): View
    {
        return view('site.articles', [
            'articles' => Article::published()->paginate(9),
        ]);
    }

    public function article(Article $article): View
    {
        abort_unless($article->is_published, 404);

        return view('site.article', ['article' => $article]);
    }

    public function vacancy(Vacancy $vacancy): View
    {
        abort_unless(Vacancy::visible()->whereKey($vacancy->id)->exists(), 404);

        return view('site.vacancy', ['vacancy' => $vacancy->load('company')]);
    }

    public function contact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data);

        return redirect(url('/').'#contato')->with('contato_ok', true);
    }
}
