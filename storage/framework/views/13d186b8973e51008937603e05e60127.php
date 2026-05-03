
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Space Studio |Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('admin')); ?>/assets/images/ttt.jpg" />

    <!-- jquery.vectormap css -->
    <link
      href="<?php echo e(asset('admin')); ?>/assets/libs/admin-resources/jquery.vectormap/jquery-jvectormap-1.2.2.css"
      rel="stylesheet"
      type="text/css"
    />

    <!-- DataTables -->
    <link
      href="<?php echo e(asset('admin')); ?>/assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css"
      rel="stylesheet"
      type="text/css"
    />

    <!-- Responsive datatable examples -->
    <link
      href="<?php echo e(asset('admin')); ?>/assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css"
      rel="stylesheet"
      type="text/css"
    />

    <!-- Bootstrap Css -->
    <link
      href="<?php echo e(asset('admin')); ?>/assets/css/bootstrap.min.css"
      id="bootstrap-style"
      rel="stylesheet"
      type="text/css"
    />
    <!-- Icons Css -->
    <link href="<?php echo e(asset('admin')); ?>/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link
      href="<?php echo e(asset('admin')); ?>/assets/css/app.min.css"
      id="app-style"
      rel="stylesheet"
      type="text/css"
    />

<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- Add to your layout or this blade -->
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet" />
<!-- <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script> -->
<!-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> -->
<!-- ✅ jQuery MUST BE FIRST -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



  </head>

  <body data-sidebar="dark">
    <!-- <body data-layout="horizontal" data-topbar="dark"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">
      <header id="page-topbar">
        <div class="navbar-header">
          <div class="d-flex">
            <!-- LOGO -->
            <div class="navbar-brand-box">
              <a href="/admin/dashboard" class="logo logo-light">
                <span class="logo-lg">
                  <img
                    src="<?php echo e(asset('admin')); ?>/assets/images/ttt.jpg"
                    alt="logo-light"
                    height="60"
                  />
                </span>
              </a>
            </div>

            <button
              type="button"
              class="btn btn-sm px-3 font-size-24 header-item waves-effect"
              id="vertical-menu-btn"
            >
              <i class="ri-menu-2-line align-middle"></i>
            </button>

            <!-- App Search-->
            <form class="app-search d-none d-lg-block">
              <div class="position-relative">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Search..."
                />
                <span class="ri-search-line"></span>
              </div>
            </form>
          </div>

          <div class="d-flex">
            <div class="dropdown d-inline-block d-lg-none ms-2">
              <button
                type="button"
                class="btn header-item noti-icon waves-effect"
                id="page-header-search-dropdown"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <i class="ri-search-line"></i>
              </button>
              <div
                class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                aria-labelledby="page-header-search-dropdown"
              >
                <form class="p-3">
                  <div class="mb-3 m-0">
                    <div class="input-group">
                      <input
                        type="text"
                        class="form-control"
                        placeholder="Search ..."
                      />
                      <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                          <i class="ri-search-line"></i>
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <div class="dropdown d-none d-lg-inline-block ms-1">
              <button
                type="button"
                class="btn header-item noti-icon waves-effect"
                data-toggle="fullscreen"
              >
                <i class="ri-fullscreen-line"></i>
              </button>
            </div>

            <div class="dropdown d-inline-block">
              <button
                type="button"
                class="btn header-item noti-icon waves-effect"
                id="page-header-notifications-dropdown"
                data-bs-toggle="dropdown"
                aria-expanded="false"
              >
                <i class="ri-notification-3-line"></i>
                <span class="noti-dot"></span>
              </button>
              <div
                class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                aria-labelledby="page-header-notifications-dropdown"
              >
                <div class="p-3">
                  <div class="row align-items-center">
                    <div class="col">
                      <h6 class="m-0">Notifications</h6>
                    </div>
                    <div class="col-auto">
                      <a href="#!" class="small"> View All</a>
                    </div>
                  </div>
                </div>
                <div data-simplebar style="max-height: 230px">
                  <a href="" class="text-reset notification-item">
                    <div class="d-flex">
                      <div class="avatar-xs me-3">
                        <span
                          class="avatar-title bg-primary rounded-circle font-size-16"
                        >
                          <i class="ri-shopping-cart-line"></i>
                        </span>
                      </div>
                      <div class="flex-1">
                        <h6 class="mb-1">Your order is placed</h6>
                        <div class="font-size-12 text-muted">
                          <p class="mb-1">
                            If several languages coalesce the grammar
                          </p>
                          <p class="mb-0">
                            <i class="mdi mdi-clock-outline"></i> 3 min ago
                          </p>
                        </div>
                      </div>
                    </div>
                  </a>
                  <a href="" class="text-reset notification-item">
                    <div class="d-flex">
                      <img
                        src="<?php echo e(asset('admin')); ?>/assets/images/users/avatar-3.jpg"
                        class="me-3 rounded-circle avatar-xs"
                        alt="user-pic"
                      />
                      <div class="flex-1">
                        <h6 class="mb-1">James Lemire</h6>
                        <div class="font-size-12 text-muted">
                          <p class="mb-1">
                            It will seem like simplified English.
                          </p>
                          <p class="mb-0">
                            <i class="mdi mdi-clock-outline"></i> 1 hours ago
                          </p>
                        </div>
                      </div>
                    </div>
                  </a>
                  <a href="" class="text-reset notification-item">
                    <div class="d-flex">
                      <div class="avatar-xs me-3">
                        <span
                          class="avatar-title bg-success rounded-circle font-size-16"
                        >
                          <i class="ri-checkbox-circle-line"></i>
                        </span>
                      </div>
                      <div class="flex-1">
                        <h6 class="mb-1">Your item is shipped</h6>
                        <div class="font-size-12 text-muted">
                          <p class="mb-1">
                            If several languages coalesce the grammar
                          </p>
                          <p class="mb-0">
                            <i class="mdi mdi-clock-outline"></i> 3 min ago
                          </p>
                        </div>
                      </div>
                    </div>
                  </a>

                  <a href="" class="text-reset notification-item">
                    <div class="d-flex">
                      <img
                        src="<?php echo e(asset('admin')); ?>/assets/images/users/avatar-4.jpg"
                        class="me-3 rounded-circle avatar-xs"
                        alt="user-pic"
                      />
                      <div class="flex-1">
                        <h6 class="mb-1">Salena Layfield</h6>
                        <div class="font-size-12 text-muted">
                          <p class="mb-1">
                            As a skeptical Cambridge friend of mine occidental.
                          </p>
                          <p class="mb-0">
                            <i class="mdi mdi-clock-outline"></i> 1 hours ago
                          </p>
                        </div>
                      </div>
                    </div>
                  </a>
                </div>
                <div class="p-2 border-top">
                  <div class="d-grid">
                    <a
                      class="btn btn-sm btn-link font-size-14 text-center"
                      href="javascript:void(0)"
                    >
                      <i class="mdi mdi-arrow-right-circle me-1"></i> View
                      More..
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="dropdown d-inline-block user-dropdown">
              <button
                type="button"
                class="btn header-item waves-effect"
                id="page-header-user-dropdown"
                data-bs-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
              >
                <img
                  class="rounded-circle header-profile-user"
                  src="<?php echo e(asset('admin')); ?>/assets/images/users/avatar-2.jpg"
                  alt="Header Avatar"
                />
           <span class="d-none d-xl-inline-block ms-1">
    <?php echo e(Auth::guard('web')->check() 
            ? Auth::guard('web')->user()->name 
            : (Auth::guard('staff')->check() ? Auth::guard('staff')->user()->name : 'Guest')); ?>

</span>

                <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
              </button>
            <?php
    $adminUser = Auth::guard('web')->user();
    $staffUser = Auth::guard('staff')->user();
?>

<div class="dropdown-menu dropdown-menu-end">
    <?php if($adminUser): ?>
        <!-- Admin sees all options -->
        <a class="dropdown-item" href="/admin/profile">
            <i class="ri-user-line align-middle me-1"></i> Profile
        </a>

        <a class="dropdown-item d-block" href="settings.html">
            <i class="ri-settings-2-line align-middle me-1"></i> Settings
        </a>

        <div class="dropdown-divider"></div>
    <?php endif; ?>

    <!-- Both admin and staff see logout -->
    <a class="dropdown-item text-danger" href="/logout">
        <i class="ri-shut-down-line align-middle me-1 text-danger"></i> Logout
    </a>
</div>

            </div>
          </div>
        </div>
      </header>
      



      <!-- ========== Left Sidebar Start ========== -->
      <div class="vertical-menu">
        <div data-simplebar class="h-100">
          <!--- Sidemenu -->
          <div id="sidebar-menu">
            <!-- Left Menu Start -->
           <ul class="metismenu list-unstyled" id="side-menu">
    <li class="menu-title">Menu</li>

   <li>
    <a href="<?php echo e(Auth::guard('web')->check() ? '/admin/dashboard' : (Auth::guard('staff')->check() ? '/staff/dashboard' : '#')); ?>" class="waves-effect">
        <i class="ri-dashboard-line"></i>
        <span>Dashboard</span>
    </a>
</li>


    <?php
        // Get the logged-in user from either guard
        $adminUser = Auth::guard('web')->user();
        $staffUser = Auth::guard('staff')->user();
    ?>

    <?php if($adminUser): ?>
        <!-- Full admin menu for admin users -->
        <li>
            <a href="javascript: void(0);" class="has-arrow waves-effect">
                <i class="ri-user-add-line"></i> 
                <span>Add Staff</span> 
            </a>
            <ul class="sub-menu" aria-expanded="false">
                <li><a href="<?php echo e(route('staff.create')); ?>">Add Staff</a></li>
                <li><a href="<?php echo e(route('staff.index')); ?>">Staff List</a></li>
            </ul>
        </li>

<li>
    <a href="javascript: void(0);" class="has-arrow waves-effect">
        <i class="ri-user-line"></i> 
        <span>Student Management</span> 
    </a>
    <ul class="sub-menu" aria-expanded="false">
        <li><a href="<?php echo e(route('students.create')); ?>">Add Student</a></li>
        <li><a href="<?php echo e(route('students.index')); ?>">Student List</a></li>
    </ul>
</li>

<li>
    <a href="javascript: void(0);" class="has-arrow waves-effect">
        <i class="ri-book-2-line"></i> 
        <span>Subjects</span> 
    </a>
    <ul class="sub-menu" aria-expanded="false">
        <li><a href="<?php echo e(route('subjects.create')); ?>">Add Subject</a></li>
        <li><a href="<?php echo e(route('subjects.index')); ?>">Subject List</a></li>
    </ul>
</li>

<li>
    <a href="javascript: void(0);" class="has-arrow waves-effect">
        <i class="ri-notification-3-line"></i> 
        <span>Notices</span> 
    </a>
    <ul class="sub-menu" aria-expanded="false">
        <li><a href="<?php echo e(route('notices.create')); ?>">Add Notice</a></li>
        <li><a href="<?php echo e(route('notices.index')); ?>">Notice List</a></li>
    </ul>
</li>


<li>
  <a href="<?php echo e(route('fees.index')); ?>">
    <i class="ri-money-rupee-circle-line"></i>
    <span>Fees</span>
  </a>
</li>

<li>
    <a href="/admin/assign-class-teacher">Assign Class Teacher</a>
</li>

<li>
    <a href="/admin/class-teacher-list">View Assigned Teachers</a>
</li>

<li>
    <a href="javascript: void(0);" class="has-arrow waves-effect">
        <i class="ri-slideshow-line"></i> 
        <span>Courses</span> 
    </a>
    <ul class="sub-menu" aria-expanded="false">
        <li><a href="<?php echo e(route('courses.create')); ?>">Add Course</a></li>
        <li><a href="<?php echo e(route('courses.index')); ?>">Course List</a></li>
    </ul>
</li>


<li>
    <a href="javascript: void(0);" class="has-arrow waves-effect">
        <i class="ri-building-line"></i> 
        <span>School Classes</span> 
    </a>
    <ul class="sub-menu" aria-expanded="false">
        <li><a href="<?php echo e(route('school-classes.create')); ?>">Add Class</a></li>
        <li><a href="<?php echo e(route('school-classes.index')); ?>">Class List</a></li>
    </ul>
</li>

<li>
  <a href="javascript: void(0);" class="has-arrow waves-effect">
    <i class="ri-layout-row-line"></i> 
    <span>Sections</span> 
  </a>
  <ul class="sub-menu" aria-expanded="false">
    <li><a href="<?php echo e(route('sections.create')); ?>">Add Section</a></li>
    <li><a href="<?php echo e(route('sections.index')); ?>">Section List</a></li>
  </ul>
</li>


<li>
  <a href="javascript: void(0);" class="has-arrow waves-effect">
    <i class="ri-building-4-line"></i>
    <span>Classrooms</span>
  </a>
  <ul class="sub-menu" aria-expanded="false">
    <li><a href="<?php echo e(route('classrooms.create')); ?>">Add Classroom</a></li>
    <li><a href="<?php echo e(route('classrooms.index')); ?>">Classroom List</a></li>
  </ul>
</li>



<li>
  <!-- <a href="javascript: void(0);" class="has-arrow waves-effect">
    <i class="ri-time-line"></i>
    <span>Time Table</span>
  </a> -->
  <li>
  <a href="javascript:void(0);" class="has-arrow waves-effect">
    <i class="ri-book-open-line"></i>
    <span>Academic Management</span>
  </a>

  <ul class="sub-menu" aria-expanded="false">

    <li>
        <a href="<?php echo e(route('timetables.index')); ?>">
            Class Timetable
        </a>
    </li>

    <li>
        <a href="/admin/teacher-timetable">
            Teacher Timetable
        </a>
    </li>

    <!-- <li>
        <a href="/admin/assign-class-teacher">
            Assign Class Teacher
        </a>
    </li> -->
<!-- 
    <li>
        <a href="/admin/class-teacher-list">
            View Assigned Teachers
        </a>
    </li> -->

    <!-- 🔥 YE IMPORTANT -->
    <li>
        <a href="/admin/assign-subject">
            Assign Subject to Teacher
        </a>
    </li>

  </ul>
</li>
  <ul class="sub-menu" aria-expanded="false">
    <!-- <li><a href="<?php echo e(route('timetables.create')); ?>">Add Time Table</a></li>
    <li><a href="<?php echo e(route('timetables.index')); ?>">Time Table List</a></li>
  </ul>
  <ul class="sub-menu" aria-expanded="false">
    
    <li>
        <a href="/admin/teacher-timetable">
            Teacher Timetable
        </a>
    </li> -->

</ul>
</li>

<li>
  <a href="javascript:void(0);" class="has-arrow waves-effect">
    <i class="ri-file-list-3-line"></i> 
    <span>Exam</span>
  </a>
  <ul class="sub-menu" aria-expanded="false">
    <li><a href="<?php echo e(route('exams.create')); ?>">Add Exam</a></li>
    <li><a href="<?php echo e(route('exams.index')); ?>">Exam List</a></li>
  </ul>
</li>


<li>
  <a href="javascript:void(0);" class="has-arrow waves-effect">
    <i class="ri-bar-chart-box-line"></i>
    <span>Exam Results</span>
  </a>
  <ul class="sub-menu" aria-expanded="false">
    <li><a href="<?php echo e(route('exam-results.create')); ?>">Upload Result</a></li>
    <li><a href="<?php echo e(route('marksheet.show')); ?>">Regular Exam Marksheet</a></li>
    
  </ul>
</li>








        <li class="menu-title">Components</li>

        <li>
            <a href="javascript: void(0);" class="has-arrow waves-effect">
                <i class="ri-account-circle-line"></i>
                <span>Authentication</span>
            </a>
            <ul class="sub-menu" aria-expanded="false">
                <li><a href="/admin/profile">Profile</a></li>
                <li><a href="settings.html">Settings</a></li>
                <li><a href="/admin-login">Login</a></li>
                <li><a href="/register">Register</a></li>
            </ul>
        </li>
    <?php elseif($staffUser): ?>
        <!-- Minimal menu for staff users -->
        <!-- Only dashboard link shown (already above) -->
    <?php else: ?>
        <!-- Optionally, show minimal menu or no menu if not logged in -->
    <?php endif; ?>
</ul>

          </div>
          <!-- Sidebar -->
        </div>
      </div>
      <!-- Left Sidebar End -->




      <div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <?php echo $__env->yieldContent('content'); ?>

        </div>
    </div>
</div>



         <footer class="footer">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-12 text-center">
                <script>
                  document.write(new Date().getFullYear());
                </script>
                © Space Studio.
              </div>
            </div>
          </div>
        </footer>
      </div>
      <!-- end main content-->
    </div>
    <!-- END layout-wrapper -->

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    <?php if(session('success')): ?>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '<?php echo e(session('success')); ?>',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    <?php endif; ?>

    <?php if(session('error')): ?>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '<?php echo e(session('error')); ?>',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    <?php endif; ?>
</script>





  <!-- ✅ 1. jQuery FIRST -->


<!-- ✅ 2. Bootstrap -->
<script src="<?php echo e(asset('admin')); ?>/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ✅ 3. Plugins (DEPEND ON jQuery) -->
<script src="<?php echo e(asset('admin')); ?>/assets/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo e(asset('admin')); ?>/assets/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo e(asset('admin')); ?>/assets/libs/node-waves/waves.min.js"></script>


<!-- ✅ 4. DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- ❌ REMOVE duplicate datatable (important) -->
<!-- REMOVE THESE -->
<!-- <?php echo e(asset('admin')); ?>/assets/libs/datatables.net/js/jquery.dataTables.min.js -->
<!-- <?php echo e(asset('admin')); ?>/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js -->

<!-- ✅ 5. App -->
<script src="<?php echo e(asset('admin')); ?>/assets/js/app.js"></script>


<!-- ✅ YOUR CUSTOM SCRIPT -->
<script>
$(document).ready(function () {

    let index = 1;

    function loadSubjects() {

        let classId = $('select[name="section_id"]').find(':selected').data('class-id');

        if (!classId) return;

        $.get('/admin/get-subjects/' + classId, function (data) {

            $('.subject-dropdown').each(function () {

    let current = $(this);

    let selectedValue = current.val(); // 🔥 SAVE OLD VALUE

    current.empty();
    current.append('<option value="">Select Subject</option>');
    current.append('<option value="lunch">🍱 Lunch Break</option>');

    data.forEach(function (item) {
        current.append(`<option value="${item.id}">${item.name}</option>`);
    });

    // 🔥 RESTORE SELECTED VALUE
    if (selectedValue) {
        current.val(selectedValue);
    }

});

        });

    }

    function loadTeachers() {

        $.get('/admin/get-teachers', function (data) {

            $('.teacher-dropdown').each(function () {

    let current = $(this);

    let selectedValue = current.val(); // 🔥 SAVE OLD

    current.empty();
    current.append('<option value="">Select Teacher</option>');

    data.forEach(function (item) {
        current.append(`<option value="${item.id}">${item.name}</option>`);
    });

    // 🔥 RESTORE
    if (selectedValue) {
        current.val(selectedValue);
    }

});

        });

    }

    // 🔥 CHANGE CLASS
    $(document).on('change', 'select[name="section_id"]', function () {
        loadSubjects();
        loadTeachers();
    });

    // 🔥 ADD ROW
    $(document).on('click', '.add-row', function () {

        let html = `
        <div class="row period-row mb-3">

            <div class="col-md-3">
                <select name="entries[${index}][subject_id]" class="form-control subject-dropdown">
    <option value="">Select Subject</option>
    <option value="lunch">🍱 Lunch Break</option>
</select>
            </div>

            <div class="col-md-3">
                <select name="entries[${index}][teacher_id]" class="form-control teacher-dropdown">
                    <option value="">Select Teacher</option>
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

        loadSubjects();
        loadTeachers();

        index++;
    });

    // REMOVE
    $(document).on('click', '.remove-row', function () {
        $(this).closest('.period-row').remove();
    });

$(document).on('change', '.subject-dropdown', function () {
    let val = $(this).val();
    let teacherSelect = $(this).closest('.row').find('.teacher-dropdown');

    if (val === 'lunch') {
        teacherSelect.val('');
        teacherSelect.prop('disabled', true);
    } else {
        teacherSelect.prop('disabled', false);
    }
});

});
</script>
    <!-- <?php echo $__env->yieldContent('scripts'); ?> -->
    <?php echo $__env->yieldPushContent('scripts'); ?>
  </body>
</html>
<?php /**PATH C:\xampp\htdocs\_school-system\resources\views/admin/layout/sidebar.blade.php ENDPATH**/ ?>