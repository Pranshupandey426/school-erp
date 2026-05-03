@extends('admin.layout.sidebar')
@section('content')

 <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
        <div class="page-content">
          <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
              <div class="col-12">
                <div
                  class="page-title-box d-sm-flex align-items-center justify-content-between"
                >
                  <h4 class="mb-sm-0">Profile</h4>

                  <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                      <li class="breadcrumb-item">
                        <a href="javascript: void(0);">Web Utlity</a>
                      </li>
                      <li class="breadcrumb-item active">Profile</li>
                    </ol>
                  </div>
                </div>
              </div>
            </div>
            <!-- end page title -->
            <div class="row">
              <div class="col-xl-12">
                 @if ($errors->any())
                                    <div class="text-danger">
                                        <ul class="list-unstyled">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif


                                @if (session()->has('success'))
                                    <div class="alert alert-primary">
                                        {{ session()->get('success') }}
                                    </div>
                                @endif

                                @if (session()->has('error'))
                                    <div class="alert alert-danger">
                                        {{ session()->get('error') }}
                                    </div>
                                @endif

                  <div class="row">
                    <div class="col-12">
                      <div class="card">
                        <form action="{{ route('updateprofileadmin') }}" method="post">
                    @csrf
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-4">
                          <div class="mb-3">
  <label for="validationCustom01" class="form-label">Name</label>
  <input
    type="text"
    name="name"
    class="form-control @error('name') is-invalid @enderror"
    id="validationCustom01"
    value="{{ old('name', Auth::user()->name) }}"
  />
  @error('name')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
                            </div>
                            <div class="col-md-4">
                             <!-- Mobile Field -->
<div class="mb-3">
  <label for="validationCustom02" class="form-label">Mobile</label>
  <input
    type="text"
    name="phone"
    class="form-control @error('phone') is-invalid @enderror"
    id="validationCustom02"
    value="{{ old('phone', Auth::user()->phone) }}"
  />
  @error('phone')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
                            </div>
                            <div class="col-md-4">
                              <!-- Email Field -->
<div class="mb-3">
  <label for="validationCustom03" class="form-label">Email</label>
  <input
    type="email"
    name="email"
    class="form-control @error('email') is-invalid @enderror"
    id="validationCustom03"
    value="{{ old('email', Auth::user()->email) }}"
  />
  @error('email')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
                            </div>
                          </div>

                          <div></div>
                        </div>
<div class="card-footer">
       
        <button type="submit" class="btn btn-success btn-sm">
          Submit <i class="ri-save-2-line"></i>
        </button>
      </div>
                          </form>

                      </div>
                    </div>

                    <div class="col-12">
  <form action="/admin/change-password" method="post">
    @csrf
    <div class="card">
      <div class="card-header">Change Password</div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <div class="mb-3">
  <label for="current_password" class="form-label">Current Password</label>
  <input type="password" name="currunt_password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" />
  @error('current_password')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
          </div>
          <div class="col-md-4">
         <div class="mb-3">
  <label for="new_password" class="form-label">New Password</label>
  <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" />
  @error('new_password')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
          </div>
          <div class="col-md-4">
          <div class="mb-3">
  <label for="confirm_password" class="form-label">Confirm Password</label>
  <input type="password" name="new_password_confirmation" class="form-control @error('confirm_password') is-invalid @enderror" id="confirm_password" />
  @error('confirm_password')
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <button type="reset" class="btn btn-danger btn-sm">
          Cancel <i class="ri-close-circle-line"></i>
        </button>
        <button type="submit" class="btn btn-success btn-sm">
          Submit <i class="ri-save-2-line"></i>
        </button>
      </div>
    </div>
</div>

                  </div>
                </form>
                <!-- end card -->
              </div>
              <!-- end col -->
            </div>
          </div>
        </div>
      </div>

      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-sm-12 text-center">
              <script>
                document.write(new Date().getFullYear());
              </script>
              © Space Studio.
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!--add  modal start -->
    <div
      class="modal fade addModal"
      tabindex="-1"
      aria-labelledby="mySmallModalLabel"
      aria-hidden="true"
      style="display: none"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add Banner</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="row">
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Select Category</label>
                    <select name="" id="" class="form-control">
                      <option value="">Male</option>
                      <option value="">Female</option>
                      <option value="">Kids</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Upload Banner</label>
                    <input type="file" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Status</label>

                    <div class="square-switch">
                      <input
                        type="checkbox"
                        id="square-switch3"
                        switch="bool"
                        checked=""
                      />
                      <label
                        for="square-switch3"
                        data-on-label="Ac..."
                        data-off-label="InA..."
                      ></label>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button
              class="btn btn-light btn-sm"
              data-bs-dismiss="modal"
              aria-label="Close"
            >
              Cancel <i class="ri-close-circle-line"></i>
            </button>
            <button class="btn btn-success btn-sm">
              Save <i class="ri-save-2-line"></i>
            </button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

    <!--edit  modal start -->
    <div
      class="modal fade editModal"
      tabindex="-1"
      aria-labelledby="mySmallModalLabel"
      aria-hidden="true"
      style="display: none"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Banner</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="row">
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Select Category</label>
                    <select name="" id="" class="form-control">
                      <option value="">Male</option>
                      <option value="">Female</option>
                      <option value="">Kids</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Upload Banner</label>
                    <input type="file" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Status</label>

                    <div class="square-switch">
                      <input
                        type="checkbox"
                        id="square-switch4"
                        switch="bool"
                        checked=""
                      />
                      <label
                        for="square-switch4"
                        data-on-label="Ac.."
                        data-off-label="InA.."
                      ></label>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button
              class="btn btn-light btn-sm"
              data-bs-dismiss="modal"
              aria-label="Close"
            >
              Cancel <i class="ri-close-circle-line"></i>
            </button>
            <button class="btn btn-success btn-sm">
              Update <i class="ri-save-2-line"></i>
            </button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

@endsection
