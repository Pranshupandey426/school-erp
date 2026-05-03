@extends('admin.layout.sidebar')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Create Notice</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('notices.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" placeholder="Enter title" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Enter description"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sent By</label>
                    <input type="text" name="sent_by" class="form-control" placeholder="Admin / Teacher">
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload PDF</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-success px-4">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection