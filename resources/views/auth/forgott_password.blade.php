
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Recover Password | Space Studio - Admin & Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('admin')}}/assets/images/logo1.jpg" />

    <!-- Bootstrap Css -->
    <link
      href="{{asset('admin')}}/assets/css/bootstrap.min.css"
      id="bootstrap-style"
      rel="stylesheet"
      type="text/css"
    />
    <!-- Icons Css -->
    <link href="{{asset('admin')}}/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link
      href="{{asset('admin')}}/assets/css/app.min.css"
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
                          <a href="index.html" class="">
                            <img
                              src="{{asset('admin')}}/assets/images/logo1.jpeg"
                              alt=""
                              height="40"
                              class="auth-logo logo-dark mx-auto"
                            />
                          </a>
                        </div>

                        <h4 class="font-size-18 mt-4">Reset Password</h4>
                        <p class="text-muted">
                          Reset your password to Space Studio.
                        </p>
                      </div>

                      <div class="p-2 mt-5">
                        {{-- <div class="alert alert-success mb-4" role="alert">
                          Enter your Email and instructions will be sent to you!
                        </div> --}}
                        <form method="post">
                             @csrf
                          <div class="auth-form-group-custom mb-4">
                            <i class="ri-mail-line auti-custom-input-icon"></i>
                            <label for="useremail">Email</label>
                            <input
                              type="email"
                              name="email"
                              class="form-control"
                              id="useremail"
                              placeholder="Enter email"
                            />
                             @if ($errors->any())
                                                        <div class="text-danger">
                                                            <ul class="list-unstyled mb-0">
                                                                @foreach ($errors->all() as $error)
                                                                    <li>{{ $error }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                          </div>

                          <div class="mt-4 text-center">
                            <button
                              class="btn btn-primary w-md waves-effect waves-light" onclick="this.innerHTML ='Sending...'
                              type="submit"
                            >
                              Reset
                            </button>
                          </div>
                        </form>
                      </div>

                      <div class="mt-5 text-center">
                        <p>
                          Don't have an account ?
                          <a
                            href="/admin-login"
                            class="fw-medium text-primary"
                          >
                            Log in
                          </a>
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
    <script src="{{asset('admin')}}/assets/libs/jquery/jquery.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/node-waves/waves.min.js"></script>

    <script src="{{asset('admin')}}/assets/js/app.js"></script>
  </body>
</html>
