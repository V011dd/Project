<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    public function home()
    {
        return view('pages.home');
    }

    public function projects()
    {
        $projects = $this->getProjects();
        return view('pages.projects', compact('projects'));
    }

    public function projectDetail($id)
    {
        $projects = $this->getProjects();
        
        // Cari project berdasarkan ID
        $project = collect($projects)->firstWhere('id', $id);
        
        if (!$project) {
            abort(404);
        }

        return view('pages.project-detail', compact('project'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    private function getProjects()
    {
        return [
            [
                'id' => 1,
                'title' => 'Website Portofolio Pribadi',
                'description' => 'Website pribadi untuk menampilkan karya dan pengalaman saya sebagai web designer.',
                'full_description' => 'Sebuah platform e-commerce yang dikembangkan menggunakan Laravel dan Vue.js. Fitur termasuk sistem pembayaran multiple gateway, manajemen produk, keranjang belanja, dan dashboard admin yang lengkap.',
                'detailed_description' => '<p>Platform e-commerce ini dibangun dengan architecture modern yang scalable. Beberapa fitur utama yang diimplementasikan:</p>
                <ul>
                    <li>Sistem pembayaran terintegrasi dengan Midtrans dan PayPal</li>
                    <li>Manajemen inventory real-time</li>
                    <li>Customer relationship management (CRM)</li>
                    <li>Analytics dan reporting dashboard</li>
                    <li>Multi-vendor support</li>
                    <li>Mobile-responsive design</li>
                </ul>
                <p>Project ini berhasil meningkatkan conversion rate sebesar 40% dan mengurangi operational cost sebesar 25%.</p>',
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Bootstrap', 'Redis', 'Webpack'],
                'image' => 'https://via.placeholder.com/300x200/007bff/ffffff?text=E-Commerce',
                'images' => [
                    'https://via.placeholder.com/800x400/007bff/ffffff?text=E-Commerce+1',
                    'https://via.placeholder.com/800x400/28a745/ffffff?text=E-Commerce+2',
                    'https://via.placeholder.com/800x400/dc3545/ffffff?text=E-Commerce+3'
                ],
                'demo_url' => '#',
                'github_url' => '#',
                'client' => 'PT. Toko Online Indonesia',
                'duration' => '3 Bulan',
                'category' => 'Web Development',
                'status' => 'Completed',
                'launch_date' => 'Januari 2024'
            ],
            [
                'id' => 2,
                'title' => 'Mobile App Dashboard',
                'description' => 'Dashboard admin untuk aplikasi mobile dengan analytics dan reporting.',
                'full_description' => 'Dashboard analytics real-time untuk aplikasi mobile dengan fitur tracking user behavior, revenue reporting, dan performance monitoring.',
                'detailed_description' => '<p>Dashboard ini memberikan insight yang komprehensif tentang performa aplikasi mobile. Fitur yang diimplementasikan:</p>
                <ul>
                    <li>Real-time user analytics</li>
                    <li>Revenue tracking dan forecasting</li>
                    <li>User behavior analysis</li>
                    <li>Push notification management</li>
                    <li>Performance monitoring</li>
                    <li>Custom report generator</li>
                </ul>
                <p>Dashboard ini membantu client dalam mengambil keputusan data-driven dan meningkatkan user engagement sebesar 60%.</p>',
                'technologies' => ['React', 'Node.js', 'MongoDB', 'Express.js', 'Chart.js', 'Socket.io'],
                'image' => 'https://via.placeholder.com/300x200/dc3545/ffffff?text=Dashboard',
                'images' => [
                    'https://via.placeholder.com/800x400/dc3545/ffffff?text=Dashboard+1',
                    'https://via.placeholder.com/800x400/ffc107/000000?text=Dashboard+2',
                    'https://via.placeholder.com/800x400/17a2b8/ffffff?text=Dashboard+3'
                ],
                'demo_url' => '#',
                'github_url' => '#',
                'client' => 'Startup Fintech',
                'duration' => '2 Bulan',
                'category' => 'Dashboard',
                'status' => 'Completed',
                'launch_date' => 'Desember 2023'
            ],
            [
                'id' => 3,
                'title' => 'Company Profile',
                'description' => 'Website company profile dengan CMS custom dan responsive design.',
                'full_description' => 'Website company profile dengan CMS custom yang memungkinkan client untuk mengupdate konten dengan mudah.',
                'detailed_description' => '<p>Website company profile yang elegan dan profesional dengan fitur-fitur:</p>
                <ul>
                    <li>Custom CMS untuk easy content management</li>
                    <li>Blog system dengan kategori dan tags</li>
                    <li>Image gallery dan portfolio showcase</li>
                    <li>Contact form dengan email integration</li>
                    <li>SEO optimized structure</li>
                    <li>Fast loading time</li>
                </ul>
                <p>Website ini membantu client dalam meningkatkan online presence dan generate lebih banyak leads.</p>',
                'technologies' => ['Laravel', 'Bootstrap', 'MySQL', 'JavaScript', 'Summernote', 'SEO'],
                'image' => 'https://via.placeholder.com/300x200/28a745/ffffff?text=Company+Profile',
                'images' => [
                    'https://via.placeholder.com/800x400/28a745/ffffff?text=Company+1',
                    'https://via.placeholder.com/800x400/6f42c1/ffffff?text=Company+2',
                    'https://via.placeholder.com/800x400/fd7e14/ffffff?text=Company+3'
                ],
                'demo_url' => '#',
                'github_url' => '#',
                'client' => 'CV. Maju Jaya Abadi',
                'duration' => '1 Bulan',
                'category' => 'Company Website',
                'status' => 'Completed',
                'launch_date' => 'November 2023'
            ]
        ];
    }
}