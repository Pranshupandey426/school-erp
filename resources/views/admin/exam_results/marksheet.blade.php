@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row mb-3">
        <div class="col-12">
          <h4>Marksheet</h4>
          <p>Student:</p>
        </div>
      </div>

      <!-- Marksheet Table -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">

              <table class="table table-bordered table-striped">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Marks Obtained</th>
                    <th>Total Marks</th>
                    <th>Grade</th>
                  </tr>
                </thead>
                <tbody>
                  @php $i = 1; $total = 0; $scored = 0; @endphp
                  @foreach($results as $result)
                    <tr>
                      <td>{{ $i++ }}</td>
                      <td>{{ $result->subject->name }}</td>
                      <td>{{ $result->marks_obtained }}</td>
                      <td>{{ $result->total_marks }}</td>
                      <td>{{ $result->grade ?? '-' }}</td>
                    </tr>
                    @php 
                      $scored += $result->marks_obtained;
                      $total += $result->total_marks;
                    @endphp
                  @endforeach
                </tbody>
                <tfoot>
                  <tr class="table-primary">
                    <th colspan="2">Total</th>
                    <th>{{ $scored }}</th>
                    <th>{{ $total }}</th>
                    <th>-</th>
                  </tr>
                  <tr class="table-success">
                    <th colspan="2">Percentage</th>
                    <th colspan="3">{{ number_format(($scored / $total) * 100, 2) }}%</th>
                  </tr>
                </tfoot>
              </table>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
