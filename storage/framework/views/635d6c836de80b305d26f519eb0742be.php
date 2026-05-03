<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('admin/assets/css/login.css')); ?>">
</head>
<body>

    <div class="login-container">
        <!-- Left Side: Login Form -->
        <div class="login-left">
            <div class="form-wrapper">
                <div class="login-header">
                    <h2>Superadmin Portal</h2>
                    <p>Enter your credentials to access the master dashboard.</p>
                </div>

                <?php if(session('error')): ?>
                    <div class="alert alert-error">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('superadmin.login')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="admin@example.com" required autocomplete="email" autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-submit">Sign In</button>
                </form>
            </div>
        </div>

        <!-- Right Side: Content/Image -->
        <div class="login-right">
            <div class="right-content">
                <h1>Manage Seamlessly</h1>
                <p>Welcome to the ultimate command center. Monitor, manage, and scale your school network with unparalleled ease.</p>
            </div>
        </div>
    </div>

</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/auth/superadmin_login.blade.php ENDPATH**/ ?>