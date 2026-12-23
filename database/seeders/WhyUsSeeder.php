<?php

namespace Database\Seeders;

use App\Models\WhyUs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class WhyUsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = ['confident' => 'icon4', 'partnership' => 'icon5', 'improvement' => 'icon6', 'respons' => 'icon7'];

    foreach ($items as $key => $icon) {
        $path = "why-us/{$icon}.png";
        Storage::disk('public')->put($path, file_get_contents(public_path("assets/icons/{$icon}.png")));

        WhyUs::create([
            'title' => ['id' => __("messages.$key", [], 'id'), 'en' => __("messages.$key", [], 'en'), 'zh' => __("messages.$key", [], 'zh')],
            'description' => ['id' => __("messages.desc_$key", [], 'id'), 'en' => __("messages.desc_$key", [], 'en'), 'zh' => __("messages.desc_$key", [], 'zh')],
            'image' => $path,
        ]);
    }
    }
}
