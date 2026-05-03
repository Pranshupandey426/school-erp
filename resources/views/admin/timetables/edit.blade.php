@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Timetable Entry</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('timetables.index') }}">Timetable</a></li>
                <li class="breadcrumb-item active">Edit</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ route('timetables.update', $timetable->id) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="card">
              <div class="card-body">
                <div class="row">

                  <!-- Class Section -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Class Section</label>
                    <select name="section_id" class="form-control" required>
                      <option value="">-- Select Class Section --</option>
                      @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ $timetable->section_id == $section->id ? 'selected' : '' }}>
                          {{ $section->schoolClass->name }} - {{ $section->section_name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Day -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Day</label>
                    <select name="day" class="form-control" required>
                      <option value="">-- Select Day --</option>
                      @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                        <option value="{{ $day }}" {{ $timetable->day == $day ? 'selected' : '' }}>{{ $day }}</option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Subject -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control" value="{{ $timetable->subject }}" required>
                  </div>

                  <!-- Teacher Name -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Teacher Name</label>
                    <input type="text" name="teacher_name" class="form-control" value="{{ $timetable->teacher_name }}" required>
                  </div>

                  <!-- Start Time -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control" value="{{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }}" required>
                  </div>

                  <!-- End Time -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control" value="{{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}" required>
                  </div>

                </div>
              </div>

              <div class="card-footer text-end">
                <a href="{{ route('timetables.index') }}" class="btn btn-danger btn-sm">
                  Cancel <i class="ri-close-circle-line"></i>
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                  Update <i class="ri-check-line"></i>
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
