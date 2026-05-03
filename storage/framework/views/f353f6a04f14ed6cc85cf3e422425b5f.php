

<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Assigned Class Teachers</h4>

            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="<?php echo e(url('/admin/assign-class-teacher')); ?>">Assign</a>
                </li>
                <li class="breadcrumb-item active">List</li>
              </ol>
            </div>

          </div>
        </div>
      </div>

      <!-- Table Section -->
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-body">

              <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Class</th>
                      <th>Section</th>
                      <th>Teacher Name</th>
                      <th>Email</th>
                      <th>Photo</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                      <tr>
                        <td><?php echo e($key + 1); ?></td>

                        <td><?php echo e($item->class->name ?? '-'); ?></td>

                        <td><?php echo e($item->section->section_name ?? '-'); ?></td>

                        <td><?php echo e($item->staff->name ?? '-'); ?></td>

                        <td><?php echo e($item->email); ?></td>

                        <td>
                          <?php if($item->staff && $item->staff->photo): ?>
                            <img src="<?php echo e(asset('storage/staff_photos/'.$item->staff->photo)); ?>"
     width="50"
     height="50"
     style="border-radius:50%; object-fit:cover;">
                          <?php else: ?>
                            <span>No Image</span>
                          <?php endif; ?>
                        </td>

                      </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                      <tr>
                        <td colspan="6">No Data Found</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>

                </table>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/class_teacher/list.blade.php ENDPATH**/ ?>