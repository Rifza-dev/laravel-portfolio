<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Technology;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'name' => 'chatapp1',
                'thumbnails' => [
                    'uploads/1732359877655.webp',
                    'uploads/1732359877656.webp',
                    'uploads/1732359877657.webp',
                ],
                'link' => 'payment.ico',
                'technologies' => ['PHP', 'Laravel']
            ],
            [
                'name' => 'app1',
                'thumbnails' => [
                    'uploads/1732359975301.jpg',
                    'uploads/1732359975302.jpg',
                ],
                'link' => 'payment.ico',
                'technologies' => ['JavaScript', 'React']
            ],
            [
                'name' => 'paymint',
                'thumbnails' => [
                    'uploads/1732360005431.webp',
                    'uploads/1732360005432.webp',
                ],
                'link' => 'payment.ico',
                'technologies' => ['Node.js', 'Express']
            ],
            [
                'name' => 'chataapp1',
                'thumbnails' => [
                    'uploads/1732360032371.webp',
                ],
                'link' => 'payment.ico',
                'technologies' => ['PHP', 'MySQL']
            ],
        ];

        foreach ($projects as $data) {
            $project = Project::create([
                'name' => $data['name'],
                'thumbnails' => $data['thumbnails'],
                'link' => $data['link'],
            ]);

            $technologyIds = Technology::whereIn('name', $data['technologies'])->pluck('id');
            $project->technologies()->attach($technologyIds);
        }
    }
}
