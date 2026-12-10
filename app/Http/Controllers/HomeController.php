<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $siteName = 'KursusKu';

        $featured = [
            [
                'code' => 'WEB-01',
                'icon' => 'images/course-icons/web.webp',
                'name' => 'Web Dasar Banget',
                'description' => 'Belajar struktur HTML dan CSS dasar.',
            ],
            [
                'code' => 'PHP-01',
                'icon' => 'images/course-icons/php.webp',
                'name' => 'PHP Dasar',
                'description' => 'Belajar variabel, function, form, dan logika PHP.',
            ],
            [
                'code' => 'LAR-01',
                'icon' => 'images/course-icons/laravel.webp',
                'name' => 'Laravel Fundamental',
                'description' => 'Belajar route, controller, Blade, dan MVC.',
            ],
            [
                'code' => 'UI-01',
                'icon' => 'images/course-icons/ui.webp',
                'name' => 'UI Web Dasar',
                'description' => 'Belajar prinsip tampilan web yang rapi.',
            ],
        ];

        return view('home', compact('siteName', 'featured'));
    }
}