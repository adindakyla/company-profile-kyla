@extends('layouts.admin')

@section('content')

<style>
.page-title{
    font-size: 26px;
    font-weight: 700;
    color: #111827;
    margin-bottom: 4px;
}

.page-subtitle{
    color: #6b7280;
    margin-bottom: 0;
    font-size: 14px;
}

.card-modern{
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
}

.table-modern{
    margin-bottom: 0;
}

.table-modern thead th{
    background: #f9fafb;
    border: none;
    font-weight: 600;
    color: #374151;
    padding: 14px;
    font-size: 14px;
}

.table-modern tbody td{
    padding: 14px;
    vertical-align: middle;
    border-color: #f3f4f6;
    font-size: 14px;
}

.table-modern tbody tr:hover{
    background: #f9fafb;
}

.article-image{
    width: 120px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}

.category-badge{
    background: #f3f4f6;
    color: #374151;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
}

.status-published{
    background: #ecfdf5;
    color: #065f46;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
}

.status-draft{
    background: #fffbeb;
    color: #92400e;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 12px;
}

.btn-add{
    background: #111827;
    border: none;
    color: white;
    border-radius: 8px;
    padding: 10px 18px;
    font-weight: 500;
}

.btn-add:hover{
    background: #000;
}

.btn-edit,
.btn-delete{
    border-radius: 6px;
    font-size: 13px;
    padding: 5px 10px;
}

.card-header-custom{
    background: #fff;
    border-bottom: 1px solid #f3f4f6;
    padding: 14px 16px;
}

.card-header-custom h5{
    margin: 0;
    font-weight: 600;
    font-size: 15px;
    color: #111827;
}

.empty-state{
    padding: 40px;
    text-align: center;
    color: #9ca3af;
    font-size: 14px;
}
</style>

<div class="container-fluid py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="page-title">Articles Management</h1>
            <p class="page-subtitle">Manage all articles and publication status.</p>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">

    <div class="d-flex gap-2">
        <a href="{{ route('artikel.create') }}" class="btn btn-dark">
            <i class="fas fa-plus"></i> Add New Article
        </a>

        <a href="{{ route('artikel.export.pdf') }}" class="btn btn-danger">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>


    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- CARD -->
    <div class="card card-modern">

        <div class="card-header-custom">
            <h5>Article List</h5>
        </div>

        <div class="table-responsive">

            <table class="table table-modern">

                <thead>
                    <tr>
                        <th width="180">Thumbnail</th>
                        <th>Title</th>
                        <th width="220">Category</th>
                        <th width="150">Status</th>
                        <th width="220">Actions</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($artikels as $artikel)

                    <tr>

                        <td>
                            <img
                                src="{{ asset('storage/'.$artikel->image) }}"
                                class="article-image"
                                alt="{{ $artikel->title }}">
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $artikel->title }}
                            </div>
                        </td>

                        <td>
                            <span class="category-badge">
                                {{ $artikel->categori }}
                            </span>
                        </td>

                        <td>
                            @if(strtolower($artikel->status) == 'published')
                                <span class="status-published">Published</span>
                            @else
                                <span class="status-draft">Draft</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-2">

                                <a href="{{ route('artikel.edit',$artikel->id) }}"
                                   class="btn btn-outline-secondary btn-sm btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('artikel.destroy',$artikel->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this article?')"
                                            class="btn btn-danger btn-sm btn-delete">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                No articles found.
                            </div>
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-3 border-top">
            {{ $artikels->links() }}
        </div>

    </div>

</div>

@endsection