@extends('admin.layout.sidebar')
@section('content')

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">{{ isset($subject) ? 'Edit Subject' : 'Add Subject' }}</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('subjects.index') }}">Subjects</a></li>
                <li class="breadcrumb-item active">{{ isset($subject) ? 'Edit' : 'Create' }}</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="{{ isset($subject) ? route('subjects.update', $subject->id) : route('subjects.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @if(isset($subject)) @method('PUT') @endif

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div id="form-result"></div>
                    <div class="row">

                    <div class="col-md-6 mb-3">
  <label class="form-label">Select Class</label>
  <select name="class_id" class="form-control" required>
    <option value="">Select Class</option>
    @foreach($classes as $class)
      <option value="{{ $class->id }}"
        {{ old('class_id', $subject->class_id ?? '') == $class->id ? 'selected' : '' }}>
        {{ $class->name }}
      </option>
    @endforeach
  </select>
</div>


<div class="col-md-6 mb-3">
  <label class="form-label">Select Section</label>
  <select name="section_id" id="sectionDropdown" class="form-control" required>
    <option value="">Select Section</option>
  </select>
</div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter subject name" value="{{ old('name', $subject->name ?? '') }}" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code" class="form-control" placeholder="Enter code" value="{{ old('code', $subject->code ?? '') }}">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control" required>
                          <option value="">Select</option>
                          <option value="Theory" {{ (old('type', $subject->type ?? '') == 'Theory') ? 'selected' : '' }}>Theory</option>
                          <option value="Practical" {{ (old('type', $subject->type ?? '') == 'Practical') ? 'selected' : '' }}>Practical</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Credit</label>
                        <input type="number" name="credit" class="form-control" placeholder="e.g. 4" value="{{ old('credit', $subject->credit ?? 0) }}">
                      </div>

              <div class="col-md-6 mb-3">
  <label class="form-label">Status</label>
  <div class="form-check form-switch mt-2">
    <input class="form-check-input" type="checkbox" id="statusSwitch" name="status"
      value="1" {{ old('status', $subject->status ?? 1) == 1 ? 'checked' : '' }}>
    <label class="form-check-label" for="statusSwitch">Active</label>
  </div>
</div>



                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="{{ route('subjects.index') }}" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-success btn-sm">
                    {{ isset($subject) ? 'Update' : 'Save' }} <i class="ri-save-2-line"></i>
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
<script>
document.querySelector('select[name="class_id"]').addEventListener('change', function () {

    let classId = this.value;

    fetch(`/admin/get-sections/${classId}`)
    .then(res => res.json())
    .then(data => {

        let sectionDropdown = document.getElementById('sectionDropdown');
        sectionDropdown.innerHTML = '<option value="">Select Section</option>';

        data.forEach(section => {
            sectionDropdown.innerHTML += `<option value="${section.id}">${section.section_name}</option>`;
        });

    });

});
</script>
@endsection
