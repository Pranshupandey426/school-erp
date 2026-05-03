
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      <!-- start page title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add Staff</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('staff.index')); ?>">Staff</a></li>
                <li class="breadcrumb-item active">Create Staff</li>
              </ol>
            </div>
          </div>
        </div>
      </div>
      <!-- end page title -->

      <div class="row">
        <div class="col-xl-12">
          <div class="alert alert-info">
  Email & Password will be auto-generated for staff login
</div>
          <form id="add-staff-form" class="needs-validation" action="<?php echo e(route('staff.store')); ?>" method="POST" enctype="multipart/form-data" novalidate>
            <?php echo csrf_field(); ?>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div id="form-result"></div>
                    <div class="row">

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                      </div>

                      <!-- <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                      </div> -->

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter mobile number">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" name="department" class="form-control" placeholder="e.g. Teaching, Accounts">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Designation</label>
                        <input type="text" name="designation" class="form-control" placeholder="e.g. Teacher, Accountant">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Photo Upload</label>
                        <input type="file" name="photo" class="form-control">
                      </div>

                      <!-- <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                      </div> -->

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <input type="hidden" name="status" value="inactive">
                        <div class="square-switch">
                          <input type="checkbox" id="square-switch-status" name="status" value="active" switch="bool" checked />
                          <label for="square-switch-status" data-on-label="Active" data-off-label="Inactive"></label>
                        </div>
                      </div>

                    </div> <!-- row -->
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="<?php echo e(route('staff.index')); ?>" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="button" id="submit-btn" class="btn btn-success btn-sm">
    Submit <i class="ri-save-2-line"></i>
</button>
                </div>
              </div>
            </div>
          </form>
          <!-- end form -->
        </div>
      </div>
    </div>
  </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function () {

  $('#submit-btn').click(function () {

    let form = $('#add-staff-form')[0];
    let formData = new FormData(form);

    $.ajax({
      url: "<?php echo e(route('staff.store')); ?>",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,

      success: function (response) {
        $('#form-result').html(`
          <div class="alert alert-success">
            <h5>Staff Created Successfully ✅</h5>
            <strong>Email:</strong> ${response.email} <br>
            <strong>Password:</strong> ${response.password}
          </div>
        `);

        $('#add-staff-form')[0].reset();
      },

      error: function (xhr) {
        let errors = xhr.responseJSON.errors;
        let errorHtml = '<div class="alert alert-danger"><ul>';

        $.each(errors, function (key, value) {
          errorHtml += '<li>' + value[0] + '</li>';
        });

        errorHtml += '</ul></div>';
        $('#form-result').html(errorHtml);
      }
    });

  });

});
</script>
<?php $__env->stopPush(); ?>
<!-- <?php $__env->stopSection(); ?> -->

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/staff/create.blade.php ENDPATH**/ ?>