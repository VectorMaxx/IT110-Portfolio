<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Add sample projects to an empty portfolio.
     */
    public function run(): void
    {
        if (Project::query()->exists()) {
            return;
        }

        Project::create([
            'title' => '[Sample] University Store Finder',
            'description' => 'Replace this with a real project. Say what it does, who it is for, and which part you built.',
            'category' => 'Web App',
            'project_url' => 'https://example.com/store-finder',
        ]);

        Project::create([
            'title' => '[Sample] HTML and CSS Portfolio',
            'description' => 'Replace this with a real project. One or two sentences are enough for visitors to understand it.',
            'category' => 'UI/UX Design',
            'project_url' => null,
        ]);
    }
}
