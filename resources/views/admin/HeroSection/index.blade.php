@extends('admin.adminlayout')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4>Manage Hero Section Dynamic</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.HeroSection.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>Badge</label>
                    <input type="text" name="badge"
                           class="form-control"
                           value="{{ old('badge', $hero->badge ?? '') }}">
                </div>

                <div class="mb-3">
                    <label>Heading</label>
                    <input type="text" name="heading"
                           class="form-control"
                           value="{{ old('heading', $hero->heading ?? '') }}">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description"
                              class="form-control">{{ old('description', $hero->description ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Hero Section
                </button>

            </form>

        </div>
    </div>
</div>

@endsection