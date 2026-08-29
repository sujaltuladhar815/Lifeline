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

// Analytics
$totalParticipants = $conn->query("SELECT COUNT(*) AS total FROM participants")->fetch_assoc()['total'];
$totalEvents = $conn->query("SELECT COUNT(*) AS total FROM events")->fetch_assoc()['total'];

$popularEventQuery = "
    SELECT e.event_name, COUNT(p.event_id) AS total 
    FROM participants p 
    JOIN events e ON p.event_id = e.event_id 
    GROUP BY e.event_name 
    ORDER BY total DESC 
    LIMIT 1
";

$popularEventResult = $conn->query($popularEventQuery);
$mostPopularEvent = ($popularEventResult && $popularEventResult->num_rows > 0)
    ? $popularEventResult->fetch_assoc()['event_name']
    : 'N/A';

$upcomingEventResult = $conn->query("
    SELECT event_name, event_date 
    FROM events 
    WHERE event_date >= CURDATE() 
    ORDER BY event_date ASC 
    LIMIT 1
");

$upcomingEvent = ($upcomingEventResult && $upcomingEventResult->num_rows > 0)
    ? $upcomingEventResult->fetch_assoc()
    : ['event_name' => 'N/A', 'event_date' => 'N/A'];

$sql = "
    SELECT 
        p.participant_id, 
        r.fullname AS participant_name,
        r.email, 
        r.contact,
        e.event_name,
        e.event_date,
        e.location,
        p.registered_at 
    FROM participants p 
    JOIN registered r ON p.user_id = r.id 
    JOIN events e ON p.event_id = e.event_id 
    ORDER BY p.registered_at DESC
";

$eventsResult = $conn->query("SELECT event_id, event_name, event_date, location FROM events ORDER BY event_date ASC");
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Participants</title>

    <link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="dashboard.css">

    <style>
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

        .participants-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .participants-table th,
        .participants-table td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        .participants-table th {
            background-color: #c62828;
            color: white;
            position: sticky;
            top: 0;
            z-index: 1;
        }

        .participants-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .main-content h2 {
            font-family: 'Montserrat', sans-serif;
            color: #c62828;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="dashboard">

        <?php include 'sidebar.php'; ?>

        <div class="main-content" style="margin-right: 50px; margin-bottom: 40px">

            <h2>Event Participants</h2>

            <div class="analytics-cards">
                <div class="card">
                    <h3>Total Participants</h3>
                    <p><?php echo $totalParticipants; ?></p>
                </div>

                <div class="card">
                    <h3>Total Events</h3>
                    <p><?php echo $totalEvents; ?></p>
                </div>

                <div class="card">
                    <h3>Most Popular Event</h3>
                    <p><?php echo htmlspecialchars($mostPopularEvent); ?></p>
                </div>

                <div class="card">
                    <h3>Upcoming Event</h3>
                    <p>
                        <?php echo htmlspecialchars($upcomingEvent['event_name']); ?><br>
                        <small><?php echo htmlspecialchars($upcomingEvent['event_date']); ?></small>
                    </p>
                </div>
            </div>

            <div style="margin-bottom: 20px; display: flex; gap: 15px; flex-wrap: wrap;">
                <input type="text" id="searchInput" placeholder="Search by participant or event..." style="padding: 8px; width: 250px; border-radius: 5px; border: 1px solid #ccc;">

                <select id="eventFilter" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="">-- Filter by Event --</option>

                    <?php
                    $eventResult = $conn->query("SELECT DISTINCT event_name FROM events ORDER BY event_name ASC");
                    while ($event = $eventResult->fetch_assoc()) {
                        echo '<option value="' . htmlspecialchars($event['event_name']) . '">' . htmlspecialchars($event['event_name']) . '</option>';
                    }
                    ?>
                </select>
            </div>

            <?php if ($result->num_rows > 0): ?>
                <table class="participants-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Participant Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Event</th>
                            <th>Location</th>
                            <th>Event Date</th>
                            <th>Joined On</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $sn = 1;
                        while ($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $sn++; ?></td>
                                <td><?php echo htmlspecialchars($row['participant_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                <td><?php echo htmlspecialchars($row['event_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($row['registered_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

            <?php else: ?>
                <p>No participants yet.</p>
            <?php endif; ?>

        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const eventFilter = document.getElementById('eventFilter');
        const rows = Array.from(document.querySelectorAll('.participants-table tbody tr'));

        function filterTable() {
            const searchText = searchInput.value.toLowerCase();
            const selectedEvent = eventFilter.value.toLowerCase();

            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const eventName = row.cells[4].textContent.toLowerCase();

                const matchesSearch = name.includes(searchText) || eventName.includes(searchText);
                const matchesEvent = selectedEvent === "" || eventName === selectedEvent;

                row.style.display = (matchesSearch && matchesEvent) ? "" : "none";
            });
        }

        searchInput.addEventListener('input', filterTable);
        eventFilter.addEventListener('change', filterTable);
    </script>

</body>
</html>
