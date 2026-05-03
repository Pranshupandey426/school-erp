@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <h4>Student Fee Details</h4>
        </div>
      </div>

      <!-- Student Info -->
      <div class="card mb-3">
        <div class="card-body">
          <h5>{{ $student->name }}</h5>
          <p>
            Class: {{ $student->class }} |
            Section: {{ $student->section }}
          </p>
        </div>
      </div>

      <!-- Fee Add Form -->
      <div class="card mb-3">
        <div class="card-body">

          <form action="{{ route('fees.store') }}" method="POST">
            @csrf

            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <div class="col-md-3">
  <select name="month" class="form-control" required>
    <option value="">Select Month</option>
    <option>Jan</option>
    <option>Feb</option>
    <option>Mar</option>
    <option>Apr</option>
    <option>May</option>
    <option>Jun</option>
    <option>Jul</option>
    <option>Aug</option>
    <option>Sep</option>
    <option>Oct</option>
    <option>Nov</option>
    <option>Dec</option>
  </select>
</div>

            <div class="row">

              <div class="col-md-3">
                <input type="number" name="amount" class="form-control" placeholder="Fee Amount" required>
              </div>

              <div class="col-md-3">
                <input type="number" name="conveyance" class="form-control" placeholder="Conveyance">
              </div>

              <div class="col-md-3">
                <input type="number" name="fine_amount" class="form-control" placeholder="Fine Amount">
              </div>

              <div class="col-md-3">
                <input type="text" name="fine_reason" class="form-control" placeholder="Fine Reason">
              </div>

            </div>

            <div class="mt-3">
              <button type="submit" class="btn btn-success">
                Add Fee
              </button>
            </div>

          </form>

        </div>
      </div>

      <!-- Fee Table -->
      <div class="card">
        <div class="card-body">

          <table class="table table-bordered text-center">
            <thead>
              <tr>
                <th>Month</th>
                <th>Status</th>
                <th>Amount</th>
                <th>Fine</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>

              @foreach($months as $month)

              @php
                $fee = $paidFees[$month] ?? null;
              @endphp

              <tr>

                <td>{{ $month }}</td>

                <!-- STATUS -->
                <td>
                  @if($fee)
                    <span class="badge bg-success">Paid</span>
                  @else
                    <span class="badge bg-danger">Pending</span>
                  @endif
                </td>

                <!-- AMOUNT -->
                <td>
                  {{ $fee->amount ?? '-' }}
                </td>

                <!-- FINE -->
                <td>
                  @if($fee)
                    {{ $fee->fine_amount ?? 0 }}
                    <br>
                    <small>{{ $fee->fine_reason }}</small>
                  @else
                    -
                  @endif
                </td>

                <!-- ACTION -->
                <td>
  @if($fee)
    <span class="text-success">Paid</span>
  @else
    <span class="text-danger">Pending</span>
  @endif
</td>

              </tr>

              @endforeach

            </tbody>

          </table>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- JS -->


@endsection