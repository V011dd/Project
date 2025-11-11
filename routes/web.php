<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/projects', function () {
    $projects = [
        1 => [
            'id' => 1,
            'title' => 'E-Commerce Website',
            'description' => 'Website e-commerce lengkap dengan sistem pembayaran dan manajemen inventory.',
            'full_description' => 'Sebuah platform e-commerce yang dikembangkan menggunakan Laravel dan Vue.js. Fitur termasuk sistem pembayaran terintegrasi, manajemen produk, keranjang belanja, dan dashboard admin untuk monitoring penjualan.',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Bootstrap', 'REST API'],
            'image' => 'https://via.placeholder.com/800x400',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'PT. Toko Online Indonesia',
            'duration' => '3 Bulan',
            'category' => 'Web Development'
        ],
        2 => [
            'id' => 2,
            'title' => 'Mobile App Dashboard',
            'description' => 'Dashboard admin untuk aplikasi mobile dengan analytics dan reporting.',
            'full_description' => 'Dashboard analytics yang memberikan insight mendalam tentang penggunaan aplikasi mobile. Menyediakan data real-time, grafik interaktif, dan reporting otomatis untuk membantu pengambilan keputusan bisnis.',
            'technologies' => ['React', 'Node.js', 'MongoDB', 'Express.js', 'Chart.js'],
            'image' => 'https://via.placeholder.com/800x400/007bff/ffffff',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'Startup Fintech',
            'duration' => '2 Bulan',
            'category' => 'Dashboard & Analytics'
        ],
        3 => [
            'id' => 3,
            'title' => 'Company Profile',
            'description' => 'Website company profile dengan CMS custom dan responsive design.',
            'full_description' => 'Website company profile yang dilengkapi dengan CMS custom untuk memudahkan update konten. Design responsive yang optimal di semua device dan integrasi dengan social media platforms.',
            'technologies' => ['Laravel', 'Bootstrap', 'MySQL', 'JavaScript', 'jQuery'],
            'image' => 'https://via.placeholder.com/800x400/28a745/ffffff',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'CV. Maju Jaya Abadi',
            'duration' => '1 Bulan',
            'category' => 'Company Website'
        ]
    ];
    
    return view('pages.projects', compact('projects'));
})->name('projects');

Route::get('/projects/{id}', function ($id) {
    $projects = [
        1 => [
            'id' => 1,
            'title' => 'E-Commerce Website',
            'description' => 'Website e-commerce lengkap dengan sistem pembayaran dan manajemen inventory.',
            'full_description' => 'Sebuah platform e-commerce yang dikembangkan menggunakan Laravel dan Vue.js. Fitur termasuk sistem pembayaran terintegrasi, manajemen produk, keranjang belanja, dan dashboard admin untuk monitoring penjualan.',
            'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Bootstrap', 'REST API'],
            'image' => 'https://via.placeholder.com/800x400',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'PT. Toko Online Indonesia',
            'duration' => '3 Bulan',
            'category' => 'Web Development'
        ],
        2 => [
            'id' => 2,
            'title' => 'Mobile App Dashboard',
            'description' => 'Dashboard admin untuk aplikasi mobile dengan analytics dan reporting.',
            'full_description' => 'Dashboard analytics yang memberikan insight mendalam tentang penggunaan aplikasi mobile. Menyediakan data real-time, grafik interaktif, dan reporting otomatis untuk membantu pengambilan keputusan bisnis.',
            'technologies' => ['React', 'Node.js', 'MongoDB', 'Express.js', 'Chart.js'],
            'image' => 'https://via.placeholder.com/800x400/007bff/ffffff',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'Startup Fintech',
            'duration' => '2 Bulan',
            'category' => 'Dashboard & Analytics'
        ],
        3 => [
            'id' => 3,
            'title' => 'Company Profile',
            'description' => 'Website company profile dengan CMS custom dan responsive design.',
            'full_description' => 'Website company profile yang dilengkapi dengan CMS custom untuk memudahkan update konten. Design responsive yang optimal di semua device dan integrasi dengan social media platforms.',
            'technologies' => ['Laravel', 'Bootstrap', 'MySQL', 'JavaScript', 'jQuery'],
            'image' => 'https://via.placeholder.com/800x400/28a745/ffffff',
            'demo_url' => '#',
            'github_url' => '#',
            'client' => 'CV. Maju Jaya Abadi',
            'duration' => '1 Bulan',
            'category' => 'Company Website'
        ]
    ];

    if (!array_key_exists($id, $projects)) {
        abort(404, 'Project tidak ditemukan');
    }

    $project = $projects[$id];
    return view('pages.project-detail', compact('project'));
})->name('project.detail');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');