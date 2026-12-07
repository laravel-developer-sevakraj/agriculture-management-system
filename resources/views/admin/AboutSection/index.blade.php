@extends('admin.adminlayout')

@section('title', 'Manage About Section')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4>Manage About Section Dynamic</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.AboutSection.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label">About Image</label>

                    <input type="file" name="image" class="form-control">

                    @if($about && $about->image)
                        <img src="{{ asset('storage/'.$about->image) }}"
                             width="150"
                             class="mt-2 rounded">
                    @endif
                </div>

                <!-- Sub Heading -->
                <div class="mb-3">
                    <label class="form-label">Sub Heading</label>

                    <input type="text"
                           name="sub_heading"
                           class="form-control"
                           value="{{ old('sub_heading', $about->sub_heading ?? '') }}">
                </div>

                <!-- Heading -->
                <div class="mb-3">
                    <label class="form-label">Main Heading</label>

                    <input type="text"
                           name="heading"
                           class="form-control"
                           value="{{ old('heading', $about->heading ?? '') }}">
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description One</label>

                    <textarea name="description"
                              class="form-control"
                              rows="3">{{ old('description', $about->description ?? '') }}</textarea>
                </div>

                <!-- Description Two -->
                <div class="mb-3">
                    <label class="form-label">Description Two</label>

                    <textarea name="description_two"
                              class="form-control"
                              rows="3">{{ old('description_two', $about->description_two ?? '') }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">
                    Update About
                </button>

            </form>

        </div>
    </div>

</div>

@endsection