@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Exam</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('exams.index') }}">Exams</a></li>
                <li class="breadcrumb-item active">Edit Exam</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ route('exams.update', $exam->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Exam Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $exam->title }}" placeholder="Enter exam title">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Exam Date</label>
                        <input type="date" name="exam_date" class="form-control" value="{{ $exam->exam_date }}">
                        @error('exam_date') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="start_time" class="form-control" value="{{ $exam->start_time }}">
                        @error('start_time') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">End Time</label>
                        <input type="time" name="end_time" class="form-control" value="{{ $exam->end_time }}">
                        @error('end_time') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Class</label>
                        <input type="text" name="class" class="form-control" value="{{ $exam->class }}" placeholder="Enter class">
                        @error('class') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Section</label>
                        <input type="text" name="section" class="form-control" value="{{ $exam->section }}" placeholder="Enter section">
                        @error('section') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" value="{{ $exam->subject }}" placeholder="Enter subject">
                        @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Room No</label>
                        <input type="text" name="room_no" class="form-control" value="{{ $exam->room_no }}" placeholder="Enter room number">
                        @error('room_no') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                      <div class="col-md-12 mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Enter any notes">{{ $exam->notes }}</textarea>
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                      </div>

                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ route('exams.index') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-success btn-sm">
                    Update Exam <i class="ri-save-2-line"></i>
                  </button>
                </div>
              </div>

            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
