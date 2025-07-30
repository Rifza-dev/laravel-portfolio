@extends('admin.layout.app')

@section('content')
    <div style="max-width: 700px; margin: 0 auto; margin-top: -50px; padding: 20px;">
        <h2 style="margin-top: 0px; color: black; text-align: center; font-weight: 1000">{{ isset($blog) ? 'Edit Blog' : 'Add New Blog' }}</h2>

        <form action="{{ isset($blog) ? route('admin.blogs.update', $blog->id) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($blog)) @method('PUT') @endif
            <div style="margin-bottom: 15px;">
                <label style="color:#000;" for="title">Title:</label>
                <input type="text" name="title" id="title" value="{{ old('title', $blog->title ?? '') }}" required style="width: 100%; padding: 8px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="color:#000;" for="content">Content:</label>
                <textarea id="content" name="content" rows="6" style="color: black; width: 100%;">
        {{ old('content', $blog->content ?? '') }}
    </textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="color:#000;" for="thumbnail">Thumbnail:</label>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*" >
            </div>

            <button type="submit" style="padding: 10px 20px; background-color: #007BFF; color: white; border: none; border-radius: 4px;">
                Submit
            </button>
        </form>
    </div>
    <div style="padding: 50px; background-color: #232323; color: white;">
        <h1 style="text-align: center; font-weight: 1000;   font-size: 3rem">All Blogs</h1>

        @foreach($blogs as $index => $blog)
            <div style="margin: 30px 0; border: 1px solid white; padding: 20px;">
                <h3>Blog {{ $index + 1 }}</h3>
                <p><strong>Name:</strong> {{ $blog->title }}</p>
                <p><strong>content:</strong> {!! nl2br($blog->content) !!} </p>

                <a href="{{ route('admin.blogs.edit', $blog->id) }}" style="margin-right: 10px; color: white; background-color: #007BFF; padding: 5px 15px; border-radius: 4px;">Edit</a>

                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" style="color: white; background-color: red; padding: 5px 15px; border: none; border-radius: 4px;">
                        Delete
                    </button>
                </form>
            </div>
        @endforeach
    </div>

{<!-- Summernote CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

    <!-- Summernote JS -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#content').summernote({
                height: 350,   // set editor height
                width: 725 ,

                placeholder: 'Write your blog content here...',
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });
    </script>

@endsection
