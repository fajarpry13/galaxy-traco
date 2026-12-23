@props(['article', 'locale', 'hasPrevious', 'hasNext', 'prevSlug' => null, 'nextSlug' => null])

<div class="bg-white p-8 shadow-sm space-y-6">
    <h1 class="text-2xl font-bold text-green-700 leading-snug"
        x-data="{ shown: false }"
        :class="shown ? 'opacity-100 duration-200 delay-200' : 'opacity-0 duration-200 delay-200'"
        x-intersect:enter.half="shown = true"
        x-intersect:leave.half="shown = false">
        {{ $article->getTranslation('title', $locale) }}
    </h1>

    <div class="text-sm text-gray-500 border-b border-gray-100 pb-4">
        {{ $article->created_at->locale($locale)->translatedFormat('D, j M Y') }} | {{ __('messages.posted_by') }} Admin
    </div>

    <div class="overflow-hidden rounded-lg">
        <img src="{{ $article->image_url ?? asset('assets/images/placeholder.png') }}"
             alt="{{ $article->getTranslation('title', $locale) }}"
             class="w-full h-auto object-cover aspect-[3/2]">
    </div>

    <div class="text-gray-700 leading-relaxed space-y-4 text-base"
        x-data="{ shown: false }"
        :class="shown ? 'opacity-100 duration-200 delay-200' : 'opacity-0 duration-200 delay-200'"
        x-intersect:enter.threshold.10="shown = true"
        x-intersect:leave.threshold.10="shown = false">
        {!! $article->getTranslation('description', $locale) !!}
    </div>

    <div class="relative flex justify-between flex-row">
        @if($prevSlug)
            <a href="{{ route('insight', ['slug' => $prevSlug]) }}" wire:navigate.hover class="btn-green">‹ Prev Article</a>
        @else
            <span class="btn-green opacity-50 cursor-not-allowed">‹ Prev Article</span>
        @endif

        @if($nextSlug)
            <a href="{{ route('insight', ['slug' => $nextSlug]) }}" wire:navigate.hover class="btn-green">Next Article ›</a>
        @else
            <span class="btn-green opacity-50 cursor-not-allowed">Next Article ›</span>
        @endif
    </div>
</div>