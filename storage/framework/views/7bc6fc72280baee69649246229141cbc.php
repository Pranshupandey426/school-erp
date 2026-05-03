
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login | Space Studio - Admin & Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo e(asset('admin')); ?>/assets/images/logo1.jpg" />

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
  </head>

  <body class="auth-body-bg">
    <div>
      <div class="container-fluid p-0">
        <div class="row g-0">
          <div class="col-lg-4">
            <div
              class="authentication-page-content p-4 d-flex align-items-center min-vh-100"
            >
              <div class="w-100">
                <div class="row justify-content-center">
                  <div class="col-lg-9">
                    <div>
                      <div class="text-center">
                        <div>
                          <a href="index.html" class="authentication-logo">
                            <img
                              src="<?php echo e(asset('admin')); ?>/assets/images/logo1.jpeg"
                              alt=""
                              height="40"
                              class="auth-logo logo-dark mx-auto"
                            />
                          </a>
                        </div>

                        <h4 class="font-size-18 mt-4">Welcome Back !</h4>
                        <p class="text-muted">
                          Sign in to continue to Space Studio.
                        </p>
                      </div>

                      <div class="p-2 mt-5">

                                                                    <?php if($errors->any()): ?>
                                                <div class="text-danger">
                                                    <ul class="list-unstyled">
                                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li><?php echo e($error); ?></li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>


                                            <?php if(session()->has('error')): ?>
                                                <div class="alert alert-danger">
                                                    <?php echo e(session()->get('error')); ?>

                                                </div>
                                            <?php endif; ?>

                                            <?php if(session()->has('success')): ?>
                                                <div class="alert alert-primary">
                                                    <?php echo e(session()->get('success')); ?>

                                                </div>
                                            <?php endif; ?>


                        <form action="<?php echo e(route('login')); ?>" method="POST">
    <?php echo csrf_field(); ?>
                          <div class="mb-3 auth-form-group-custom mb-4">
                            <i
                              class="ri-user-2-line auti-custom-input-icon"
                            ></i>
                            <label for="username" class="fw-semibold"
                              >Username</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              id="username"
                              name="email"
                              placeholder="Enter username"
                            />
                          </div>

                          <div class="mb-3 auth-form-group-custom mb-4">
                            <i
                              class="ri-lock-2-line auti-custom-input-icon"
                            ></i>
                            <label for="userpassword">Password</label>
                            <input
                              type="password"
                              class="form-control"
                              id="userpassword"
                              name="password"
                              placeholder="Enter password"
                            />
                          </div>

                          <div class="form-check">
                            <input
                              type="checkbox"
                              class="form-check-input"
                              id="customControlInline"
                            />
                            <label
                              class="form-check-label"
                              for="customControlInline"
                              >Remember me</label
                            >
                          </div>

                          <div class="mt-4 text-center">
                            <button onclick="this.innerHTML = 'Trying to Login...'"
                              class="btn btn-primary w-md waves-effect waves-light"
                              type="submit"
                            >
                              Log In
                            </button>

                          </div>

                          <div class="mt-4 text-center">
                            <!-- <a href="/forgot-password" class="text-muted"
                              ><i class="mdi mdi-lock me-1"></i> Forgot your
                              password?</a
                            > -->
                          </div>
                        </form>
                      </div>

                      <div class="mt-5 text-center">
                        <p>
                          <!-- Don't have an account ? -->
                          <!-- <a
                            href="/register"
                            class="fw-medium text-primary"
                          >
                            Register
                          </a> -->
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-8">
            <div class="authentication-bg">
              <div class="bg-overlay"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="<?php echo e(asset('admin')); ?>/assets/libs/jquery/jquery.min.js"></script>
    <script src="<?php echo e(asset('admin')); ?>/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo e(asset('admin')); ?>/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="<?php echo e(asset('admin')); ?>/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="<?php echo e(asset('admin')); ?>/assets/libs/node-waves/waves.min.js"></script>

    <script src="<?php echo e(asset('admin')); ?>/assets/js/app.js"></script>
  </body>
</html>
<?php /**PATH C:\xampp\htdocs\_school-system\resources\views/auth/login.blade.php ENDPATH**/ ?>