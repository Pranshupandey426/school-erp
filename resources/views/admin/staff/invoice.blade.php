@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Header -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-flex justify-content-between align-items-center">
            <h4 class="mb-sm-0">Staff Detail</h4>
            <a href="{{ route('staff.index') }}" class="btn btn-sm btn-secondary">Back</a>
          </div>
        </div>
      </div>

      <!-- Staff Detail Card -->
      <div class="row">
        <div class="col-lg-8">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Staff Information</h5>
              <div class="row mb-2">
                <div class="col-md-4"><strong>Name:</strong></div>
                <div class="col-md-8">{{ $staff->name }}</div>
              </div>

              <div class="row mb-2">
                <div class="col-md-4"><strong>Email:</strong></div>
                <div class="col-md-8">{{ $staff->email }}</div>
              </div>

              <div class="row mb-2">
                <div class="col-md-4"><strong>Status:</strong></div>
                <div class="col-md-8">
                  <span class="badge bg-{{ $staff->status == 'active' ? 'success' : 'danger' }}">
                    {{ ucfirst($staff->status) }}
                  </span>
                </div>
              </div>

              @if($staff->phone)
              <div class="row mb-2">
                <div class="col-md-4"><strong>Phone:</strong></div>
                <div class="col-md-8">{{ $staff->phone }}</div>
              </div>
              @endif

              @if($staff->address)
              <div class="row mb-2">
                <div class="col-md-4"><strong>Address:</strong></div>
                <div class="col-md-8">{{ $staff->address }}</div>
              </div>
              @endif

              @if($staff->designation)
              <div class="row mb-2">
                <div class="col-md-4"><strong>Designation:</strong></div>
                <div class="col-md-8">{{ $staff->designation }}</div>
              </div>
              @endif

              <div class="row mb-2">
                <div class="col-md-4"><strong>Created At:</strong></div>
                <div class="col-md-8">{{ $staff->created_at->format('d M, Y h:i A') }}</div>
              </div>

        
            </div>
          </div>
        </div>

        <!-- Staff Photo -->
      <div class="col-lg-4">
  <div class="card">
    <div class="card-body text-center">
      <h5 class="card-title">Profile Photo</h5>
      @if($staff->photo)
        <img src="{{ asset('storage/staff_photos/' . $staff->photo) }}" 
             alt="Photo"
             class="img-fluid"
             style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%;">
      @else
        <p class="text-muted">No photo uploaded.</p>
      @endif
    </div>
  </div>
</div>

      </div>

    </div>
  </div>
</div>

@endsection
