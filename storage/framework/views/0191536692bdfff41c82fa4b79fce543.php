<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plans - Super Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f172a;
            --secondary: #3b82f6;
            --bg-color: #f1f5f9;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #cbd5e1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            display: flex;
            background: var(--bg-color);
            height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--primary);
            color: white;
            padding: 2rem 0;
        }

        .sidebar-header {
            padding: 0 2rem 2rem;
            font-weight: 800;
            font-size: 1.3rem;
        }

        .nav-links {
            list-style: none;
        }

        .nav-item a {
            display: block;
            padding: 1rem 2rem;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-weight: 500;
        }

        .nav-item a:hover,
        .nav-item.active a {
            background: rgba(255,255,255,0.05);
            color: white;
            border-left: 4px solid var(--secondary);
        }

        /* MAIN */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: white;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
        }

        .dashboard-container {
            padding: 2rem;
        }

        /* PLANS */
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px,1fr));
            gap: 20px;
        }

        .plan-card {
            background: white;
            padding: 1.5rem;
            border: 2px solid var(--border);
            transition: 0.3s;
        }

        .plan-card:hover {
            border-color: var(--primary);
            transform: translateY(-4px);
        }

        .highlight {
            border: 2px solid var(--secondary);
            box-shadow: 0 0 0 2px rgba(59,130,246,0.2);
        }

        .plan-title {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .price {
            font-size: 2rem;
            margin: 10px 0;
            font-weight: bold;
        }

        .features {
            margin: 15px 0;
        }

        .feature {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px;
            background: var(--primary);
            color: white;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            width: 100%;
        }

        .btn:hover {
            background: var(--secondary);
        }

    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-header">
        Super Admin
    </div>

    <ul class="nav-links">
        <li class="nav-item">
            <a href="/superadmin/dashboard">Dashboard</a>
        </li>

        <li class="nav-item">
            <a href="/superadmin/create-school">Create School</a>
        </li>

        <li class="nav-item">
            <a href="/superadmin/admin-list">Administrators</a>
        </li>

        <li class="nav-item active">
            <a href="/superadmin/plans">Plans</a>
        </li>
    </ul>
</aside>

<!-- MAIN -->
<main class="main-content">

    <div class="topbar">
        Plans Management
    </div>

    <div class="dashboard-container">

        <div class="plans-grid">

            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="plan-card <?php echo e($plan->name == 'Standard' ? 'highlight' : ''); ?>">

                <div class="plan-title"><?php echo e($plan->name); ?></div>

                <div class="price">₹<?php echo e($plan->price); ?></div>

                <div class="features">
                    <div class="feature">
                        <span>Students</span>
                        <span><?php echo e($plan->max_students); ?></span>
                    </div>

                    <div class="feature">
                        <span>Staff</span>
                        <span><?php echo e($plan->max_staff); ?></span>
                    </div>

                    <div class="feature">
                        <span>Classes</span>
                        <span><?php echo e($plan->max_classes); ?></span>
                    </div>
                </div>

                <a href="/superadmin/edit-plan/<?php echo e($plan->id); ?>" class="btn">
                    Edit Plan
                </a>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

    </div>

</main>

</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/superadmin/plans.blade.php ENDPATH**/ ?>