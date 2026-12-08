<?php

namespace App\Contents;

class SEO {

    /**
     * Page Enumeration for SEO purposes.
     */
    const PAGES = [
        'HOME' => 'home',
        'CONTACT' => 'contact'
    ];

    /**
     * Array of SEO Contents for each page.
     */
    const CONTENTS = [
        'home' => [
            [
                'locale' => 'en',
                'title' => 'Galaxy Traco | Home Page',
                'description' => 'Welcome to our home page.'
            ],
            [
                'locale' => 'id',
                'title' => 'Galaxy Traco | Halaman Utama',
                'description' => 'Selamat datang di halaman utama kami.'
            ],
            [
                'locale' => 'zh',
                'title' => 'Galaxy Traco | 主页',
                'description' => '欢迎来到我们的主页。'
            ]
        ],
        'contact' => [
            [
                'locale' => 'en',
                'title' => 'Galaxy Traco | Contact Us',
                'description' => 'Get in touch with us.'
            ],
            [
                'locale' => 'id',
                'title' => 'Galaxy Traco | Hubungi Kami',
                'description' => 'Hubungi kami.'
            ],
            [
                'locale' => 'zh',
                'title' => 'Galaxy Traco | 联系我们',
                'description' => '与我们联系。'
            ]
        ]
    ];

    /**
     * Get the SEO content for a given page.
     *
     * @param string $page The page constant.
     * @return array The SEO content array with 'title' and 'description'.
     */
    public static function getContent(string $page): array {
        $locale = app()->getLocale();
        $contents = self::CONTENTS[$page] ?? [];
        foreach ($contents as $content) {
            if ($content['locale'] === $locale) {
                return $content;
            }
        }

        // Fallback to the first available content if no match is found.
        return $contents[0] ?? [];
    }

}
