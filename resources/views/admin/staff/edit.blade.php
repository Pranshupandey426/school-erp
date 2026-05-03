@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <!-- start page title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add Staff</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Staff</a></li>
                <li class="breadcrumb-item active">Create Staff</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <!-- end page title -->

      <div class="row">
        <div class="col-xl-12">
          <form class="needs-validation" action="{{ route('staff.update', $staff->id) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
                @method('PUT') <!-- VERY IMPORTANT FOR UPDATE -->
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div id="form-result"></div>
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ $staff->name ?? '' }}" class="form-control" placeholder="Enter name" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $staff->email ?? '' }}" class="form-control" placeholder="Enter email" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile" value="{{ $staff->mobile ?? '' }}" class="form-control" placeholder="Enter mobile number">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" value="{{ $staff->department ?? '' }}" class="form-control" placeholder="e.g. Teaching, Accounts">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" name="designation" value="{{ $staff->designation ?? '' }}" class="form-control" placeholder="e.g. Teacher, Accountant">
                      </div>

                    <div class="col-md-6 mb-3">
  <label class="form-label">Photo Upload</label>
  <input type="file" name="photo" class="form-control">
  @if(!empty($staff->photo))
    <div class="mt-2">
      <img src="{{ asset('storage/staff_photos/' . $staff->photo) }}" width="100" alt="Staff Photo" width="100" class="rounded">
    </div>
  @endif
</div>


                     <div class="col-md-6 mb-3">
  <label class="form-label">Password</label>
 <input type="password" name="password" class="form-control" placeholder="{{ isset($staff->password) ? 'Leave blank to keep existing password' : 'Enter password' }}">

</div>


                      <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                       <input type="hidden" name="status" value="inactive">
                      <div class="square-switch">
                       <input type="checkbox" id="square-switch-status" name="status" value="active" switch="bool"
                     {{ (isset($staff->status) && $staff->status === 'active') ? 'checked' : '' }} />
                  <label for="square-switch-status" data-on-label="Active" data-off-label="Inactive"></label>
                   </div>
                      </div>

                    </div> <!-- row -->
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ route('staff.index') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-success btn-sm">
                    Submit <i class="ri-save-2-line"></i>
                  </button>
                </div>
              </div>
            </div>
          </form>
          <!-- end form -->
        </div>
      </div>
    </div>
  </div>
</div>


@endsection
