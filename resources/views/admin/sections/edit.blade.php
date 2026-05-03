@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Section</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('sections.index') }}">Sections</a></li>
                <li class="breadcrumb-item active">Edit Section</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ route('sections.update', $section->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">

                      <!-- Select Class -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Class</label>
                        <select name="school_class_id" class="form-control" required>
                          <option value="">-- Select Class --</option>
                          @foreach($classes as $class)
                          <option value="{{ $class->id }}" {{ $section->school_class_id == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                          </option>
                          @endforeach
                        </select>
                      </div>

                      <!-- Section Name -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Section Name</label>
                        <input type="text" name="section_name" class="form-control" value="{{ $section->section_name }}" placeholder="Enter section name" required>
                      </div>

                      <!-- Classroom -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Classroom (Optional)</label>
                        <select name="classroom_id" class="form-control">
                          <option value="">-- Select Classroom --</option>
                          @foreach($classrooms as $room)
                          <option value="{{ $room->id }}" {{ $section->classroom_id == $room->id ? 'selected' : '' }}>
                            {{ $room->room_number }}
                          </option>
                          @endforeach
                        </select>
                      </div>

                    </div>
                  </div>
                </div>
              </div>

              <!-- Submit Buttons -->
              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ route('sections.index') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-primary btn-sm">
                    Update <i class="ri-edit-box-line"></i>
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
