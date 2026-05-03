
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add New Classroom</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('classrooms.index')); ?>">Classrooms</a></li>
                <li class="breadcrumb-item active">Create Classroom</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="<?php echo e(route('classrooms.store')); ?>" method="POST" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Room Number</label>
                        <input type="text" name="room_number" class="form-control" placeholder="Enter room number" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Building</label>
                        <input type="text" name="building" class="form-control" placeholder="Enter building name (optional)">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" name="capacity" class="form-control" placeholder="Enter capacity">
                      </div>

                    </div>
                  </div>
                </div>
              </div>

              <!-- Footer Buttons -->
              <div class="col-12">
                <div class="card-footer">
                  <a href="<?php echo e(route('classrooms.index')); ?>" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-success btn-sm">
                    Save <i class="ri-save-2-line"></i>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/classrooms/create.blade.php ENDPATH**/ ?>