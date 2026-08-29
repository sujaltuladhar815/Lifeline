<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$totalDonors = $conn->query("SELECT COUNT(*) AS total FROM registered WHERE role='user'")->fetch_assoc()['total'];

$totalUnits = $conn->query("SELECT IFNULL(SUM(units),0) AS total FROM blood_stock")->fetch_assoc()['total'];

$pendingRequests = $conn->query("SELECT COUNT(*) AS total FROM requests WHERE status='pending'")->fetch_assoc()['total'];

$upcomingEvents = $conn->query("SELECT COUNT(*) AS total FROM events WHERE event_date >= CURDATE()")->fetch_assoc()['total'];

$recentRequests = $conn->query("
    SELECT r.*, u.fullname 
    FROM requests r
    JOIN registered u ON r.user_id = u.id
    ORDER BY r.request_date DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blood Bank Admin Dashboard</title>
<link rel="stylesheet" href="hello1.css">
</head>
<body>
<div class="dashboard">
    <?php include 'sidebar.php'; ?>

    <main class="main-content">
        <header>
            <h1>Admin Dashboard</h1>
            <p>Hello Admin, Welcome back 👋</p>
        </header>

        <section class="cards">
            <div class="card red">
                <h3>Total Donors</h3>
                <p><?= $totalDonors ?></p>
            </div>
            <div class="card green">
                <h3>Available Units</h3>
                <p><?= $totalUnits ?></p>
            </div>
            <div class="card yellow">
                <h3>Pending Requests</h3>
                <p><?= $pendingRequests ?></p>
            </div>
            <div class="card blue">
                <h3>Upcoming Events</h3>
                <p><?= $upcomingEvents ?></p>
            </div>
        </section>

        <section class="table-section">
            <h2>Recent Blood Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Blood Group</th>
                        <th>Hospital</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentRequests->num_rows > 0): ?>
                        <?php while($row = $recentRequests->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['fullname']) ?></td>
                                <td><?= htmlspecialchars($row['blood_group']) ?></td>
                                <td><?= htmlspecialchars($row['hospital']) ?></td>
                                <td>
                                    <span class="status <?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span>
                                </td>
                                <td><?= date("Y-m-d", strtotime($row['request_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No recent requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>

<?php $conn->close(); ?>
