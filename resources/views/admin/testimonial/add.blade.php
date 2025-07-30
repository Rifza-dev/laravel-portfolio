@extends('admin.layout.app')

@section('content')
    <div style="padding: 20px;margin-bottom: 100px; display: flex; justify-content: center;">
        <div style="background-color: black; color: white; width: 400px; padding: 30px; border-radius: 8px;">
            <h2 style="margin-top: 0px">{{ isset($testimonial) ? 'Edit Testimonial' : 'Add New Testimonial' }}</h2>
            <form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial->id) : route('admin.testimonials.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($testimonial)) @method('PUT') @endif

                <div style="margin: 10px 0;">
                    <label>Customer Name:</label>
                    <input type="text" name="customer_name" value="{{ old('name', $testimonial->customer_name ?? '') }}" required style="width: 100%;padding: 10px 0">
                </div>

                <div style="margin: 10px 0;">
                    <label>Thumbnail:</label>
                    <input type="file" name="thumbnail" multiple {{ isset($testimonial) ? '' : 'required' }} style="width: 100%;">
                </div>

                <div style="margin: 10px 0;">
                    <label>Message</label>
                    <textarea name="message" rows="5" style="width: 100%;padding: 50px 0" required>{{ old('description', $testimonial?->message ?? '') }}</textarea>
                </div>

                <button type="submit" style="margin-top: 10px; background-color: #007BFF; color: white; padding: 10px 20px; border: none; border-radius: 4px;">
                    {{ isset($testimonial) ? 'Update' : 'Submit' }}
                </button>
            </form>
        </div>
    </div>

    <div style="padding: 50px; background-color: #232323; color: white;">
        <h1 style="text-align: center; font-weight: 1000;   font-size: 3rem">All Testimonials</h1>

        @foreach($testimonials as $index => $testimonial)
            <div style="margin: 30px 0; border: 1px solid white; padding: 20px;">
                <h3>Testimonial {{ $index + 1 }}</h3>
                <p><strong>Name:</strong> {{ $testimonial->customer_name }}</p>
                <p><strong>Message</strong> {{ $testimonial->message }}</p>

                <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" style="margin-right: 10px; color: white; background-color: #007BFF; padding: 5px 15px; border-radius: 4px;">Edit</a>

                <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" style="display: inline;">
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
