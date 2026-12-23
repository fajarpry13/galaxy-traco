<?php

namespace App\Livewire\Components;

use App\Models\Article;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

class ArticleFilter extends Component
{
    public $selectedMonth;        
    public $selectedArticleSlug;
    public $locale;

    public function mount($slug = null)
    {
        $this->locale = LaravelLocalization::getCurrentLocale();



        if (! $slug) {
            $first = $this->allArticles->first();

            if ($first) {
                return $this->redirectRoute('insight', ['slug' => $first->slug]);
            }

            return;
        }

        $article = $this->allArticles->first(
    fn ($a) => in_array($slug, $a->getTranslations('slug'), true)
);
abort_unless($article, 404);

        if ($slug !== $article->slug) {
            return $this->redirectRoute('insight', ['slug' => $article->slug]);
        }

        $this->selectedArticleSlug = $article->slug;
        $this->selectedMonth = $article->created_at->format('Y-m');
    }

    public function hydrate()
    {
        app()->setLocale($this->locale);
    }

    #[Computed]
    public function allArticles()
    {
        return Article::published()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    public function changeMonth($month)
    {
        $first = $this->allArticles->first(
            fn ($a) => $a->created_at->format('Y-m') === $month
        );

        if ($first) {
            return $this->redirectRoute('insight', ['slug' => $first->slug], navigate: true);
        }
    }

    public function selectArticle($slug)
    {
        return $this->redirectRoute('insight', ['slug' => $slug], navigate: true);
    }

    public function previousArticle()
    {
        return $this->goTo(1);
    }

    public function nextArticle()
    {
        return $this->goTo(-1);
    }

    private function goTo(int $step)
    {
        $all = $this->allArticles->values();
        $i = $all->search(fn ($a) => $a->slug === $this->selectedArticleSlug);
        $target = $i === false ? null : $all->get($i + $step);

        if ($target) {
            return $this->redirectRoute('insight', ['slug' => $target->slug], navigate: true);
        }
    }

    public function render()
    {
        $all = $this->allArticles->values();
        $i = $all->search(fn ($a) => $a->slug === $this->selectedArticleSlug);

        $prev = $i !== false ? $all->get($i + 1) : null;
        $next = $i !== false ? $all->get($i - 1) : null;

        return view('livewire.components.article-filter', [
            'months' => $all->map(fn ($a) => $a->created_at->format('Y-m'))->unique()->values(),
            'articles' => $all->filter(
                fn ($a) => $a->created_at->format('Y-m') === $this->selectedMonth
            )->values(),
            'currentArticle' => $i !== false ? $all[$i] : null,
            'hasPrevious' => (bool) $prev,
            'hasNext' => (bool) $next,
            'prevSlug' => $prev?->slug,
            'nextSlug' => $next?->slug,
            'locale' => $this->locale,
        ]);
    }
}