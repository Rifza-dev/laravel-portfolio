<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Project;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class homePageController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        $blogs = Blog::all();
        $testimonials = Testimonial::all();
        $technologies = Technology::all();

        return view('portfolio', compact('projects', 'blogs', 'testimonials', 'technologies'));
    }

}
