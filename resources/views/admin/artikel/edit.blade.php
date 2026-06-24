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
            <h1 class="page-title">Edit Article</h1>
            <p class="page-subtitle">Update article information</p>
        </div>

        <a href="{{ route('artikel.index') }}" class="btn-back">
            ← Back
        </a>

    </div>

    <div class="card-modern">

        <form action="{{ route('artikel.update', $artikel->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- IMAGE -->
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">

                @if($artikel->image)
                    <small class="text-muted">Current image:</small><br>
                    <img src="{{ asset('storage/'.$artikel->image) }}"
                         width="120"
                         class="mt-2 rounded">
                @endif
            </div>

            <!-- TITLE -->
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $artikel->title }}"
                       placeholder="Enter article title">
            </div>

            <!-- CATEGORY -->
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text"
                       name="categori"
                       class="form-control"
                       value="{{ $artikel->categori }}"
                       placeholder="e.g. Technology">
            </div>

            <!-- DESCRIPTION -->
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description"
                          rows="5"
                          class="form-control"
                          placeholder="Write your article content...">{{ $artikel->description }}</textarea>
            </div>

            <!-- STATUS -->
            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="draft" {{ $artikel->status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $artikel->status == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ $artikel->status == 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>

            <!-- BUTTONS -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn-submit">
                    Update Article
                </button>

                <a href="{{ route('artikel.index') }}" class="btn-back">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>

@endsection