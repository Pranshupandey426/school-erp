<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Administrators</title>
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
            --accent: #ef4444;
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

        /* Sidebar */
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
            padding: 2rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Table Styles */
        .card-panel {
            background: var(--surface);
            padding: 2rem 3rem;
            border-radius: 0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            border: none;
            width: 100%;
            margin: 0 auto;
        }
        
        .card-panel h2 {
            font-size: 1.8rem;
            margin-bottom: 2rem;
            font-weight: 700;
            color: #111827;
            text-transform: none;
            display: block;
            border-bottom: none;
            padding-bottom: 0;
            text-align: left;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 1rem;
        }

        th, td {
            text-align: left;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f9fafb;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        th:first-child {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        th:last-child {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(59, 130, 246, 0.03);
        }

        /* Status Badge */
        .status-badge {
            padding: 0.35rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 0;
            text-transform: none;
            display: inline-block;
            border: 1px solid transparent;
        }

        .status-active {
            color: #166534;
            background: #dcfce7;
            border-color: #bbf7d0;
        }

        .status-blocked {
            color: #991b1b;
            background: #fee2e2;
            border-color: #fecaca;
        }

        /* Actions */
        .action-link {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1.25rem;
            background: var(--surface);
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            border-radius: 0;
            border: 1px solid #d1d5db;
            font-size: 0.85rem;
            text-transform: none;
            transition: all 0.3s ease;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .action-link:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border-color: var(--text-muted);
        }

        .action-link.unblock {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
        }

        .action-link.unblock:hover {
            background: #bbf7d0;
            box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.2);
        }

        .action-link.block {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .action-link.block:hover {
            background: #fecaca;
            box-shadow: 0 4px 6px -1px rgba(220, 38, 38, 0.2);
        }

        /* 🔥 TABLE RESPONSIVE FIX */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border-radius: 6px;
}

/* 🔥 MOBILE OPTIMIZATION */
@media (max-width: 768px) {

    body {
        flex-direction: column;
    }

    /* sidebar top me aa jayega */
    .sidebar {
        width: 100%;
        height: auto;
        border-right: none;
        border-bottom: 4px solid var(--secondary);
    }

    .nav-links {
        flex-direction: row;
        overflow-x: auto;
    }

    .nav-item a {
        padding: 1rem;
        white-space: nowrap;
        border-left: none;
        border-bottom: 3px solid transparent;
    }

    .nav-item.active a {
        border-bottom: 3px solid var(--secondary);
    }

    /* content padding kam */
    .dashboard-container {
        padding: 1rem;
    }

    .card-panel {
        padding: 1rem;
    }

    table {
        min-width: 900px; /* scroll enable */
    }

    th, td {
        padding: 0.75rem;
        font-size: 13px;
    }

    .topbar {
        padding: 1rem;
        height: auto;
    }

    .topbar-title h1 {
        font-size: 1rem;
    }

}
th {
    position: sticky;
    top: 0;
    z-index: 2;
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
                <h1>Administrators</h1>
            </div>
            <div class="user-profile">
                <span style="font-weight: 700; font-size: 0.95rem;">System Admin</span>
                <div class="avatar">SA</div>
            </div>
        </header>

        <div class="dashboard-container">
            <div class="card-panel">
                <h2>Admin List</h2>
                <div class="table-wrapper">
    <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Password</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>School</th>
                        <th>Status</th>
                        <th>Action</th>
                        <th>Classes Limit</th>
                        <th>Student Limit</th>
                        <th>Staff Limit</th>
                        <th>View-Details</th>
                    </tr>

                    <?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td style="font-weight: 600;"><?php echo e($admin->name); ?></td>

    <td><?php echo e($admin->email); ?></td>

    <td><?php echo e($admin->plain_password ?? 'N/A'); ?></td>

    
    <td><?php echo e($admin->phone ?? 'N/A'); ?></td>
    <td><?php echo e($admin->address ?? 'N/A'); ?></td>

    <td style="color: var(--text-muted);"><?php echo e($admin->school->name ?? ''); ?></td>

    <td>
        <span class="status-badge <?php echo e($admin->is_block ? 'status-blocked' : 'status-active'); ?>">
            <?php echo e($admin->is_block ? 'Blocked' : 'Active'); ?>

        </span>
    </td>

    <td>
        <a href="/superadmin/toggle-admin/<?php echo e($admin->id); ?>" class="action-link <?php echo e($admin->is_block ? 'unblock' : 'block'); ?>">
            <?php echo e($admin->is_block ? 'Unblock' : 'Block'); ?>

        </a>
    </td>

    <td><?php echo e($admin->school->max_classes); ?></td>
    <td><?php echo e($admin->school->max_students); ?></td>
    <td><?php echo e($admin->school->max_staff); ?></td>
    <td>
   <a href="/superadmin/admin-details/<?php echo e($admin->id); ?>" class="action-link">
    View
</a>
</td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </table>
</div>
        </div>
    </main>

</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/superadmin/admin_list.blade.php ENDPATH**/ ?>