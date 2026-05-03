<!-- <!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <title>Register | Space Studio - Admin & Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{asset('admin')}}/assets/images/logo1.jpg" />

    <link href="{{asset('admin')}}/assets/css/bootstrap.min.css" rel="stylesheet" />
    <link href="{{asset('admin')}}/assets/css/icons.min.css" rel="stylesheet" />
    <link href="{{asset('admin')}}/assets/css/app.min.css" rel="stylesheet" />
  </head>

  <body class="auth-body-bg">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-lg-4">
          <div class="authentication-page-content p-4 d-flex align-items-center min-vh-100">
            <div class="w-100">
              <div class="row justify-content-center">
                <div class="col-lg-9">
                  <div class="text-center">
                    <a href="/" class="authentication-logo">
                      <img src="{{asset('admin')}}/assets/images/logo1.jpeg" alt="" height="40" />
                    </a>
                    <h4 class="mt-4">Create your account</h4>
                    <p class="text-muted">Register to continue to Space Studio.</p>
                  </div>

                  <div class="p-2 mt-4">
                    @if ($errors->any())
                      <div class="text-danger">
                        <ul class="list-unstyled">
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif

                    @if (session('error'))
                      <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('register') }}" method="post">
                      @csrf

                      <div class="mb-3 auth-form-group-custom">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter full name" value="{{ old('name') }}">
                      </div>

                      <div class="mb-3 auth-form-group-custom">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Enter email" value="{{ old('email') }}">
                      </div>

                      <div class="mb-3 auth-form-group-custom">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter password">
                      </div>

                      <div class="mb-3 auth-form-group-custom">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password">
                      </div>

                  

                      <div class="mt-4 text-center">
                        <button onclick="this.innerHTML='Registering...'" class="btn btn-primary w-md" type="submit">
                          Register
                        </button>
                      </div>

                      <div class="mt-4 text-center">
                        <p>
                          Already have an account?
                          <a href="{{ route('login') }}" class="fw-medium text-primary">Login</a>
                        </p>
                      </div>
                    </form>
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

    <!-- Scripts -->
    <script src="{{asset('admin')}}/assets/libs/jquery/jquery.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="{{asset('admin')}}/assets/libs/node-waves/waves.min.js"></script>
    <script src="{{asset('admin')}}/assets/js/app.js"></script>
  </body>
</html> -->
