@extends('admin.layout.sidebar')

@section('content')

<div class="container mt-4">
    <h4>Assign Subject to Teacher</h4>

    <form action="/admin/assign-subject" method="POST">
        @csrf

        <!-- Teacher -->
        <div class="mb-3">
            <label>Teacher</label>
            <select name="staff_id" class="form-control" required>
                <option value="">Select Teacher</option>
                @foreach($teachers as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Class -->
        <div class="mb-3">
            <label>Class</label>
            <select id="classDropdown" name="class_id" class="form-control" required>
                <option value="">Select Class</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Section -->
        <div class="mb-3">
            <label>Section</label>
            <select id="sectionDropdown" name="section_id" class="form-control" required>
                <option value="">Select Section</option>
            </select>
        </div>

        <!-- Subject -->
        <div class="mb-3">
            <label>Subject</label>
            <select id="subjectDropdown" name="subject_id" class="form-control" required>
                <option value="">Select Subject</option>
            </select>
        </div>

        <button class="btn btn-success">Assign</button>
    </form>
</div>

<script>

// LOAD SECTION
document.getElementById('classDropdown').addEventListener('change', function () {

    fetch('/admin/get-sections/' + this.value)
    .then(res => res.json())
    .then(data => {

        let html = '<option>Select Section</option>';

        data.forEach(s => {
            html += `<option value="${s.id}">${s.section_name}</option>`;
        });

        document.getElementById('sectionDropdown').innerHTML = html;
    });

});

// LOAD SUBJECT
document.getElementById('sectionDropdown').addEventListener('change', function () {

    let classId = document.getElementById('classDropdown').value;

    fetch(`/admin/get-subjects/${classId}/${this.value}`)
    .then(res => res.json())
    .then(data => {

        let html = '<option>Select Subject</option>';

        data.forEach(s => {
            html += `<option value="${s.id}">${s.name}</option>`;
        });

        document.getElementById('subjectDropdown').innerHTML = html;
    });

});

</script>

@endsection