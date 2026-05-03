
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?php echo e(isset($subject) ? 'Edit Subject' : 'Add Subject'); ?></h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('subjects.index')); ?>">Subjects</a></li>
                <li class="breadcrumb-item active"><?php echo e(isset($subject) ? 'Edit' : 'Create'); ?></li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="<?php echo e(isset($subject) ? route('subjects.update', $subject->id) : route('subjects.store')); ?>" method="POST" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>
            <?php if(isset($subject)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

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
    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <option value="<?php echo e($class->id); ?>"
        <?php echo e(old('class_id', $subject->class_id ?? '') == $class->id ? 'selected' : ''); ?>>
        <?php echo e($class->name); ?>

      </option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                        <input type="text" name="name" class="form-control" placeholder="Enter subject name" value="<?php echo e(old('name', $subject->name ?? '')); ?>" required>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Subject Code</label>
                        <input type="text" name="code" class="form-control" placeholder="Enter code" value="<?php echo e(old('code', $subject->code ?? '')); ?>">
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-control" required>
                          <option value="">Select</option>
                          <option value="Theory" <?php echo e((old('type', $subject->type ?? '') == 'Theory') ? 'selected' : ''); ?>>Theory</option>
                          <option value="Practical" <?php echo e((old('type', $subject->type ?? '') == 'Practical') ? 'selected' : ''); ?>>Practical</option>
                        </select>
                      </div>

                      <div class="col-md-6 mb-3">
                        <label class="form-label">Credit</label>
                        <input type="number" name="credit" class="form-control" placeholder="e.g. 4" value="<?php echo e(old('credit', $subject->credit ?? 0)); ?>">
                      </div>

              <div class="col-md-6 mb-3">
  <label class="form-label">Status</label>
  <div class="form-check form-switch mt-2">
    <input class="form-check-input" type="checkbox" id="statusSwitch" name="status"
      value="1" <?php echo e(old('status', $subject->status ?? 1) == 1 ? 'checked' : ''); ?>>
    <label class="form-check-label" for="statusSwitch">Active</label>
  </div>
</div>



                    </div>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="card-footer">
                  <a href="<?php echo e(route('subjects.index')); ?>" class="btn btn-danger btn-sm">
                    Cancel <i class="ri-close-circle-line"></i>
                  </a>
                  <button type="submit" class="btn btn-success btn-sm">
                    <?php echo e(isset($subject) ? 'Update' : 'Save'); ?> <i class="ri-save-2-line"></i>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/subjects/create.blade.php ENDPATH**/ ?>