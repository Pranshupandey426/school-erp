

<?php $__env->startSection('content'); ?>

<div class="container mt-4">
    <h4>Assign Subject to Teacher</h4>

    <form action="/admin/assign-subject" method="POST">
        <?php echo csrf_field(); ?>

        <!-- Teacher -->
        <div class="mb-3">
            <label>Teacher</label>
            <select name="staff_id" class="form-control" required>
                <option value="">Select Teacher</option>
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- Class -->
        <div class="mb-3">
            <label>Class</label>
            <select id="classDropdown" name="class_id" class="form-control" required>
                <option value="">Select Class</option>
                <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- Section -->
        <div class="mb-3">
            <label>Section</label>
            <select id="sectionDropdown" name="section_id" class="form-control" required>
                <option value="">Select Section</option>
            </select>
        </div>

        <!-- Subject -->
        <div class="mb-3">
            <label>Subject</label>
            <select id="subjectDropdown" name="subject_id" class="form-control" required>
                <option value="">Select Subject</option>
            </select>
        </div>

        <button class="btn btn-success">Assign</button>
    </form>
</div>

<script>

// LOAD SECTION
document.getElementById('classDropdown').addEventListener('change', function () {

    fetch('/admin/get-sections/' + this.value)
    .then(res => res.json())
    .then(data => {

        let html = '<option>Select Section</option>';

        data.forEach(s => {
            html += `<option value="${s.id}">${s.section_name}</option>`;
        });

        document.getElementById('sectionDropdown').innerHTML = html;
    });

});

// LOAD SUBJECT
document.getElementById('sectionDropdown').addEventListener('change', function () {

    let classId = document.getElementById('classDropdown').value;

    fetch(`/admin/get-subjects/${classId}/${this.value}`)
    .then(res => res.json())
    .then(data => {

        let html = '<option>Select Subject</option>';

        data.forEach(s => {
            html += `<option value="${s.id}">${s.name}</option>`;
        });

        document.getElementById('subjectDropdown').innerHTML = html;
    });

});

</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/teacher_subject_assign/create.blade.php ENDPATH**/ ?>