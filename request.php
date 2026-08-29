<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if (isset($_POST['update_status'])) {
    $id = (int)$_POST['request_id'];
    $status = $_POST['status'];
    $blood_group = $_POST['blood_group'];

    if ($status == 'approved') {
        $stockQuery = $conn->query("SELECT units FROM blood_stock WHERE blood_group='$blood_group'");
        $stockRow = $stockQuery->fetch_assoc();
        $stock = $stockRow ? (int)$stockRow['units'] : 0;

        if ($stock <= 0) {
            echo "<script>alert('Cannot approve. Stock for $blood_group is 0.'); window.location.href='request.php';</script>";
            exit;
        } else {
            $conn->query("UPDATE blood_stock SET units = units - 1 WHERE blood_group='$blood_group'");
        }
    }

    $stmt = $conn->prepare("UPDATE requests SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: request.php");
    exit;
}

$totalRequests = $conn->query("SELECT COUNT(*) AS total FROM requests")->fetch_assoc()['total'];
$pendingRequests = $conn->query("SELECT COUNT(*) AS total FROM requests WHERE status='pending'")->fetch_assoc()['total'];
$approvedRequests = $conn->query("SELECT COUNT(*) AS total FROM requests WHERE status='approved'")->fetch_assoc()['total'];
$cancelledRequests = $conn->query("SELECT COUNT(*) AS total FROM requests WHERE status='cancelled'")->fetch_assoc()['total'];

$requests = $conn->query("
    SELECT r.id, reg.fullname AS user_name, r.blood_group, r.hospital, r.status, r.request_date
    FROM requests r
    JOIN registered reg ON r.user_id = reg.id
    ORDER BY r.request_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Admin - Blood Requests</title>
<link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dashboard.css">

<style>
.main-content { margin-right:50px; margin-bottom:40px; }
h1 { color:#c62828; font-family:'Montserrat', sans-serif; margin-bottom:20px; }

.analytics-cards { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:30px; }
.card { flex:1; min-width:180px; background:#fff; border-radius:12px; box-shadow:0 2px 6px rgba(0,0,0,0.1); padding:20px; text-align:center; border-top:5px solid #c62828; }
.card h3 { margin:0; color:#c62828; font-size:18px; }
.card p { font-size:22px; font-weight:600; color:#333; margin-top:5px; }

.requests-table { width:100%; border-collapse:collapse; }
.requests-table th, .requests-table td { border:1px solid #ccc; padding:10px; text-align:center; }
.requests-table th { background:#c62828; color:white; position:sticky; top:0; z-index:1; }
.requests-table tr:nth-child(even) { background:#f9f9f9; }

select { padding:6px 8px; border-radius:5px; border:1px solid #ccc; }
button { padding:6px 10px; border:none; border-radius:5px; background:#c62828; color:white; cursor:pointer; }
button:hover { opacity:0.9; }
</style>
</head>

<body>
<div class="dashboard">
<?php include 'sidebar.php'; ?>

<div class="main-content">
<h1>Blood Requests Analytics</h1>

<div class="analytics-cards">
    <div class="card"><h3>Total Requests</h3><p><?= $totalRequests ?></p></div>
    <div class="card"><h3>Pending</h3><p><?= $pendingRequests ?></p></div>
    <div class="card"><h3>Approved</h3><p><?= $approvedRequests ?></p></div>
    <div class="card"><h3>Cancelled</h3><p><?= $cancelledRequests ?></p></div>
</div>

<h1>All Blood Requests</h1>

<table class="requests-table">
<thead>
<tr>
    <th>ID</th>
    <th>Requester Name</th>
    <th>Blood Group</th>
    <th>Hospital</th>
    <th>Status</th>
    <th>Request Date</th>
</tr>
</thead>

<tbody>
<?php if($requests->num_rows>0): $sn=1; while($row=$requests->fetch_assoc()): ?>
<tr>
    <td><?= $sn++ ?></td>
    <td><?= htmlspecialchars($row['user_name']) ?></td>
    <td><?= htmlspecialchars($row['blood_group']) ?></td>
    <td><?= htmlspecialchars($row['hospital']) ?></td>
    <td>
        <?php
        $bg = $row['blood_group'];
        $stock = $conn->query("SELECT units FROM blood_stock WHERE blood_group='$bg'")->fetch_assoc()['units'];
        ?>
        <form method="POST" style="display:flex;gap:5px;align-items:center;">
            <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
            <input type="hidden" name="blood_group" value="<?= $row['blood_group'] ?>">

            <select name="status">
                <option value="pending" <?= ($row['status']=='pending')?'selected':'' ?>>Pending</option>
                <option value="approved" <?= ($stock <= 0 ? 'disabled' : '') ?> <?= ($row['status']=='approved')?'selected':'' ?>>
                    Approve (Stock: <?= $stock ?>)
                </option>
                <option value="cancelled" <?= ($row['status']=='cancelled')?'selected':'' ?>>Cancelled</option>
            </select>

            <button type="submit" name="update_status">Save</button>
        </form>
    </td>
    <td><?= date('d-m-Y', strtotime($row['request_date'])) ?></td>
</tr>
<?php endwhile; else: ?>
<tr><td colspan="6">No requests found.</td></tr>
<?php endif; ?>
</tbody>
</table>

</div>
</div>
</body>
</html>

<?php $conn->close(); ?>
