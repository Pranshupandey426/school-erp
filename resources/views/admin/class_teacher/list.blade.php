@extends('admin.layout.sidebar')

@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Assigned Class Teachers</h4>

            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="{{ url('/admin/assign-class-teacher') }}">Assign</a>
                </li>
                <li class="breadcrumb-item active">List</li>
              </ol>
            </div>

          </div>
        </div>
      </div>

      <!-- Table Section -->
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">

              <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Teacher Name</th>
                      <th>Email</th>
                      <th>Photo</th>
                    </tr>
                  </thead>

                  <tbody>
                    @forelse($data as $key => $item)
                      <tr>
                        <td>{{ $key + 1 }}</td>

                        <td>{{ $item->class->name ?? '-' }}</td>

                        <td>{{ $item->section->section_name ?? '-' }}</td>

                        <td>{{ $item->staff->name ?? '-' }}</td>

                        <td>{{ $item->email }}</td>

                        <td>
                          @if($item->staff && $item->staff->photo)
                            <img src="{{ asset('storage/staff_photos/'.$item->staff->photo) }}"
     width="50"
     height="50"
     style="border-radius:50%; object-fit:cover;">
                          @else
                            <span>No Image</span>
                          @endif
                        </td>

                      </tr>
                    @empty
                      <tr>
                        <td colspan="6">No Data Found</td>
                      </tr>
                    @endforelse
                  </tbody>

                </table>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection