<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Fills the projects, services and settings tables with the content in
 * database/seeders/data/content.php. Safe to run more than once
 * (updates existing rows by slug / title / key instead of duplicating).
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $content = require __DIR__ . '/data/content.php';

        // Settings: everything except the services/projects lists
        foreach (collect($content)->except(['services', 'projects']) as $key => $value) {
            Setting::put($key, $value);
        }

        foreach ($content['services'] as $i => $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                [
                    'icon'       => $service['icon'],
                    'text'       => $service['text'],
                    'points'     => $service['points'] ?? [],
                    'is_active'  => true,
                    'sort_order' => $i + 1,
                ]
            );
        }

        foreach ($content['projects'] as $i => $project) {
            Project::updateOrCreate(
                ['slug' => $project['slug']],
                [
                    'title'        => $project['title'],
                    'category'     => $project['category'],
                    'device'       => $project['device'] ?? 'browser',
                    'client'       => $project['client'] ?? null,
                    'year'         => $project['year'] ?? null,
                    'image'        => $project['image'] ?? null,
                    'color_from'   => $project['colors'][0] ?? '#1e5bff',
                    'color_to'     => $project['colors'][1] ?? '#00d4ff',
                    'summary'      => $project['summary'],
                    'description'  => $project['description'] ?? null,
                    'tech'         => $project['tech'] ?? [],
                    'features'     => $project['features'] ?? [],
                    'is_featured'  => $i < 3,
                    'is_published' => true,
                    'sort_order'   => $i + 1,
                ]
            );
        }
    }
}
