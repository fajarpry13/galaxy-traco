<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Contents\SEO;
use App\Models\VideoProfile;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        $seoContent = SEO::getContent(SEO::PAGES['HOME']);

        $articles = Article::published()
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($article) {
                $img = $article->image ?? '';

                if (!filter_var($img, FILTER_VALIDATE_URL) && !str_starts_with($img, 'assets/') && !str_starts_with($img, 'images/')) {
                    $imagePath = asset('storage/' . $img);
                } else {
                    $imagePath = asset($img);
                }

                return (object) [
                    'slug' => $article->slug,
                    'image' => $imagePath,
                    'title' => $article->title,
                    'description' => Str::limit(
                        trim(preg_replace('/\s+/', ' ', strip_tags(str_replace('<', ' <', $article->description)))),
                        160
                    ),
                ];
            })
            ->all();

        $hero = \App\Models\Home::first();

        $testimonials = \App\Models\Testimonial::latest()->get();

        $services = \App\Models\Service::latest()->get();

        $whyUs = \App\Models\WhyUs::orderBy('id', 'asc')->get();

        $workflow = \App\Models\Workflow::first() ?? new \App\Models\Workflow();

        $video = VideoProfile::latest()->first();

    preg_match('~(?:youtu\.be/|[?&]v=|/embed/|/shorts/|/live/)([\w-]{11})~', $video?->url_video ?? '', $match);
    $videoId = $match[1] ?? null;

    $videoFile = filled($video?->video_file) ? 'storage/' . $video->video_file : null;

        return view('pages.home', compact('articles', 'hero', 'seoContent','testimonials','services','whyUs','workflow','video','videoId','videoFile'));
    }
}