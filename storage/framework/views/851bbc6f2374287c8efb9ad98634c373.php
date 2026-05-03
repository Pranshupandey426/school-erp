
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Exam List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="#">Academics</a></li>
                <li class="breadcrumb-item active">Exams</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Flash Message -->
      <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
      <?php endif; ?>

      <!-- Table Section -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">

              <div class="row mb-4 text-lg-end">
                <div class="col-12">
                  <a href="<?php echo e(route('exams.create')); ?>">
                    <button type="button" class="btn btn-dark btn-sm">
                      Add New Exam
                      <i class="ri-arrow-right-line align-middle ms-2"></i>
                    </button>
                  </a>
                </div>
              </div>

              <div class="row mb-3">

    <div class="col-md-4">
        <label>Select Class</label>
        <select id="classFilter" class="form-control">
            <option value="">All Classes</option>
            <?php $__currentLoopData = \App\Models\SchoolClass::where('school_id', auth()->user()->school_id)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="col-md-4">
        <label>Select Section</label>
        <select id="sectionFilter" class="form-control">
            <option value="">All Sections</option>
        </select>
    </div>

</div>

              <table id="examTable" class="table table-striped">
  <thead>
    <tr>
      <th>#</th>
      <th>Title</th>
      <th>Exam Date</th>
      <th>Start Time</th>
      <th>End Time</th>
      <th>Class</th>
      <th>Section</th>
      <th>Subject</th>
      <th>Action</th>
    </tr>
  </thead>
</table>


            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {

let table = $('#examTable').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: '<?php echo e(route("exams.ajax")); ?>',
        data: function (d) {
            d.class_id = $('#classFilter').val();
            d.section_id = $('#sectionFilter').val();
        }
    },
    columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'title', name: 'title' },
        { data: 'exam_date', name: 'exam_date' },
        { data: 'start_time', name: 'start_time' },
        { data: 'end_time', name: 'end_time' },
        { data: 'class', name: 'class' },
        { data: 'section', name: 'section' },
        { data: 'subject', name: 'subject' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
    ]
});

// 🔥 CLASS CHANGE
$('#classFilter').on('change', function () {

    let classId = $(this).val();
    let section = $('#sectionFilter');

    section.html('<option value="">All Sections</option>');

    if (!classId) {
        table.ajax.reload();
        return;
    }

    fetch(`/admin/exam/get-sections/${classId}`)
    .then(res => res.json())
    .then(data => {

        console.log("SECTION DATA:", data); // 🔥 DEBUG

        data.forEach(s => {
            section.append(`<option value="${s.id}">${s.section_name}</option>`);
        });

    });

    table.ajax.reload();
});

// 🔥 SECTION CHANGE
$('#sectionFilter').on('change', function () {
    table.ajax.reload();
});

});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/exams/index.blade.php ENDPATH**/ ?>