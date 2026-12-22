<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Add my projects to an empty portfolio.
     */
    public function run(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        // The last one is the newest, so it appears first on the portfolio.
        Project::create([
            'title' => 'EZBorrowing System',
            'description' => 'An equipment borrowing system for students and faculty. A custodian approves requests, records returns, marks damaged items and exports reports to Excel. Built with PHP and MySQL.',
            'category' => 'Web App',
            'project_url' => 'https://github.com/VectorMaxx/ITE18-Final-and-Midterm-Project',
            'technologies' => 'PHP, MySQL',
        ]);

        Project::create([
            'title' => 'HTML and CSS Portfolio',
            'description' => 'My earlier portfolio website, built with HTML and CSS. It has a menu that works on phones and sections for skills, education and contact.',
            'category' => 'UI/UX Design',
            'project_url' => 'https://github.com/VectorMaxx/portfolio-project',
            'technologies' => 'HTML, CSS',
        ]);

        Project::create([
            'title' => 'Debugging Depths',
            'description' => 'A role-playing game that teaches C programming, made with Unity as a capstone project. You can download it for Windows and Android.',
            'category' => 'Game',
            'project_url' => 'https://github.com/VectorMaxx/Capstone-Debugging-Depths-Gamedev',
            'technologies' => 'Unity, C#',
        ]);
    }
}
