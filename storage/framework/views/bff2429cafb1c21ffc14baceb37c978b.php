
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Add Timetable Entry</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('timetables.index')); ?>">Timetable</a></li>
                <li class="breadcrumb-item active">Add</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <div class="row">
        <div class="col-xl-12">
          <form action="<?php echo e(route('timetables.store')); ?>" method="POST" class="needs-validation" novalidate>
            <?php echo csrf_field(); ?>

            <div class="card">
              <div class="card-body">
                <div class="row">

                  <!-- Class Section -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Class Section</label>
                    <select name="section_id" class="form-control" required>
  <option value="">-- Select Class Section --</option>
 <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <option value="<?php echo e($section->id); ?>" data-class-id="<?php echo e($section->school_class_id); ?>">
    <?php echo e($section->schoolClass->name); ?> - <?php echo e($section->section_name); ?>

  </option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</select>
                  </div>

                  <!-- Day -->
                  <div class="col-md-6 mb-3">
                    <label class="form-label">Day</label>
                    <select name="day" class="form-control" required>
                      <option value="">-- Select Day --</option>
                      <?php $__currentLoopData = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($day); ?>"><?php echo e($day); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                  </div>

                  <div id="periods-wrapper">

<div class="row period-row mb-3">

    <!-- Subject -->
    <div class="col-md-3">
        <select name="entries[0][subject_id]" class="form-control subject-dropdown" required>
    <option value="">Select Subject</option>
    <option value="lunch">🍱 Lunch Break</option>
</select>
    </div>

    <!-- Teacher -->
    <div class="col-md-3">
        <select name="entries[0][teacher_id]" class="form-control teacher-dropdown" required>
    <option value="">Select Teacher</option>
</select>
    </div>

    <!-- Start -->
    <div class="col-md-2">
        <input type="time" name="entries[0][start_time]" class="form-control" required>
    </div>

    <!-- End -->
    <div class="col-md-2">
        <input type="time" name="entries[0][end_time]" class="form-control" required>
    </div>

    <div class="col-md-2">
        <button type="button" class="btn btn-success add-row">+</button>
    </div>

</div>

</div>

                  <!-- Start Time -->
                 

                </div>
              </div>

              <div class="card-footer text-end">
                <a href="<?php echo e(route('timetables.index')); ?>" class="btn btn-danger btn-sm">
                  Cancel <i class="ri-close-circle-line"></i>
                </a>
                <button type="submit" class="btn btn-success btn-sm">
                  Save <i class="ri-save-2-line"></i>
                </button>
              </div>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</div>


<!-- <script>
$(document).ready(function () {

    let index = 1;

    // ADD ROW
    $(document).on('click', '.add-row', function () {

        let html = `
        <div class="row period-row mb-3">

            <div class="col-md-3">
                <select name="entries[${index}][subject_id]" class="form-control subject-dropdown" required>
                    <option value="">Select Subject</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="entries[${index}][teacher_id]" class="form-control">
                    <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($teacher->id); ?>"><?php echo e($teacher->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-2">
                <input type="time" name="entries[${index}][start_time]" class="form-control">
            </div>

            <div class="col-md-2">
                <input type="time" name="entries[${index}][end_time]" class="form-control">
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-row">X</button>
            </div>

        </div>`;

        $('#periods-wrapper').append(html);

        loadSubjects(); // 🔥 important

        index++;
    });

    // REMOVE
    $(document).on('click', '.remove-row', function () {
        $(this).closest('.period-row').remove();
    });

    // 🔥 MAIN FUNCTION
    function loadSubjects() {

        let classId = $('select[name="section_id"]').find(':selected').data('class-id');

        console.log("CLASS ID:", classId);

        if (!classId) return;

        $.get('/admin/get-subjects/' + classId, function (data) {

            console.log("DATA:", data);

            $('#periods-wrapper .subject-dropdown').each(function () {

                let current = $(this);

                current.empty();
                current.append('<option value="">Select Subject</option>');

                data.forEach(function (item) {
                    current.append(`<option value="${item.id}">${item.name}</option>`);
                });

            });

        });
    }

    // 🔥 CHANGE EVENT
    $(document).on('change', 'select[name="section_id"]', function () {
        console.log("CHANGE TRIGGERED"); // debug
        loadSubjects();
    });

});
</script> -->
<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/timetables/create.blade.php ENDPATH**/ ?>