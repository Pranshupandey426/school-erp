
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add New Section</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('sections.index')); ?>">Sections</a></li>
                <li class="breadcrumb-item active">Create Section</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="<?php echo e(route('sections.store')); ?>" method="POST" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="row">

                      <!-- Class Dropdown -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Select Class</label>
                        <select name="school_class_id" class="form-control" required>
                          <option value="">-- Select Class --</option>
                          <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>

                      <!-- Section Name -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Section Name</label>
                        <input type="text" name="section_name" class="form-control" placeholder="Enter section name" required>
                      </div>

                      <!-- Classroom Dropdown -->
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Classroom (Optional)</label>
                        <select name="classroom_id" class="form-control">
                          <option value="">-- Select Classroom --</option>
                          <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($room->id); ?>"><?php echo e($room->room_number); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                      </div>

                    </div>
                  </div>
                </div>
              </div>

              <!-- Submit / Cancel -->
              <div class="col-12">
                <div class="card-footer">
                  <a href="<?php echo e(route('sections.index')); ?>" class="btn btn-danger btn-sm">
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

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/sections/create.blade.php ENDPATH**/ ?>