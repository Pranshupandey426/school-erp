
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Student List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="#">Users</a></li>
                <li class="breadcrumb-item active">Students</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Card -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">

              <div class="row mb-4">

  <!-- CLASS FILTER -->
  <div class="col-md-3">
    <select id="filter-class" class="form-control">
  <option value="">Select Class</option>
  <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
  </div>

  <!-- SECTION FILTER -->
  <div class="col-md-3">
   <select id="filter-section" class="form-control">
  <option value="">Select Section</option>
  <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option value="<?php echo e($section->id); ?>"><?php echo e($section->section_name); ?></option>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
  </div>

  <!-- FILTER BUTTON -->
  <div class="col-md-2">
    <button id="apply-filter" class="btn btn-primary w-100">
      Apply Filter
    </button>
  </div>

  <!-- RESET BUTTON -->
  <div class="col-md-2">
    <button id="reset-filter" class="btn btn-secondary w-100">
      Reset
    </button>
  </div>

  <!-- ADD STUDENT BUTTON -->
  <div class="col-md-2 text-end">
    <a href="<?php echo e(route('students.create')); ?>">
      <button class="btn btn-dark btn-sm">
        Add Student
      </button>
    </a>
  </div>

</div>
                <div class="col-12">
                  <a href="<?php echo e(route('students.create')); ?>">
                    <button type="button" class="btn btn-dark btn-sm">
                      Add Student
                      <i class="ri-arrow-right-line align-middle ms-2"></i>
                    </button>
                  </a>
                </div>
              </div>

                <table class="table table-striped table-bordered mb-0" id="studentsTable">
  <thead>
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Roll No.</th>
      <th>Class</th>
      <th>Section</th>
      <th>DOB</th>
      <th>Gender</th>
      <th>Address</th>
      <th>Action</th>
      <th>Photo</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  $(function () {
    $('#studentsTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: {
  url: '<?php echo e(route("students.ajax")); ?>',
  data: function (d) {
    d.class = $('#filter-class').val();
    d.section = $('#filter-section').val();
  }
},
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'email', name: 'email' },
        { data: 'phone', name: 'phone' },
        { data: 'roll_number', name: 'roll_number' },
        { data: 'class_name', name: 'class_name' },
        { data: 'section_name', name: 'section_name' },
        { data: 'dob', name: 'dob' },
        { data: 'gender', name: 'gender' },
        { data: 'address', name: 'address' },
        { data: 'photo', name: 'photo', orderable: false, searchable: false },
        { data: 'action', name: 'action', orderable: false, searchable: false }
        
      ]
    });
  });
  $('#apply-filter').click(function () {
  $('#studentsTable').DataTable().ajax.reload();
});

$('#reset-filter').click(function () {
  $('#filter-class').val('');
  $('#filter-section').val('');
  $('#studentsTable').DataTable().ajax.reload();
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/students/index.blade.php ENDPATH**/ ?>