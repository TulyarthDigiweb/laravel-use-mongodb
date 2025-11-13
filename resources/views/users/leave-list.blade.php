<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Requests</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ---------- General Styles ---------- */
        body {
            background: linear-gradient(135deg, #eef2ff, #f9fafb);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .container {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(93, 102, 255, 0.1);
            padding: 45px 40px;
            margin-top: 60px;
            transition: 0.3s;
        }

        .container:hover {
            box-shadow: 0 20px 50px rgba(93, 102, 255, 0.15);
        }

        h2 {
            font-weight: 700;
            font-size: 1.9rem;
            color: #1f1f39;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        h2 span {
            color: #5a67d8;
        }

        /* ---------- Button Styles ---------- */
        .btn-secondary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: #fff;
            font-weight: 500;
            border-radius: 12px;
            padding: 8px 16px;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.6);
        }

        /* ---------- Table Styles ---------- */
        .table-wrapper {
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }

        table {
            margin-bottom: 0;
        }

        thead {
            background: linear-gradient(135deg, #5a67d8, #764ba2);
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-size: 0.9rem;
        }

        th {
            padding: 14px 12px;
        }

        tbody tr {
            transition: all 0.25s ease;
        }

        tbody tr:hover {
            background-color: #f1f3ff !important;
            transform: scale(1.005);
        }

        tbody td {
            vertical-align: middle !important;
            font-size: 0.95rem;
        }

        tbody tr:nth-child(even) {
            background-color: #fafbff;
        }

        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .text-muted.small {
            font-size: 0.85rem;
            color: #7d7d8d !important;
        }

        /* ---------- Badge Styles ---------- */
        .badge {
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #facc15, #fbbf24);
            color: #1f2937;
            box-shadow: 0 2px 8px rgba(250, 204, 21, 0.4);
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            box-shadow: 0 2px 8px rgba(34, 197, 94, 0.4);
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #ef4444, #f87171);
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
        }

        /* ---------- Alert ---------- */
        .alert-success {
            border-radius: 10px;
            background: #d1fae5;
            color: #065f46;
            font-weight: 500;
            border: none;
        }

        /* ---------- Subtle Animations ---------- */
        @keyframes fadeInUp {
            from {
                transform: translateY(15px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .container, .table-wrapper {
            animation: fadeInUp 0.6s ease-in-out;
        }
    </style>
</head>

<body class="p-4">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Leave Requests for <span>{{ $user->name }}</span></h2>
        <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">← Back to Users</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-wrapper">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>_id </th>
                    <th>Leave ID</th>
                    <th>Reason</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leaves as $index => $leave)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-muted small">{{ $leave->_id }}</td>
                        <td><strong>{{ $leave->leave_id }}</strong></td>
                        <td>{{ $leave->reason }}</td>
                        <td>{{ $leave->from_date }}</td>
                        <td>{{ $leave->to_date }}</td>
                        <td>
                            @if($leave->status === 'Pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($leave->status === 'Approved')
                                <span class="badge bg-success">Approved</span>
                            @else
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No leave records found for this user</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
