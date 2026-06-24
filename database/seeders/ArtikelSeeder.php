<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'title' => 'Digital Transformation in Modern Recruitment',
                'categori' => 'digital-recruitment',
                'image' => '1.png',
                'description' => 'Companies are now adopting digital recruitment systems such as ATS and AI-based screening to speed up the hiring process, making it more efficient and effective.'
            ],
            [
                'title' => 'Workforce Management Strategies for SMEs',
                'categori' => 'workforce-management-sme',
                'image' => '2.png',
                'description' => 'Small and medium enterprises are increasingly focusing on structured workforce management to improve productivity and strengthen competitiveness in both local and global markets.'
            ],
            [
                'title' => 'The Importance of Employee Data Security in Digital HR',
                'categori' => 'hr-data-security',
                'image' => '3.png',
                'description' => 'Organizations must ensure the security of employee data such as contracts, salaries, and personal information by using secure and encrypted HRIS systems.'
            ],
            [
                'title' => 'Mobile HR Systems for Modern Workforce Management',
                'categori' => 'mobile-hr-system',
                'image' => 'home.png',
                'description' => 'Mobile-based HR applications help companies manage attendance, leave requests, and employee performance monitoring in real time with greater flexibility.'
            ],
            [
                'title' => 'The Role of HR in Improving Workforce Quality',
                'categori' => 'hr-development',
                'image' => 'about.png',
                'description' => 'HR departments play a key role in training, skill development, and enhancing employee competencies to prepare the workforce for modern industry challenges.'
            ]
        ];

        foreach ($artikels as $artikel) {
            Artikel::create($artikel);
        }
    }
}
