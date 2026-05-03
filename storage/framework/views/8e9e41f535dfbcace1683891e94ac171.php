

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    <div class="card shadow-lg border-0">

        <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center"
     style="background: linear-gradient(90deg,#2c3e50,#4ca1af); color:white; padding:75px 107px;">

    <h5 class="mb-0">📅 Teacher Timetable</h5>

    <div class="d-flex gap-4 align-items-center">

        <!-- NAME -->
        <div class="d-flex flex-column">
            <label class="small text-white mb-1">Teacher Name</label>
            <select id="teacherName" class="form-control custom-select">
                <option value="">Select Name</option>
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>"><?php echo e($t->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        <!-- EMAIL -->
        <div class="d-flex flex-column">
            <label class="small text-white mb-1">Teacher Email</label>
            <select id="teacherEmail" class="form-control custom-select">
                <option value="">Select Email</option>
            </select>
        </div>

    </div>

</div> <!-- ✅ YE CLOSE KARNA THA -->

<div class="card-body">

            <!-- ACTION BAR -->
            <div class="d-flex justify-content-between align-items-center mb-3">

                <button id="addRow" class="btn btn-success px-4">
                    ➕ Add Time Slot
                </button>

                <button id="saveBtn" class="btn btn-primary px-4">
                    💾 Save Timetable
                </button>

            </div>

            <!-- TABLE -->
            <div class="table-responsive">

                <table class="table table-bordered text-center align-middle shadow-sm">

                    <thead>
                        <tr>
                            <th class="bg-success text-white">Time</th>
                            <th class="bg-danger text-white">Mon</th>
                            <th class="bg-purple text-white" style="background:#8e44ad">Tue</th>
                            <th class="bg-info text-white">Wed</th>
                            <th class="bg-primary text-white">Thu</th>
                            <th class="bg-warning text-white">Fri</th>
                            <th class="bg-dark text-white">Sat</th>
                        </tr>
                    </thead>

                    <tbody id="tableBody"></tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- MODAL -->
<div class="modal fade" id="entryModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <div class="modal-header bg-primary text-white">
                <h5 class="mb-0">Add Subject Entry</h5>
            </div>

            <div class="modal-body">

                <!-- SUBJECT -->
                <label class="small">Subject</label>
                <select id="subject_id" class="form-control mb-3">
                    <option value="">Select Subject</option>
                    <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s->id); ?>"><?php echo e($s->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <!-- CLASS -->
                <label class="small">Class</label>
                <select id="class_id" class="form-control mb-3">
                    <option value="">Select Class</option>
                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <!-- SECTION -->
                <label class="small">Section</label>
                <select id="section_id" class="form-control mb-3">
                    <option value="">Select Section</option>
                </select>

                <button id="markFree" class="btn btn-warning w-100">
                    Mark as FREE
                </button>

            </div>

            <div class="modal-footer">
                <button class="btn btn-success w-100" id="saveEntry">
                    Save Entry
                </button>
            </div>

        </div>
    </div>
</div>
<style>
.custom-select {
    min-width: 200px;
    height: 38px;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 14px;
}

.card-header {
    min-height: 80px;
}

.card-header label {
    font-weight: 500;
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>

<script>

console.log("Script Working");

$(document).ready(function(){

let entries = [];
let currentCell = null;

// SELECT TEACHER
let allTeachers = <?php echo json_encode($teachers); ?>;

let selectedTeacherId = null;


// 🔥 NAME SELECT → EMAIL LOAD
$('#teacherName').change(function(){

    let teacherId = $(this).val();

    let teacher = allTeachers.find(t => t.id == teacherId);

    let html = '<option value="">Select Email</option>';

    if(teacher){
        html += `<option value="${teacher.id}">${teacher.email}</option>`;
    }

    $('#teacherEmail').html(html);
});

// 🔥 EMAIL SELECT → FINAL TEACHER ID
$('#teacherEmail').change(function(){

    selectedTeacherId = $(this).val();

    if(!selectedTeacherId) return;

    // 🔥 LOAD EXISTING TIMETABLE
    $.get('/admin/teacher-timetable-data/' + selectedTeacherId, function(data){

        console.log("Loaded Timetable:", data);

        $('#tableBody').html(''); // clear old table

        let grouped = {};

        // 🔥 GROUP BY TIME
        data.forEach(item => {

            let key = item.start_time + '-' + item.end_time;

            if(!grouped[key]){
                grouped[key] = [];
            }

            grouped[key].push(item);
        });

        // 🔥 CREATE TABLE
        Object.keys(grouped).forEach(time => {

            let [start, end] = time.split('-');

            let row = `<tr>
                <td class="fw-bold bg-light">${time}</td>`;

            const days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

            days.forEach(day => {

                let entry = grouped[time].find(e => e.day === day);

                if(entry){

                    if(entry.is_free){
                        row += `<td class="editable" data-day="${day}" data-start="${start}" data-end="${end}">
                                    <span class="badge bg-warning">FREE</span>
                                </td>`;
                    } else {
                        row += `<td class="editable" data-day="${day}" data-start="${start}" data-end="${end}">
                                    <div class="badge bg-info">${entry.subject.name}</div>
                                    <small>${entry.class.name} - ${entry.section.section_name}</small>
                                </td>`;
                    }

                } else {
                    row += `<td class="editable" data-day="${day}" data-start="${start}" data-end="${end}">
                                <span class="text-muted">+</span>
                            </td>`;
                }

            });

            row += `</tr>`;

            $('#tableBody').append(row);

        });

    });

});


// ADD ROW
$('#addRow').click(function(){

    let start = prompt("Start Time (HH:MM)");
    let end = prompt("End Time (HH:MM)");

    if(!start || !end) return;

    let row = `<tr>
        <td class="fw-bold bg-light">${start}-${end}</td>`;

    const days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];

    days.forEach(day => {
        row += `<td class="editable"
                    data-day="${day}"
                    data-start="${start}"
                    data-end="${end}"
                    style="cursor:pointer;">
                    <span class="text-muted">+</span>
                </td>`;
    });

    row += `</tr>`;

    $('#tableBody').append(row);
});


// OPEN MODAL
$(document).on('dblclick','.editable', function(){
    currentCell = $(this);
    let modal = new bootstrap.Modal(document.getElementById('entryModal'));
    modal.show();
});


// LOAD SECTION
$('#class_id').change(function(){

    let classId = $(this).val();

    $.get('/admin/get-sections/' + classId, function(data){

        let html = '<option value="">Select Section</option>';

        data.forEach(sec => {
            html += `<option value="${sec.id}">${sec.section_name}</option>`;
        });

        $('#section_id').html(html);
    });
});


// MARK FREE
$('#markFree').click(function(){

    currentCell.html(`<span class="badge bg-warning">FREE</span>`);

    entries.push({
        day: currentCell.data('day'),
        start_time: currentCell.data('start'),
        end_time: currentCell.data('end'),
        type: 'free'
    });

    bootstrap.Modal.getInstance(document.getElementById('entryModal')).hide();
});


// SAVE ENTRY
$('#saveEntry').click(function(){

    let subject = $('#subject_id').val();
    let subjectText = $('#subject_id option:selected').text();

    let classId = $('#class_id').val();
    let classText = $('#class_id option:selected').text();

    let sectionId = $('#section_id').val();
    let sectionText = $('#section_id option:selected').text();

    if(!subject || !classId || !sectionId){
        alert("All fields required");
        return;
    }

    currentCell.html(`
        <div class="badge bg-info">${subjectText}</div>
        <small>${classText} - ${sectionText}</small>
    `);

    entries.push({
        day: currentCell.data('day'),
        start_time: currentCell.data('start'),
        end_time: currentCell.data('end'),
        subject_id: subject,
        class_id: classId,
        section_id: sectionId,
        type: 'subject'
    });

    bootstrap.Modal.getInstance(document.getElementById('entryModal')).hide();
});


// SAVE TIMETABLE
$('#saveBtn').click(function(){

    if(!selectedTeacherId){
        alert("Select Teacher First");
        return;
    }

    $.ajax({
        url: '/admin/teacher-timetable-store',
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            teacher_id: selectedTeacherId,
            entries: entries
        },
        success: function(){
            alert("Saved Successfully ✅");
            location.reload();
        }
    });

});

});
$.ajax({
    url: '/admin/teacher-timetable-store',
    type: 'POST',
    data: {
        _token: $('meta[name="csrf-token"]').attr('content'),
        teacher_id: selectedTeacherId,
        entries: entries
    },
    success: function(res){
        if(res.success){
            alert("Saved Successfully ✅");
            location.reload();
        } else {
            alert(res.message);
        }
    },
    error: function(err){
        alert(err.responseJSON.message);
    }
});
$.get('/admin/available-teachers', {
    day: selectedDay,
    start_time: selectedStartTime
}, function(data){

    let html = '<option value="">Select Teacher</option>';

    data.forEach(t => {
        html += `<option value="${t.id}">${t.name}</option>`;
    });

    $('#teacherDropdown').html(html);
});
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layout.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/teacher_timetable/index.blade.php ENDPATH**/ ?>