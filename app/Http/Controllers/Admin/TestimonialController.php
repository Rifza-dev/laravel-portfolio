<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.add', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $path = $request->file('thumbnail')->store('uploads', 'public');

         Testimonial::create([
             'customer_name' => $request->get('customer_name'),
             'message' => $request->get('message'),
             'thumbnail' => $path,
         ]);
        return redirect()->back()->with('success', 'Testimonial added successfully!');
    }

    public function edit(Testimonial $testimonial)
    {
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.add', compact('testimonial', 'testimonials'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->except('thumbnail');
        if ($request->hasFile('thumbnail')) {
            $data['thumbnails'] = $request->file('thumbnail')->store('uploads', 'public');
        }
        $testimonial->update($data);
        $testimonials = Testimonial::latest()->get();
        return view('admin.testimonial.add', compact('testimonials'));
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->back()->with('success', 'Testimonial deleted successfully!');
    }
}
