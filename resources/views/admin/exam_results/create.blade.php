@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <div class="row mb-3">
        <div class="col-12">
          <h4>Upload Exam Result</h4>
        </div>
      </div>

      <form action="{{ route('exam-results.store') }}" method="POST">
        @csrf
        <div class="row">
          <div class="col-md-4 mb-3">
            <label>Exam</label>
            <select name="exam_id" class="form-control" required>
              <option value="">Select Exam</option>
              @foreach($exams as $exam)
                <option value="{{ $exam->id }}">{{ $exam->title }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
              <option value="">Select Student</option>
              @foreach($students as $student)
                <option value="{{ $student->id }}">{{ $student->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
              <option value="">Select Subject</option>
              @foreach($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label>Marks Obtained</label>
            <input type="number" name="marks_obtained" class="form-control" required>
          </div>

          <div class="col-md-4 mb-3">
            <label>Total Marks</label>
            <input type="number" name="total_marks" class="form-control" required>
          </div>

          <div class="col-md-4 mb-3">
            <label>Grade (optional)</label>
            <input type="text" name="grade" class="form-control">
          </div>

          <div class="col-md-12 mb-3">
            <button type="submit" class="btn btn-success btn-sm">
              Upload Result <i class="ri-upload-2-line"></i>
            </button>
          </div>
        </div>
      </form>

    </div>
  </div>
</div>

@endsection
