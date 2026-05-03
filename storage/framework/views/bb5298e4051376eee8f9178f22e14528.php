<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Plan</title>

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
            --success: #16a34a;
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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* FORM CARD */
        .card {
            background: white;
            padding: 2rem;
            width: 100%;
            max-width: 500px;
            border: 2px solid var(--border);
        }

        .card h2 {
            margin-bottom: 10px;
        }

        .plan-badge {
            background: var(--secondary);
            color: white;
            padding: 5px 10px;
            display: inline-block;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #dcfce7;
            color: var(--success);
            padding: 10px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: white;
            border: none;
            font-weight: 600;
            cursor: pointer;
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
        Edit Plan
    </div>

    <div class="dashboard-container">

        <div class="card">

            <h2>Edit Plan</h2>

            <div class="plan-badge">
                <?php echo e($plan->name); ?> Plan
            </div>

            <?php if(session('success')): ?>
                <div class="success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(url('/superadmin/update-plan/'.$plan->id)); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" value="<?php echo e($plan->price); ?>" required>
                </div>

                <div class="form-group">
                    <label>Max Students</label>
                    <input type="number" name="max_students" value="<?php echo e($plan->max_students); ?>" required>
                </div>

                <div class="form-group">
                    <label>Max Staff</label>
                    <input type="number" name="max_staff" value="<?php echo e($plan->max_staff); ?>" required>
                </div>

                <div class="form-group">
                    <label>Max Classes</label>
                    <input type="number" name="max_classes" value="<?php echo e($plan->max_classes); ?>" required>
                </div>

                <button type="submit" class="btn">
                    Update Plan
                </button>

            </form>

        </div>

    </div>

</main>

</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/superadmin/edit_plan.blade.php ENDPATH**/ ?>