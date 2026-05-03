<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Details</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: #f1f5f9;
        margin: 0;
        padding: 20px;
    }

    h2 {
        margin-bottom: 15px;
        color: #0f172a;
    }

    .container {
        max-width: 1200px;
        margin: auto;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #0f172a;
        color: white;
        padding: 12px;
        text-align: left;
        font-size: 14px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
    }

    tr:hover {
        background: #f8fafc;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
    }

    .student {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .staff {
        background: #dcfce7;
        color: #166534;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #64748b;
    }
</style>
</head>

<body>

<div class="container">

    <!-- STUDENTS -->
    <div class="card">
        <h2>🎓 Students</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>

            <tbody>
                @forelse($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>
                        <span class="badge student">
                            {{ $student->plain_password ?? 'N/A' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="empty">No students found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- STAFF -->
    <div class="card">
        <h2>👨‍🏫 Staff</h2>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>

            <tbody>
                @forelse($staff as $s)
                <tr>
                    <td>{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td>
                        <span class="badge staff">
                            {{ $s->plain_password ?? 'N/A' }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="empty">No staff found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>