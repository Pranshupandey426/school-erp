<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        /* Navbar */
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

        /* Dashboard Container */
        .dashboard-container {
            padding: 2rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .welcome-banner {
            background: var(--surface);
            padding: 1.75rem 2rem;
            border-radius: 0;
            border: 2px solid var(--text-main);
            box-shadow: 4px 4px 0px var(--text-main);
            margin-bottom: 2rem;
            border-left: 8px solid var(--secondary);
        }

        .welcome-banner h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }

        .welcome-banner p {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 800px;
            line-height: 1.6;
        }

        /* Action Cards */
        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: var(--surface);
            border-radius: 0;
            padding: 1.5rem;
            box-shadow: 3px 3px 0px var(--border);
            transition: all 0.2s ease;
            text-decoration: none;
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            border: 2px solid var(--border);
            position: relative;
        }

        .action-card:hover {
            box-shadow: 3px 3px 0px var(--text-main);
            border-color: var(--text-main);
            background-color: #f8fafc;
        }

        .action-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 4px;
            background: var(--secondary);
            transition: width 0.3s ease;
        }

        .action-card:hover::before {
            width: 100%;
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            border: 2px solid var(--text-main);
            background: var(--surface);
            color: var(--text-main);
            box-shadow: 2px 2px 0px var(--secondary);
        }

        .action-card h3 {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .action-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
            margin-bottom: 1.5rem;
            flex: 1;
        }

        .card-btn {
            display: inline-flex;
            align-items: center;
            color: var(--surface);
            background: var(--text-main);
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.95rem;
            text-decoration: none;
            border: 2px solid var(--text-main);
            transition: all 0.2s;
        }

        .action-card:hover .card-btn {
            background: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        .card-btn svg {
            width: 18px;
            height: 18px;
            margin-left: 8px;
            transition: transform 0.2s;
        }

        .action-card:hover .card-btn svg {
            transform: translateX(4px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                padding: 1rem 0;
                height: auto;
                border-right: none;
                border-bottom: 4px solid var(--secondary);
            }
            .sidebar-header {
                padding: 1rem 2rem;
                margin-bottom: 0;
                border-bottom: none;
            }
            .nav-links {
                flex-direction: row;
                overflow-x: auto;
                padding: 0;
            }
            .nav-item a {
                padding: 1rem;
                white-space: nowrap;
                border-left: none;
                border-bottom: 0px solid var(--secondary);
            }
            .nav-item a:hover, .nav-item.active a {
                border-left: none;
                border-bottom: 4px solid var(--secondary);
            }
            .dashboard-container {
                padding: 1.5rem;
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
        <!-- Topbar -->
        <header class="topbar">
            <div class="topbar-title">
                <h1>Overview</h1>
            </div>
            <div class="user-profile">
                <span style="font-weight: 500; font-size: 0.95rem;">System Admin</span>
                <div class="avatar">SA</div>
            </div>
        </header>

        <!-- Dashboard Container -->
        <div class="dashboard-container">
            <div class="welcome-banner">
                <h2>Welcome back, Super Admin!</h2>
                <p>Here is what's happening with your school network today. Manage your schools and system administrators from this unified command center.</p>
            </div>

            <div class="grid-cards">

    <div class="action-card">
        <h3>Total Admins</h3>
        <p style="font-size:30px;font-weight:bold"><?php echo e($totalAdmins); ?></p>
    </div>

    <div class="action-card">
        <h3>Total Students</h3>
        <p style="font-size:30px;font-weight:bold"><?php echo e($totalStudents); ?></p>
    </div>

    <div class="action-card">
        <h3>Total Staff</h3>
        <p style="font-size:30px;font-weight:bold"><?php echo e($totalStaff); ?></p>
    </div>

    <div class="action-card">
        <h3>Total Classes</h3>
        <p style="font-size:30px;font-weight:bold"><?php echo e($totalClasses); ?></p>
    </div>

</div>

           
           <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-top:40px;">

    <div style="background:white;padding:20px;">
        <h3>Admins</h3>
        <canvas id="adminChart"></canvas>
    </div>

    <div style="background:white;padding:20px;">
        <h3>Students</h3>
        <canvas id="studentChart"></canvas>
    </div>

    <div style="background:white;padding:20px;">
        <h3>Staff</h3>
        <canvas id="staffChart"></canvas>
    </div>

    <div style="background:white;padding:20px;">
        <h3>Classes</h3>
        <canvas id="classChart"></canvas>
    </div>

</div>
        </div>
    </main>


<script>
document.addEventListener("DOMContentLoaded", function () {

    function createChart(id, label, value, color) {
        new Chart(document.getElementById(id), {
            type: 'line',
            data: {
                labels: ['Start', 'Now'],
                datasets: [{
                    label: label,
                    data: [0, value],
                    borderColor: color,
                    backgroundColor: color + '33',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // 🔥 create 4 charts
    createChart('adminChart', 'Admins', <?php echo e($totalAdmins); ?>, '#3b82f6');
    createChart('studentChart', 'Students', <?php echo e($totalStudents); ?>, '#10b981');
    createChart('staffChart', 'Staff', <?php echo e($totalStaff); ?>, '#f59e0b');
    createChart('classChart', 'Classes', <?php echo e($totalClasses); ?>, '#ef4444');

});
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\_school-system\resources\views/superadmin/dashboard.blade.php ENDPATH**/ ?>