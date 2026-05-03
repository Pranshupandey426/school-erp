@extends('admin.layout.sidebar')

@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Assign Class Teacher</h4>

            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="{{ url('/admin/class-teacher-list') }}">Class Teacher</a>
                </li>
                <li class="breadcrumb-item active">Assign</li>
              </ol>
            </div>

          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ url('/admin/assign-class-teacher') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">

                    <div class="row">

                      <!-- Class -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Class</label>
                        <select name="class_id" id="classDropdown" class="form-control" required>
                          <option value="">Select Class</option>
                          @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                          @endforeach
                        </select>
                      </div>

                      <!-- Section -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Section</label>
                        <select name="section_id" id="sectionDropdown" class="form-control" required>
                          <option value="">Select Section</option>
                          @foreach($sections as $section)
                            <option value="{{ $section->id }}">{{ $section->name }}</option>
                          @endforeach
                        </select>
                      </div>

                      <!-- Teacher Name -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Teacher</label>
                        <select name="staff_id" id="staffDropdown" class="form-control" required>
                          <option value="">Select Teacher</option>
                          @foreach($staffs as $staff)
                            <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                          @endforeach
                        </select>
                      </div>

                      <!-- Email -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Email</label>
                        <select name="email" id="emailDropdown" class="form-control" required>
                          <option value="">Select Email</option>
                        </select>
                      </div>


                      <div class="col-md-6 mb-3">
    <label class="form-label">Select Mobile</label>
    <select name="mobile" id="mobileDropdown" class="form-control" required>
        <option value="">Select Mobile</option>
    </select>
</div>

                    </div>

                  </div>
                </div>
              </div>

              <!-- Footer Buttons -->
              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ url('/admin/class-teacher-list') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>

                  <button type="submit" class="btn btn-success btn-sm">
                    Assign Teacher <i class="ri-save-2-line"></i>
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

<!-- JS for dynamic email -->
<script>




document.getElementById('classDropdown').addEventListener('change', function() {

    let classId = this.value;

    fetch(`/admin/get-sections/${classId}`)
    .then(res => res.json())
    .then(data => {

        let sectionDropdown = document.getElementById('sectionDropdown');
        sectionDropdown.innerHTML = '<option value="">Select Section</option>';

        data.forEach(section => {
    sectionDropdown.innerHTML += `<option value="${section.id}">${section.section_name}</option>`;
});

    });

});

document.getElementById('staffDropdown').addEventListener('change', function() {

    let staffId = this.value;

    // EMAIL
    fetch(`/admin/get-staff-email/${staffId}`)
    .then(res => res.json())
    .then(data => {

        let emailDropdown = document.getElementById('emailDropdown');
        emailDropdown.innerHTML = '<option value="">Select Email</option>';

        data.forEach(email => {
            emailDropdown.innerHTML += `<option value="${email}">${email}</option>`;
        });

    });

    // 🔥 MOBILE
    fetch(`/admin/get-staff-mobile/${staffId}`)
    .then(res => res.json())
    .then(data => {

        let mobileDropdown = document.getElementById('mobileDropdown');
        mobileDropdown.innerHTML = '<option value="">Select Mobile</option>';

        data.forEach(mobile => {
            mobileDropdown.innerHTML += `<option value="${mobile}">${mobile}</option>`;
        });

    });

});

</script>

@endsection