<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Testimonial::create([
            'thumbnail' => 'uploads/1732089527535.JPG',
            'customer_name' => 'TOUQEER',
            'message' => 'i have been working with jhdvfkaj jhvfaj jhvafkj jhvsf jhhvf ajvjfhv  hevf jhavf  jhvsf avkfhvfhjdvf efjadvshfkuyaferi awe eiyfriyrf ry aiurff uiewf r'
        ]);
    }
}
