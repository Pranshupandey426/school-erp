
<?php $__env->startSection('content'); ?>

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      <!-- Page Title -->
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Class Timetable</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="#">Academics</a></li>
                <li class="breadcrumb-item active">Timetable</li>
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

              <!-- Top Add Button -->
              <div class="row mb-4 text-lg-end">
                <div class="col-12">
                  <a href="<?php echo e(route('timetables.create')); ?>">
                    <button type="button" class="btn btn-dark btn-sm">
                      Add New Entry
                      <i class="ri-arrow-right-line align-middle ms-2"></i>
                    </button>
                  </a>
                </div>
              </div>

              <!-- DataTable -->
              <!-- Class Filter -->
<div class="row mb-3">
    <div class="col-md-6">
        <select id="classFilter" class="form-control">
            <option value="">Select Class</option>
            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($section->schoolClass->id); ?>">
                    <?php echo e($section->schoolClass->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="col-md-6">
        <select id="sectionFilter" class="form-control">
            <option value="">Select Section</option>
        </select>
    </div>
</div>

<!-- Timetable Chart -->
<div class="table-responsive">
    <table class="table table-bordered text-center">
        <thead>
    <tr>
        <th style="background:#4CAF50;color:white;">Time</th>
        <th style="background:#FF6F61;color:white;">Monday</th>
        <th style="background:#6C5CE7;color:white;">Tuesday</th>
        <th style="background:#00B894;color:white;">Wednesday</th>
        <th style="background:#0984E3;color:white;">Thursday</th>
        <th style="background:#FD9644;color:white;">Friday</th>
        <th style="background:#E84393;color:white;">Saturday</th>
    </tr>
</thead>
        <tbody id="chartBody"></tbody>
    </table>
</div>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- DataTables Script -->
<?php $__env->startPush('scripts'); ?>
<script>

  const timeColors = [
    "#74b9ff",  // blue
    "#55efc4",  // green
    "#ffeaa7",  // yellow
    "#fab1a0",  // pink
    "#a29bfe",  // purple
    "#81ecec",  // cyan
    "#fd79a8",  // rose
    "#fdcb6e"   // orange
];

const days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

// 🔥 LOAD SECTIONS BASED ON CLASS
$('#classFilter').change(function () {

    let classId = $(this).val();

    if (!classId) return;

    $.get('/admin/get-sections-by-class/' + classId, function (sections) {

        let html = '<option value="">Select Section</option>';

        sections.forEach(sec => {
            html += `<option value="${sec.id}">${sec.section_name}</option>`;
        });

        $('#sectionFilter').html(html);
    });

});

// 🔥 LOAD TIMETABLE WHEN SECTION SELECTED
$('#sectionFilter').change(function () {

    let classId = $('#classFilter').val();
    let sectionId = $(this).val();

    if (!classId || !sectionId) return;

    $.get(`/admin/timetable-chart/${classId}/${sectionId}`, function (data) {

        let html = '';

        let timeSlots = [];

        data.forEach(item => {
            let time = item.start_time.substring(0,5) + '-' + item.end_time.substring(0,5);
            if (!timeSlots.includes(time)) {
                timeSlots.push(time);
            }
        });

        timeSlots.sort();

        timeSlots.forEach((time, index) => {

            html += `<tr>`;
            html += `<td style="
    background:${timeColors[index % timeColors.length]};
    font-weight:bold;
    color:#2d3436;
">
    ${time}
</td>`;

            days.forEach(day => {

                let match = data.find(item => {
                    return item.day === day &&
                        (item.start_time.substring(0,5) + '-' + item.end_time.substring(0,5)) === time;
                });

                if (match) {

    if (match.is_lunch) {
        html += `<td style="background:#ffeaa7;font-weight:bold;color:#d35400;">
            🍱 LUNCH
        </td>`;
    } else {
        html += `<td style="background:#afb1b9;">
            <strong style="color:#2f3542;">${match.subject?.name ?? ''}</strong><br>
            <small style="color:#57606f;">${match.teacher?.name ?? ''}</small>
        </td>`;
    }

} else {
    html += `<td style="background:#fafafa;color:#ccc;">-</td>`;
}

            });

            html += `</tr>`;
        });

        $('#chartBody').html(html);

    });

});
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/timetables/index.blade.php ENDPATH**/ ?>