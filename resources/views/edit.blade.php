@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h2>Edit Project</h2>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input
                type="text"
                name="title"
                class="form-control"
                value="{{ $project->title }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea
                name="description"
                class="form-control"
                rows="5">{{ $project->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Link</label>
            <input
                type="text"
                name="link"
                class="form-control"
                value="{{ $project->link }}">
        </div>

        <button class="btn btn-success">
            Update
        </button>

    </form>

</div>

@endsection