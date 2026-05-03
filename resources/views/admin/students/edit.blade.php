@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Student</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
                <li class="breadcrumb-item active">Edit Student</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form id="edit-student-form" class="needs-validation" action="{{ route('students.update', $student->id) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div id="form-result"></div>
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $student->phone }}">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" name="roll_number" class="form-control" value="{{ $student->roll_number }}">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Class</label>
                        <input type="text" name="class" class="form-control" value="{{ $student->class }}">
                      </div>
                      <div class="col-md-6 mb-3">
                      <label class="form-label">Section</label>
                     <input type="text" name="section" value="{{ $student->section }}" class="form-control">
                     </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="{{ $student->dob }}">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control">
                          <option value="">Select</option>
                          <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                          <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                          <option value="Other" {{ $student->gender == 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control">{{ $student->address }}</textarea>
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
                  <button type="submit" class="btn btn-primary btn-sm">
                    Update <i class="ri-refresh-line"></i>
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
