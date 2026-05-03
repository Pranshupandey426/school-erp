@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Course</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('courses.index') }}">Courses</a></li>
                <li class="breadcrumb-item active">Edit Course</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Row -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ route('courses.update', $course->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="card">
              <div class="card-body">
                <div class="row">

                  <div class="col-md-6 mb-3">
                    <label class="form-label">Course Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" name="duration" class="form-control" value="{{ $course->duration }}" placeholder="e.g. 3 Years">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="form-label">Fees (₹)</label>
                    <input type="number" name="fees" class="form-control" value="{{ $course->fees }}" step="0.01">
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="form-label">Mode</label>
                    <select name="mode" class="form-control">
                      <option value="offline" {{ $course->mode == 'offline' ? 'selected' : '' }}>Offline</option>
                      <option value="online" {{ $course->mode == 'online' ? 'selected' : '' }}>Online</option>
                      <option value="hybrid" {{ $course->mode == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                    </select>
                  </div>

                  <div class="col-md-12 mb-3">
                    <label class="form-label">Eligibility</label>
                    <textarea name="eligibility" class="form-control" rows="2">{{ $course->eligibility }}</textarea>
                  </div>

                  <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <input type="hidden" name="status" value="N">
                    <div class="square-switch">
                      <input type="checkbox" id="statusSwitch" name="status" value="Y" switch="bool" {{ $course->status == 'Y' ? 'checked' : '' }} />
                      <label for="statusSwitch" data-on-label="Active" data-off-label="Inactive"></label>
                    </div>
                  </div>

                </div>
              </div>
              <div class="card-footer text-end">
                <a href="{{ route('courses.index') }}" class="btn btn-danger btn-sm">
                  Cancel <i class="ri-close-circle-line"></i>
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                  Update Course <i class="ri-save-2-line"></i>
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>



<!-- Include this in your blade view or in a separate JS file -->
<script>
$(document).ready(function () {

  // Save Course
  $('#saveCourseBtn').on('click', function (e) {
    e.preventDefault();
    var formData = new FormData($('#addCourseForm')[0]);

    $.ajax({
      url: "{{ route('courses.store') }}",
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (res) {
        if (res.success) {
          $('#addCourseModal').modal('hide');
          alert(res.message);
          location.reload(); // Or dynamically update table
        }
      },
      error: function (xhr) {
        alert("Validation error. Please check inputs.");
      }
    });
  });

  // Edit course: fill modal
  $('.editBtn').on('click', function () {
    var course = $(this).data('course');
    $('#editCourseForm [name=id]').val(course.id);
    $('#editCourseForm [name=name]').val(course.name);
    $('#editCourseForm [name=duration]').val(course.duration);
    $('#editCourseForm [name=fees]').val(course.fees);
    $('#editCourseForm [name=mode]').val(course.mode);
    $('#editCourseForm [name=status]').prop('checked', course.status === 'Y');
    $('#editCourseModal').modal('show');
  });

  // Update Course
  $('#updateCourseBtn').on('click', function (e) {
    e.preventDefault();
    var id = $('#editCourseForm [name=id]').val();
    var formData = new FormData($('#editCourseForm')[0]);

    $.ajax({
      url: `/courses/${id}`,
      method: "POST",
      data: formData,
      processData: false,
      contentType: false,
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      success: function (res) {
        if (res.success) {
          $('#editCourseModal').modal('hide');
          alert(res.message);
          location.reload(); // Or update row without reload
        }
      },
      error: function () {
        alert('Error updating course');
      }
    });
  });
});
</script>


@endsection
