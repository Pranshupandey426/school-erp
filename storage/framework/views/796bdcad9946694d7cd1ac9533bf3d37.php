
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Staff List</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                <li class="breadcrumb-item active">Staff</li>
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

              <div class="row mb-4 text-lg-end">
                <div class="col-12">
                  <a href="<?php echo e(route('staff.create')); ?>">
                    <button type="button" class="btn btn-dark btn-sm">
                      Add Staff
                      <i class="ri-arrow-right-line align-middle ms-2"></i>
                    </button>
                  </a>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-striped table-bordered mb-0">
                <thead>
  <tr>
    <th>#</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Department</th>
    <th>Designation</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
</thead>

                 <tbody>
  <?php $__empty_1 = true; $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
  <tr>
    <th scope="row"><?php echo e($index + 1); ?></th>

    <!-- Photo -->
    <td>
      <?php if($member->photo): ?>
        <img src="<?php echo e(asset('storage/staff_photos/' . $member->photo)); ?>" alt="photo" width="40" height="40" style="object-fit: cover; border-radius: 5px;">
      <?php else: ?>
        <span class="text-muted">N/A</span>
      <?php endif; ?>
    </td>

    <td><?php echo e($member->name); ?></td>
    <td><?php echo e($member->email); ?></td>
    <td><?php echo e($member->mobile ?? 'N/A'); ?></td>
    <td><?php echo e($member->department ?? 'N/A'); ?></td>
    <td><?php echo e($member->designation ?? 'N/A'); ?></td>

    <td>
      <span class="badge badge-soft-<?php echo e($member->status == 'active' ? 'success' : 'danger'); ?>">
        <?php echo e(ucfirst($member->status)); ?>

      </span>
    </td>

    <td>
      <div class="d-flex gap-1">
        <a href="<?php echo e(route('staff.edit', $member->id)); ?>">
          <button class="btn btn-dark btn-sm" title="Edit">
            <i class="ri-edit-box-line"></i>
          </button>
        </a>

        <a href="<?php echo e(route('staff.invoice', $member->id)); ?>">
          <button class="btn btn-info btn-sm" title="Invoice">
            <i class="ri-file-list-3-line"></i>
          </button>
        </a>

        <form action="<?php echo e(route('staff.destroy', $member->id)); ?>" method="POST" style="display:inline-block;">
          <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
          <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this staff?')" title="Delete">
            <i class="ri-delete-bin-line"></i>
          </button>
        </form>
      </div>
    </td>
  </tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
  <tr>
    <td colspan="9" class="text-center">No staff found.</td>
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



    <!--add  modal start -->
    <div
      class="modal fade addModal"
      tabindex="-1"
      aria-labelledby="mySmallModalLabel"
      aria-hidden="true"
      style="display: none"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add Banner</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="row">
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Sub-Title</label>
                    <input type="text" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Upload Banner</label>
                    <input type="file" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Status</label>

                    <div class="square-switch">
                      <input
                        type="checkbox"
                        id="square-switch3"
                        switch="bool"
                        checked=""
                      />
                      <label
                        for="square-switch3"
                        data-on-label="Ac..."
                        data-off-label="InA..."
                      ></label>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button
              class="btn btn-light btn-sm"
              data-bs-dismiss="modal"
              aria-label="Close"
            >
              Cancel <i class="ri-close-circle-line"></i>
            </button>
            <button class="btn btn-success btn-sm">
              Save <i class="ri-save-2-line"></i>
            </button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

    <!--edit  modal start -->
    <div
      class="modal fade editModal"
      tabindex="-1"
      aria-labelledby="mySmallModalLabel"
      aria-hidden="true"
      style="display: none"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Edit Banner</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form>
              <div class="row">
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Sub-Title</label>
                    <input type="text" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-12">
                  <div class="mb-3">
                    <label class="form-label">Upload Banner</label>
                    <input type="file" class="form-control" />
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="mb-3">
                    <label class="form-label">Status</label>

                    <div class="square-switch">
                      <input
                        type="checkbox"
                        id="square-switch3"
                        switch="bool"
                        checked=""
                      />
                      <label
                        for="square-switch3"
                        data-on-label="Ac..."
                        data-off-label="InA..."
                      ></label>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button
              class="btn btn-light btn-sm"
              data-bs-dismiss="modal"
              aria-label="Close"
            >
              Cancel <i class="ri-close-circle-line"></i>
            </button>
            <button class="btn btn-success btn-sm">
              Update <i class="ri-save-2-line"></i>
            </button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/staff/index.blade.php ENDPATH**/ ?>