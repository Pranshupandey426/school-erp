@extends('admin.layout.sidebar')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Edit Notice</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('notices.update', $notice->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ $notice->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ $notice->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sent By</label>
                    <input type="text" name="sent_by" value="{{ $notice->sent_by }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Change PDF</label>
                    <input type="file" name="image" class="form-control">
                </div>

                @if($notice->image)
                <div class="mb-3">
                    <label>Current PDF:</label><br>
                    <img src="{{ asset('storage/'.$notice->image) }}" width="120" class="rounded">
                </div>
                @endif

                <div class="d-flex justify-content-end">
                    <button class="btn btn-success px-4">Update</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection