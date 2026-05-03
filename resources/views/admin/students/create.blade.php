@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add Student</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                <li class="breadcrumb-item active">Create Student</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <div class="alert alert-info">
  Email & Password will be auto-generated for student login
</div>
          <form id="add-student-form" class="needs-validation" action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div id="form-result"></div>
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                      </div>

                      <!-- <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                      </div> -->

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="roll_number" class="form-control" placeholder="Enter roll number">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Class</label>
                        <select name="class_id" id="class_id" class="form-control" required>
  <option value="">Select Class</option>
  @foreach($classes as $class)
    <option value="{{ $class->id }}">{{ $class->name }}</option>
  @endforeach
</select>
                      </div>

                     <div class="col-md-6 mb-3">
  <label class="form-label">Section</label>
  <select name="section_id" id="section_id" class="form-control" required>
  <option value="">Select Section</option>
</select>
</div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                          <option value="">Select</option>
                          <option>Male</option>
                          <option>Female</option>
                          <option>Other</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" placeholder="Enter address"></textarea>
                      </div>

                      <div class="col-md-6 mb-3">
                      <label class="form-label">Student Photo</label>
                      <input type="file" name="photo" class="form-control">
                      </div>

                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ route('students.index') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="button" id="submit-btn" class="btn btn-success btn-sm">
                    Submit <i class="ri-save-2-line"></i>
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
@push('scripts')
<script>
$(document).ready(function () {

    // 🔥 FORM SUBMIT
    $('#submit-btn').click(function () {

        let form = $('#add-student-form')[0];
        let formData = new FormData(form);

        $.ajax({
            url: "{{ route('students.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            success: function (response) {
                $('#form-result').html(`
                    <div class="alert alert-success">
                        Student Created ✅ <br>
                        <strong>Email:</strong> ${response.email} <br>
                        <strong>Password:</strong> ${response.password}
                    </div>
                `);

                $('#add-student-form')[0].reset();
                $('#section_id').html('<option value="">Select Section</option>');
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });

    });


    // 🔥 CLASS → SECTION DEPENDENCY
    $('#class_id').on('change', function () {

        let classId = $(this).val();

        if (!classId) {
            $('#section_id').html('<option value="">Select Section</option>');
            return;
        }

        $.ajax({
            url: '/admin/get-sections-by-class/' + classId,
            type: 'GET',
            success: function (data) {

                let html = '<option value="">Select Section</option>';

                if (data.length === 0) {
                    html += '<option value="">No Section Found</option>';
                }

                data.forEach(function (item) {
                    html += `<option value="${item.id}">${item.section_name}</option>`;
                });

                $('#section_id').html(html);
            },
            error: function (err) {
                console.log("Error:", err);
            }
        });

    });

});
</script>
@endpush
@endsection
