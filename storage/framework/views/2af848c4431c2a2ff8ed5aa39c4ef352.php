<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create School - Super Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --primary-hover: #1e293b;
            --secondary: #3b82f6;
            --bg-color: #f1f5f9;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #cbd5e1;
            --accent: #10b981; /* Green for success */
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar Styles (reused from Dashboard) */
        .sidebar {
            width: 280px;
            background: var(--text-main);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 2rem 0;
            border-right: 4px solid var(--secondary);
        }
        .sidebar-header {
            padding: 0 2rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 2rem;
        }
        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .nav-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0;
            padding: 0;
        }
        .nav-item a {
            display: flex;
            align-items: center;
            padding: 1rem 2rem;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 0;
            font-weight: 600;
            transition: all 0.2s ease;
            border-left: 0px solid var(--secondary);
        }
        .nav-item a:hover, .nav-item.active a {
            background: rgba(255, 255, 255, 0.05);
            color: white;
            border-left: 6px solid var(--secondary);
        }
        .nav-item svg {
            margin-right: 12px;
            width: 20px;
            height: 20px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .topbar {
            height: 80px;
            background: var(--surface);
            border-bottom: 2px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }
        .topbar-title h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-main);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .avatar {
            width: 45px;
            height: 45px;
            background: var(--text-main);
            color: white;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            border: 2px solid var(--secondary);
        }

        .dashboard-container {
            padding: 3rem;
            animation: fadeIn 0.6s ease-out;
            display: flex;
            justify-content: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form Layout (centered, elegant form) */
        .form-panel {
            background: var(--surface);
            padding: 3rem 4rem;
            border-radius: 0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
            display: flex;
            flex-direction: column;
            border: none;
        }

        .form-header-content {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .form-header-content h2 {
            font-size: 2.2rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: #111827;
        }

        .form-header-content p {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
        }

        /* Success Alert */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 1rem 1.5rem;
            border: 1px solid #bbf7d0;
            border-radius: 0;
            font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.95rem;
            text-transform: none;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            font-size: 1rem;
            transition: all 0.3s ease;
            outline: none;
            border-radius: 0;
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
            background: #ffffff;
        }

        .btn-submit {
            width: 100%;
            padding: 0.85rem;
            background-color: var(--text-main);
            color: #ffffff;
            border: none;
            border-radius: 0;
            font-size: 1.05rem;
            font-weight: 600;
            text-transform: none;
            cursor: pointer;
            margin-top: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.2);
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
            box-shadow: 0 6px 8px -1px rgba(15, 23, 42, 0.3);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: scale(0.98);
        }

        @media (max-width: 768px) {
            .form-panel {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Super Admin</h2>
        </div>
        <ul class="nav-links">

    <li class="nav-item active">
        <a href="/superadmin/dashboard">Dashboard</a>
    </li>

    <li class="nav-item">
        <a href="/superadmin/create-school">Create School</a>
    </li>

    <li class="nav-item">
        <a href="/superadmin/admin-list">Administrators</a>
    </li>

    <li class="nav-item">
        <a href="/superadmin/plans">Plans</a>
    </li>

</ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-title">
                <h1>Create School</h1>
            </div>
            <div class="user-profile">
                <span style="font-weight: 700; font-size: 0.95rem;">System Admin</span>
                <div class="avatar">SA</div>
            </div>
        </header>

        <div class="dashboard-container">
            <div class="form-panel">
                <div class="form-header-content">
                    <h2>Register New School</h2>
                    <p>Creating a new school entity automatically sets up isolated infrastructure for that institution. An initial administrator account is also prepared.</p>
                </div>

                <?php if(session('success')): ?>
                    <div class="alert-success">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('superadmin.store.school')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>School Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter school name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control" placeholder="Enter full address" required>
                    </div>

                    <div class="form-group">
                        <label>Principal Name</label>
                        <input type="text" name="principal_name" class="form-control" placeholder="Enter principal's name" required>
                    </div>

                    <div class="form-group">
                        <label>Contact Phone</label>
                        <input type="text" name="principal_phone" class="form-control" placeholder="Enter phone number" required>
                    </div>

<div class="form-group">
    <label>Select Plan</label>
    <select name="plan_id" required>
        <option value="">Select Plan</option>

        <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($plan->id); ?>">
            <?php echo e($plan->name); ?> - ₹<?php echo e($plan->price); ?>

        </option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </select>
</div>


                    <button type="submit" class="btn-submit">Register School</button>
                </form>
            </div>
        </div>
    </main>

</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/superadmin/create_school.blade.php ENDPATH**/ ?>