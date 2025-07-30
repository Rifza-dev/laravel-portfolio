@extends('admin.layout.app')

    @section('content')
        <div style="padding: 20px;margin-top: -50px; display: flex; justify-content: center;">
            <div style="background-color: black; color: white; width: 400px; padding: 30px; border-radius: 8px;">
                <h2 style="margin-top: 0px">{{ isset($project) ? 'Edit Project' : 'Add New Project' }}</h2>
                <form action="{{ isset($project) ? route('admin.projects.update', $project->id) : route('admin.projects.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($project)) @method('PUT') @endif

                    <div style="margin: 10px 0;">
                        <label>Project Name:</label>
                        <input type="text" name="name" value="{{ old('name', $project->name ?? '') }}" required style="width: 100%;padding: 10px 0">
                    </div>

                    <div style="margin: 10px 0;">
                        <label>Project Link:</label>
                        <input type="text" name="link" value="{{ old('link', $project->link ?? '') }}" required style="width: 100%;padding: 10px 0">
                    </div>

                    <div style="margin: 10px 0;">
                        <label>Thumbnail:</label>
                        <input type="file" name="thumbnail[]" multiple {{ isset($project) ? '' : 'required' }} style="width: 100%;">
                    </div>

                    <div style="margin: 10px 0;">
                        <label>Technologies:</label>
                        <input type="text" name="technologies"
                               value="{{ old('technologies', isset($project) ? $project->technologies->pluck('name')->implode(',') : '') }}"
                               required style="width: 100%;">

                    </div>

                    <div style="margin: 10px 0;">
                        <label>Description:</label>
                        <textarea name="description" rows="5" style="width: 100%;padding: 50px 0" required>{{ old('description', $project?->description ?? '') }}</textarea>
                    </div>

                    <button type="submit" style="margin-top: 10px; background-color: #007BFF; color: white; padding: 10px 20px; border: none; border-radius: 4px;">
                        {{ isset($project) ? 'Update' : 'Submit' }}
                    </button>
                </form>
            </div>
        </div>

        <div style="padding: 50px; background-color: #232323; color: white;">
            <h1 style="text-align: center; font-weight: 1000;   font-size: 3rem">All Projects</h1>

            @foreach($projects as $index => $proj)
                <div style="margin: 30px 0; border: 1px solid white; padding: 20px;">
                    <h3>Project {{ $index + 1 }}</h3>

                    @if($proj->thumbnail)
                        @foreach($proj->thumbnail as $image)
                            <img src="{{ $image }}" style="height: 100px; margin: 5px;">
                        @endforeach
                    @endif

                    <p><strong>Name:</strong> {{ $proj->name }}</p>
                    <p><strong>Link:</strong> <a href="{{ $proj->link }}" target="_blank" style="color: #0af;">{{ $proj->link }}</a></p>
                    <p><strong>Technologies:</strong>@foreach($proj->technologies as $tech) {{$tech->name}} @endforeach</p>
                    <p><strong>Description:</strong> {{ $proj->description }}</p>

                    <a href="{{ route('admin.projects.edit', $proj->id) }}" style="margin-right: 10px; color: white; background-color: #007BFF; padding: 5px 15px; border-radius: 4px;">Edit</a>

                    <form action="{{ route('admin.projects.destroy', $proj->id) }}" method="POST" style="display: inline;">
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
