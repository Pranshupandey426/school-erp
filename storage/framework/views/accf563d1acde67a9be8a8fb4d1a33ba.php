
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Create Exam</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="<?php echo e(route('exams.index')); ?>">Exams</a></li>
                <li class="breadcrumb-item active">Create Exam</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Section -->
      <!-- CLASS -->
<form action="<?php echo e(route('exams.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <!-- CLASS -->
    <div class="mb-3">
        <label>Class</label>
        <select name="class_id" id="classDropdown" class="form-control" required>
            <option value="">Select Class</option>
            <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($class->id); ?>"><?php echo e($class->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <!-- SECTION -->
    <div class="mb-3">
        <label>Section</label>
        <select name="section_id" id="sectionDropdown" class="form-control" required>
            <option value="">Select Section</option>
        </select>
    </div>

    <!-- TITLE -->
    <div class="mb-3">
        <label>Exam Title</label>
        <input type="text" name="title" class="form-control" placeholder="Exam Title" required>
    </div>

    <hr>

    <div id="examRows"></div>

    <button type="button" id="addRow" class="btn btn-primary mb-3">
        + Add Exam
    </button>

    <!-- 🔥 SAVE BUTTON -->
    <button type="submit" class="btn btn-success">
        Save Exam Sheet
    </button>

</form>

<!-- SECTION -->


<!-- TITLE -->


    </div>
  </div>
</div>
<script>
let index = 0;

// LOAD SECTION
document.getElementById('classDropdown').addEventListener('change', function () {

    let classId = this.value;

    fetch(`/admin/exam/get-sections/${classId}`)
    .then(res => res.json())
    .then(data => {

        let section = document.getElementById('sectionDropdown');
        section.innerHTML = '<option>Select Section</option>';

        data.forEach(s => {
            section.innerHTML += `<option value="${s.id}">${s.section_name}</option>`;
        });

    })
    .catch(err => {
        console.error("SECTION ERROR:", err);
    });
});

// ADD ROW
document.getElementById('addRow').addEventListener('click', function () {

    let classId = document.getElementById('classDropdown').value;
    let sectionId = document.getElementById('sectionDropdown').value;

    if (!classId || !sectionId) {
        alert('Select class & section first');
        return;
    }

    fetch(`/admin/get-subjects/${classId}/${sectionId}`)
    .then(res => res.json())
    .then(data => {

        console.log("SUBJECT DATA:", data); // 🔥 DEBUG

        let subjectOptions = '<option>Select Subject</option>';

        data.forEach(sub => {
            subjectOptions += `<option value="${sub.id}">${sub.name}</option>`;
        });

        let html = `
        <div class="row mb-2">

            <div class="col-md-3">
                <select name="entries[${index}][subject_id]" class="form-control">
                    ${subjectOptions}
                </select>
            </div>

            <div class="col-md-3">
                <input type="date" name="entries[${index}][exam_date]" class="form-control">
            </div>

            <div class="col-md-2">
                <input type="time" name="entries[${index}][start_time]" class="form-control">
            </div>

            <div class="col-md-2">
                <input type="time" name="entries[${index}][end_time]" class="form-control">
            </div>

            <div class="col-md-2">
                <button type="button" class="btn btn-danger removeRow">X</button>
            </div>

        </div>`;

        document.getElementById('examRows').insertAdjacentHTML('beforeend', html);

        index++;
    })
    .catch(err => {
        console.error("SUBJECT ERROR:", err);
        alert("Subjects load nahi ho rahe ❌");
    });
});

// REMOVE ROW
document.addEventListener('click', function(e){
    if(e.target.classList.contains('removeRow')){
        e.target.closest('.row').remove();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/exams/create.blade.php ENDPATH**/ ?>