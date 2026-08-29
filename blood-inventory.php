<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$totalGroups = $conn->query("SELECT COUNT(*) AS total FROM blood_stock")->fetch_assoc()['total'];
$totalUnits = $conn->query("SELECT IFNULL(SUM(units),0) AS total FROM blood_stock")->fetch_assoc()['total'];
$lowStockCount = $conn->query("SELECT COUNT(*) AS low FROM blood_stock WHERE units <= 2")->fetch_assoc()['low'];

$inventory = $conn->query("
    SELECT blood_group, units
    FROM blood_stock
    ORDER BY FIELD(blood_group,'A+','A-','B+','B-','AB+','AB-','O+','O-')
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Blood Inventory</title>
<link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dashboard.css">
<style>
body {
  /* font-family: 'Montserrat', sans-serif; */
  background: #f5f5f5;
  margin: 0;
  padding: 0;
}

/* Layout */
.main-content {
  padding: 30px;
  margin-left: 270px;
  margin-right: 40px;
}

/* Headings */
h1 {
  color: #c62828;
  margin-bottom: 20px;
  font-size: 26px;
}

/* Analytics Cards */
.analytics-cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  margin-bottom: 25px;
}

.card {
  flex: 1;
  min-width: 200px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  padding: 20px;
  text-align: center;
  border-top: 5px solid #c62828;
}

.card h3 {
  margin: 0;
  color: #c62828;
  font-size: 18px;
}

.card p {
  font-size: 22px;
  font-weight: 600;
  color: #333;
  margin-top: 5px;
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  background-color: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

table th,
table td {
  border: 1px solid #ddd;
  padding: 12px 15px;
  text-align: center;
}

table th {
  background-color: #c62828;
  color: white;
  font-weight: 600;
  position: sticky;
  top: 0;
  z-index: 1;
}

table tr:nth-child(even) {
  background-color: #f9f9f9;
}

table tr:hover {
  background-color: #f1f1f1;
}

/* Low stock */
.low-stock {
  color: #e53935;
  font-weight: bold;
}
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h1>Blood Inventory Analytics</h1>

    <div class="analytics-cards">
        <div class="card">
            <h3>Total Blood Groups</h3>
            <p><?= $totalGroups ?></p>
        </div>
        <div class="card">
            <h3>Total Units Available</h3>
            <p><?= $totalUnits ?></p>
        </div>
        <div class="card">
            <h3>Low Stock (≤ 2)</h3>
            <p><?= $lowStockCount ?></p>
        </div>
        <div class="card">
            <h3>Last Updated</h3>
            <p><?= date('d-m-Y') ?></p>
        </div>
    </div>

    <h1>Blood Stock Details</h1>
    <table>
        <thead>
            <tr>
                <th>Blood Group</th>
                <th>Units Available</th>
            </tr>
        </thead>
        <tbody>
            <?php if($inventory->num_rows > 0): ?>
                <?php while($row = $inventory->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['blood_group'] ?></td>
                        <td class="<?= ($row['units'] <= 2) ? 'low-stock' : '' ?>"><?= $row['units'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="2">No blood stock data available.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>

<?php $conn->close(); ?>
