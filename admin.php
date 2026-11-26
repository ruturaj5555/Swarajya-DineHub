<?php
session_start();

// Protect this page — only logged-in admin can access
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

include 'db.php';

// Handle delete reservation
if (isset($_GET['delete'])) {
    $id  = (int) $_GET['delete'];
    $del = "DELETE FROM reservations WHERE id = $id";
    mysqli_query($conn, $del);
    header("Location: admin.php?msg=deleted");
    exit();
}

// Fetch all reservations, newest first
$result       = mysqli_query($conn, "SELECT * FROM reservations ORDER BY created_at DESC");
$total        = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Swarajya Hotel</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Big+Shoulders+Text:wght@300;400;700;900&display=swap');

        * { box-sizing: border-box; }

        body {
            font-family: 'Big Shoulders Text', cursive;
            background: #f5f5f5;
            margin: 0;
        }

        /* ── Top Nav ── */
        .topbar {
            background: #222;
            color: #fff;
            padding: 18px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h1 {
            font-size: 1.8rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
        }
        .topbar .admin-info { font-size: 1rem; color: #aaa; }
        .topbar .admin-info span { color: #fff; font-weight: 700; }
        .btn-logout {
            background: #c0392b;
            color: #fff;
            border: none;
            padding: 8px 22px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-logout:hover { background: #a93226; color: #fff; text-decoration: none; }

        /* ── Stats Bar ── */
        .stats-bar {
            background: #fff;
            padding: 20px 35px;
            border-bottom: 2px solid #eee;
            display: flex;
            align-items: center;
            gap: 30px;
        }
        .stat-box {
            text-align: center;
            padding: 10px 25px;
            background: #f9f9f9;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .stat-box .num  { font-size: 2.2rem; font-weight: 900; color: #222; line-height: 1; }
        .stat-box .lbl  { font-size: 0.85rem; color: #888; text-transform: uppercase; letter-spacing: 1px; }

        /* ── Main Content ── */
        .main { padding: 30px 35px; }

        .section-title {
            font-size: 1.6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #222;
            margin-bottom: 20px;
        }

        /* ── Table ── */
        .table-wrap { background: #fff; border-radius: 4px; overflow-x: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.07); }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 1rem;
        }

        thead tr { background: #222; color: #fff; }
        thead th { padding: 14px 18px; text-align: left; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem; white-space: nowrap; }

        tbody tr { border-bottom: 1px solid #f0f0f0; transition: background 0.15s; }
        tbody tr:hover { background: #fafafa; }
        tbody td { padding: 13px 18px; color: #333; vertical-align: middle; }

        .badge-news {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-yes { background: #e8f5e9; color: #2e7d32; }
        .badge-no  { background: #f5f5f5; color: #999; }

        .btn-delete {
            background: #fdecea;
            color: #c0392b;
            border: none;
            padding: 5px 14px;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-delete:hover { background: #f5c6c2; color: #922b21; text-decoration: none; }

        .no-data { text-align: center; padding: 50px; color: #aaa; font-size: 1.3rem; }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px 20px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 1rem;
        }
    </style>
</head>
<body>

<!-- Top Navigation -->
<div class="topbar">
    <h1>🏨 Swarajya — Admin Panel</h1>
    <div style="display:flex; align-items:center; gap:20px;">
        <div class="admin-info">Logged in as <span><?php echo htmlspecialchars($_SESSION['admin_username']); ?></span></div>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</div>

<!-- Stats Bar -->
<div class="stats-bar">
    <div class="stat-box">
        <div class="num"><?php echo $total; ?></div>
        <div class="lbl">Total Reservations</div>
    </div>
    <div style="color:#aaa; font-size:0.95rem;">Showing all reservations — newest first</div>
</div>

<!-- Main Content -->
<div class="main">

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert-success">✔ Reservation deleted successfully.</div>
    <?php endif; ?>

    <div class="section-title">All Reservations</div>

    <div class="table-wrap">
        <?php if ($total > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Guests</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Comments</th>
                    <th>Newsletter</th>
                    <th>Booked On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo $row['num_people']; ?></td>
                    <td><?php echo date("d M Y", strtotime($row['date'])); ?></td>
                    <td><?php echo date("h:i A", strtotime($row['time'])); ?></td>
                    <td><?php echo $row['comments'] ? htmlspecialchars($row['comments']) : '—'; ?></td>
                    <td>
                        <span class="badge-news <?php echo $row['newsletter'] == 'yes' ? 'badge-yes' : 'badge-no'; ?>">
                            <?php echo $row['newsletter']; ?>
                        </span>
                    </td>
                    <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="admin.php?delete=<?php echo $row['id']; ?>"
                           class="btn-delete"
                           onclick="return confirm('Delete this reservation?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="no-data">No reservations yet.</div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
