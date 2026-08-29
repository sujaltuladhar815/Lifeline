<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['delete_user'])) {
    $id = $_POST['user_id'];

    $delete = $conn->prepare("DELETE FROM registered WHERE id = ?");
    $delete->bind_param("i", $id);

    if ($delete->execute()) {
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "<script>alert('Failed to delete user');</script>";
    }
}
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM registered")->fetch_assoc()['total'];
$admins = $conn->query("SELECT COUNT(*) AS total FROM registered WHERE role='admin'")->fetch_assoc()['total'];
$usersCount = $conn->query("SELECT COUNT(*) AS total FROM registered WHERE role='user'")->fetch_assoc()['total'];
$users = $conn->query("
    SELECT id, fullname, contact, email, blood_group, role
    FROM registered
    ORDER BY id ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Users</title>
<link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dashboard.css">
<link rel="stylesheet" href="request.css">

<style>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
}
.modal-box {
    background: white;
    padding: 25px;
    width: 320px;
    border-radius: 8px;
    text-align: center;
    font-family: Montserrat, sans-serif;
    animation: popup 0.2s ease-out;
}

@keyframes popup {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.confirm-btn {
    background: red;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 5px;
    cursor: pointer;
}

.cancel-btn {
    background: #ddd;
    color: black;
    border: none;
    padding: 8px 14px;
    border-radius: 5px;
    cursor: pointer;
    margin-left: 10px;
}

.delete-btn {
    background: transparent;
    border: none;
    cursor: pointer;
    font-size: 20px;
    color: red;
    transition: 0.2s;
}

.delete-btn:hover {
    transform: scale(1.2);
    color: red;
}
</style>

</head>
<body>
<div class="dashboard">
    <?php include 'sidebar.php'; ?>
    <div class="main-content" style="margin-right: 50px; margin-bottom: 40px">

        <h1>Manage Users</h1>

        <div class="analytics-cards">
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $totalUsers; ?></p>
            </div>
            <div class="card">
                <h3>Admins</h3>
                <p><?php echo $admins; ?></p>
            </div>
            <div class="card">
                <h3>Users</h3>
                <p><?php echo $usersCount; ?></p>
            </div>
        </div>

        <h1>All Registered Users</h1>

        <table class="requests-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Blood Group</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($users->num_rows > 0): ?>
                    <?php while ($row = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                            <td><?php echo htmlspecialchars($row['contact']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['blood_group']); ?></td>

                            <td>
                                <button class="delete-btn" onclick="openDeleteModal(<?php echo $row['id']; ?>)">
                                    🗑️
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6">No users found.</td></tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>
<div id="deleteModal" class="modal-overlay">
    <div class="modal-box">
        <h2>Delete User?</h2>
        <p>This action cannot be undone.</p>

        <form id="deleteForm" method="POST">
            <input type="hidden" name="user_id" id="deleteUserId">
            <button type="submit" name="delete_user" class="confirm-btn">Delete</button>
            <button type="button" onclick="closeDeleteModal()" class="cancel-btn">Cancel</button>
        </form>
    </div>
</div>

<script>
function openDeleteModal(id) {
    document.getElementById("deleteUserId").value = id;
    document.getElementById("deleteModal").style.display = "flex";
}

function closeDeleteModal() {
    document.getElementById("deleteModal").style.display = "none";
}
</script>

</body>
</html>
