<?php

    namespace App\Http\Controllers\Admin;

    use App\Http\Controllers\Controller;
    use App\Models\Blog;
    use Illuminate\Http\Request;

    class BlogController extends Controller
    {
        public function index()
        {
            return view('admin.blogs.add', [
                'blogs' => Blog::latest()->get()
            ]);
        }

        public function store(Request $request)
        {
            $path = $request->file('thumbnail')->store('uploads', 'public');

            Blog::create([
                'title' => $request->title,
                'content' => $request->get('content'),
                'thumbnail' => $path,
            ]);

            return redirect()->back()->with('success', 'Blog created.');
        }
        /**
         * Show the form for editing the specified resource.
         */
        public function edit(Blog $blog)
        {
            $blogs = Blog::latest()->get();
            return view('admin.blogs.add', compact('blog', 'blogs'));
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, Blog $blog)
        {
            $data = $request->except('thumbnail');
            if ($request->hasFile('thumbnail')) {
                $data['thumbnails'] = $request->file('thumbnail')->store('uploads', 'public');
            }
            $blog->update($data);
            $blogs = Blog::latest()->get();
            return view('admin.blogs.add', compact('blogs'));

        }

        /**
         * Remove the specified resource from storage.
         */
        public function destroy(Blog $blog)
        {
            $blog->delete();
            return redirect()->back();
        }
    }
