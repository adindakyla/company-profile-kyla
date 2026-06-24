@extends('layouts.admin')

@section('content')

<style>
.page-title{
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 4px;
    color: #111827;
}

.page-subtitle{
    font-size: 14px;
    color: #6b7280;
    margin-bottom: 20px;
}

.card-modern{
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    padding: 20px;
}

.form-label{
    font-weight: 500;
    font-size: 14px;
    color: #374151;
    margin-bottom: 6px;
}

.form-control,
.form-select{
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    padding: 10px 12px;
    font-size: 14px;
    transition: .2s;
}

.form-control:focus,
.form-select:focus{
    border-color: #111827;
    box-shadow: none;
}

.btn-submit{
    background: #111827;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 500;
    transition: .2s;
}

.btn-submit:hover{
    background: #000;
}

.btn-back{
    background: transparent;
    border: 1px solid #e5e7eb;
    padding: 10px 16px;
    border-radius: 8px;
    color: #374151;
    text-decoration: none;
}

.btn-back:hover{
    background: #f9fafb;
}
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h1 class="page-title">Edit Team</h1>
            <p class="page-subtitle">Update team information</p>
        </div>

        <a href="{{ route('teams.index') }}" class="btn-back">
            ← Back
        </a>

    </div>

    <div class="card-modern">

        <form action="{{ route('teams.update', $team->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- IMAGE -->
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if($team->image)
                    <small class="text-muted">Current image:</small><br>
                    <img src="{{ asset('storage/'.$team->image) }}"
                         width="120"
                         class="mt-2 rounded">
                @endif
            </div>

              <!-- NAME -->
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $team->name }}"
                       placeholder="Enter team name">
            </div>


            <!-- TITLE -->
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $team->title }}"
                       placeholder="Enter team title">
            </div>

          

            <!-- DESCRIPTION -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          rows="5"
                          class="form-control"
                          placeholder="Write your team content...">{{ $team->description }}</textarea>
            </div>

          

            <!-- BUTTONS -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn-submit">
                    Update team
                </button>

                <a href="{{ route('teams.index') }}" class="btn-back">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

@endsection