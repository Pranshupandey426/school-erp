
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Class List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="#">Academics</a></li>
                <li class="breadcrumb-item active">Classes</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Table Section -->
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">

              <div class="row mb-4 text-lg-end">
                <div class="col-12">
                  <a href="<?php echo e(route('school-classes.create')); ?>">
                    <button type="button" class="btn btn-dark btn-sm">
                      Add New Class
                      <i class="ri-arrow-right-line align-middle ms-2"></i>
                    </button>
                  </a>
                </div>
              </div>

              <table class="table table-striped table-bordered mb-0" id="classesTable">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Class Name</th>
                    <th>Action</th>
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

<script>
  $(function () {
    $('#classesTable').DataTable({
      processing: true,
      serverSide: true,
      ajax: '<?php echo e(route("school-classes.ajax")); ?>',
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'name', name: 'name' },
        { data: 'action', name: 'action', orderable: false, searchable: false }
      ]
    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/school_classes/index.blade.php ENDPATH**/ ?>