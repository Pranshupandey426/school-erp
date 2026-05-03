@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h4>Student Details (Invoice View)</h4>
          <hr>

          <table class="table table-bordered">
            <tr>
              <th>Name</th><td>{{ $student->name }}</td>
            </tr>
            <tr>
              <th>Email</th><td>{{ $student->email }}</td>
            </tr>
            <tr>
              <th>Phone</th><td>{{ $student->phone ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>Roll Number</th><td>{{ $student->roll_number ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>Class</th><td>{{ $student->class ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>DOB</th><td>{{ $student->dob ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>Gender</th><td>{{ ucfirst($student->gender ?? 'N/A') }}</td>
            </tr>
            <tr>
              <th>Address</th><td>{{ $student->address ?? 'N/A' }}</td>
            </tr>
            <tr>
              <th>Status</th>
              <td>
                <span class="badge badge-soft-{{ $student->status == 'active' ? 'success' : 'danger' }}">
                  {{ ucfirst($student->status ?? 'inactive') }}
                </span>
              </td>
            </tr>
          </table>

          <div class="mt-3">
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">
              Back <i class="ri-arrow-go-back-line"></i>
            </a>
            <button class="btn btn-primary btn-sm" onclick="window.print()">
              Print <i class="ri-printer-line"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
