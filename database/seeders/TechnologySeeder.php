<?php


namespace Database\Seeders;

use App\Models\Technology;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    public function run(): void
    {
        $techs = ['Laravel', 'Vue.js', 'React', 'Node.js', 'Django', 'Bootstrap', 'PHP', 'MySQL'];

        foreach ($techs as $tech) {
            Technology::create(['name' => $tech, 'thumbnail'=> 'images/left-arrow-white.png']);
        }
    }
}
