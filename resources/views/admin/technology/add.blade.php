@extends('admin.layout.app')

@section('content')
    <div style="padding: 20px;margin-bottom: 100px; display: flex; justify-content: center;">
        <div style="background-color: black; color: white; width: 400px; padding: 30px; border-radius: 8px;">
            <h2 style="margin-top: 0px">{{ isset($technology) ? 'Edit Technology' : 'Add New Technology' }}</h2>
            <form action="{{ isset($technology) ? route('admin.technology.update', $technology->id) : route('admin.technology.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($technology)) @method('PUT') @endif

                <div style="margin: 10px 0;">
                    <label>Customer Name:</label>
                    <input type="text" name="name" value="{{ old('name', $technology->name ?? '') }}" required style="width: 100%;padding: 10px 0">
                </div>

                <div style="margin: 10px 0;">
                    <label>Thumbnail:</label>
                    <input type="file" name="thumbnail" multiple {{ isset($technology) ? '' : 'required' }} style="width: 100%;">
                </div>

                <button type="submit" style="margin-top: 10px; background-color: #007BFF; color: white; padding: 10px 20px; border: none; border-radius: 4px;">
                    {{ isset($technology) ? 'Update' : 'Submit' }}
                </button>
            </form>
        </div>
    </div>

    <div style="padding: 50px; background-color: #232323; color: white;">
        <h1 style="text-align: center; font-weight: 1000;   font-size: 3rem">All Technologies</h1>

        @foreach($technologies as $index => $technology)
            <div style="margin: 30px 0; border: 1px solid white; padding: 20px;">
                <h3>Technology {{ $index + 1 }}</h3>
                <p><strong>Name:</strong> {{ $technology->name }}</p>

                <a href="{{ route('admin.technology.edit', $technology->id) }}" style="margin-right: 10px; color: white; background-color: #007BFF; padding: 5px 15px; border-radius: 4px;">Edit</a>

                <form action="{{ route('admin.technology.destroy', $technology->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" style="color: white; background-color: red; padding: 5px 15px; border: none; border-radius: 4px;">
                        Delete
                    </button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
