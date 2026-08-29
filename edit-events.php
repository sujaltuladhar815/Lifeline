<?php
session_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_log('php_errors.log');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "lifeline_db";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Delete old events
$conn->query("DELETE FROM events WHERE event_date < CURDATE()");

// Distance function
function distance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371; // km
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon/2) * sin($dLon/2);
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $earthRadius * $c;
}

// Delete event
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Event deleted successfully!'); window.location.href='edit-events.php';</script>";
    exit;
}

// Update event
if (isset($_POST['update_event'])) {
    $id = $_POST['event_id'];
    $name = $_POST['event_name'];
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $date = $_POST['event_date'];
    $details = $_POST['details'];

    if (!empty($_FILES['picture']['name'])) {
        $picture = $_FILES['picture']['name'];
        $target = "uploads/" . basename($picture);
        move_uploaded_file($_FILES['picture']['tmp_name'], $target);
        $picturePath = $target;
    } else {
        $res = $conn->query("SELECT picture FROM events WHERE event_id = $id");
        $old = $res->fetch_assoc();
        $picturePath = $old['picture'];
    }

    $stmt = $conn->prepare("UPDATE events SET event_name=?, location=?, latitude=?, longitude=?, event_date=?, details=?, picture=? WHERE event_id=?");
    $stmt->bind_param("ssddsssi", $name, $location, $latitude, $longitude, $date, $details, $picturePath, $id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Event updated successfully!'); window.location.href='edit-events.php';</script>";
    exit;
}

// Add new event
if (isset($_POST['add_event'])) {
    $event_name = $_POST['event_name'];
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $event_date = $_POST['event_date'];
    $details = $_POST['details'];

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $fileName = basename($_FILES["picture"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    move_uploaded_file($_FILES["picture"]["tmp_name"], $targetFilePath);

    $stmt = $conn->prepare("INSERT INTO events (event_name, picture, location, latitude, longitude, event_date, details) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $event_name, $targetFilePath, $location, $latitude, $longitude, $event_date, $details);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('New event added successfully!'); window.location.href='edit-events.php';</script>";
    exit;
}

// Fetch events
$result = $conn->query("SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin - Manage Events</title>
<link href="https://fonts.googleapis.com/css2?family=Gabriela&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="dashboard.css">

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
#map { height: 300px; width: 100%; margin-bottom:10px; }
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); }
.modal-content { background:#fff; margin:5% auto; padding:40px; width:95%; max-width:800px; border-radius:8px; }
.close { float:right; cursor:pointer; font-size:24px; }
#mapContainer { display:none; transition: all 0.3s ease; margin-top:10px; }
#selectLocationBtn { margin-top:5px; padding:8px 12px; background:#e63946; color:#fff; border:none; border-radius:5px; cursor:pointer; }
#selectLocationBtn:hover { background:#d62828; }
</style>
</head>
<body>
<div class="dashboard">
<?php include 'sidebar.php'; ?>
<div class="main-content">
    <div class="event-list">
        <div class="title" style="display:flex; justify-content:space-between; align-items:center; padding:20px 60px 0 0;">
            <h1>Manage Events</h1>
            <button id="openModalBtn" class="add-event-btn">Add New Event</button>
        </div>
        <div class="line">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="event-card">
                <img src="<?php echo htmlspecialchars($row['picture']); ?>" alt="Event Image">
                <h3><?php echo htmlspecialchars($row['event_name']); ?></h3>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($row['event_date']); ?></p>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                <p><strong>Details:</strong> <?php echo htmlspecialchars($row['details']); ?></p>
                <div class="actions">
                    <button type="button" class="update"
                        data-id="<?php echo $row['event_id']; ?>"
                        data-name="<?php echo htmlspecialchars($row['event_name']); ?>"
                        data-location="<?php echo htmlspecialchars($row['location']); ?>"
                        data-latitude="<?php echo $row['latitude']; ?>"
                        data-longitude="<?php echo $row['longitude']; ?>"
                        data-date="<?php echo $row['event_date']; ?>"
                        data-details="<?php echo htmlspecialchars($row['details']); ?>"
                        data-picture="<?php echo htmlspecialchars($row['picture']); ?>">
                        Update
                    </button>
                    <a href="edit-events.php?delete_id=<?php echo $row['event_id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this event?');">Delete</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Add Event Modal -->
<div id="eventModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Add New Event</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="event_name" placeholder="Event Name" required>
            <input type="file" name="picture" accept="image/*" required>
            <input type="text" name="location" id="location" placeholder="Click to select location" readonly required>
            <div id="mapContainer">
                <div id="map"></div>
                <button type="button" id="selectLocationBtn">Select Location</button>
                <p id="geocodeStatus" style="font-size:12px;color:#555;margin:5px 0;"></p>
            </div>
            <input type="hidden" name="latitude" id="latitude" required>
            <input type="hidden" name="longitude" id="longitude" required>
            <input type="date" id="event-date" name="event_date" required>
            <script>
                const today = new Date();
                const tomorrow = new Date(today);
                tomorrow.setDate(today.getDate()+2);
                document.getElementById("event-date").setAttribute("min", tomorrow.toISOString().split("T")[0]);
            </script>
            <textarea name="details" placeholder="Event Details" rows="4" required></textarea>
            <button type="submit" name="add_event">Add Event</button>
        </form>
    </div>
</div>

    </div>
</div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById("eventModal");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = modal.querySelector(".close");

    const locationInput = document.getElementById("location");
    const mapContainer = document.getElementById("mapContainer");
    const selectBtn = document.getElementById("selectLocationBtn");

    let map, marker;

    // Reverse geocode function to get short names
    function reverseGeocode(lat, lng, callback){
        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => {
            let place = `Lat: ${lat}, Lng: ${lng}`; // fallback
            if(data && data.address){
                const addr = data.address;
                let candidates = [
                    addr.hamlet,
                    addr.village,
                    addr.town,
                    addr.suburb,
                    addr.neighbourhood,
                    addr.road
                ].filter(Boolean);

                const keywords = ["Chowk", "Marg", "Tole", "Gaun", "Basti"];
                place = candidates.find(name => keywords.some(k => name.includes(k))) || candidates[0] || place;
            }
            callback(place);
        })
        .catch(err => {
            callback(`Lat: ${lat}, Lng: ${lng}`);
        });
    }

    // Initialize map
    function initMap(lat = 27.7155, lng = 85.3240){
        if(!map){
            map = L.map('map').setView([lat, lng], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            marker = L.marker([lat, lng], { draggable:true }).addTo(map);

            function updateLatLng(latlng){
                document.getElementById('latitude').value = latlng.lat;
                document.getElementById('longitude').value = latlng.lng;
            }

            marker.on('dragend', e => updateLatLng(e.target.getLatLng()));
            map.on('click', e => { marker.setLatLng(e.latlng); updateLatLng(e.latlng); });

            updateLatLng(marker.getLatLng());
        } else {
            map.setView([lat, lng], 13);
            marker.setLatLng([lat, lng]);
        }
    }

    // Open Add Event Modal
    openBtn.onclick = () => {
        modal.style.display = "block";

        // Reset form
        const form = modal.querySelector('form');
        form.reset();
        form.querySelector('button[type="submit"]').name = 'add_event';
        form.querySelector('button[type="submit"]').textContent = 'Add Event';

        // Remove hidden event_id if exists
        const eventIdInput = form.querySelector('input[name="event_id"]');
        if(eventIdInput) eventIdInput.remove();

        mapContainer.style.display = "none";
        setTimeout(() => { if(map) map.invalidateSize(); }, 200);
    };

    // Close modal
    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = e => { if(e.target == modal) modal.style.display = "none"; };

    // Show map when clicking location input
    locationInput.onclick = () => {
        mapContainer.style.display = "block";
        initMap(document.getElementById('latitude').value || 27.7155, document.getElementById('longitude').value || 85.3240);
        setTimeout(() => { map.invalidateSize(); }, 200);
    };

    // Select location button - reverse geocode
    selectBtn.onclick = () => {
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;

        if(lat && lng){
            reverseGeocode(lat, lng, function(shortName){
                locationInput.value = shortName;
                mapContainer.style.display = "none";
            });
        } else {
            alert("Please select a location on the map first.");
        }
    };

    // Update Event buttons
    document.querySelectorAll('.update').forEach(btn => {
        btn.addEventListener('click', () => {
            modal.style.display = "block";

            // Fill form fields
            const form = modal.querySelector('form');
            form.querySelector('input[name="event_name"]').value = btn.dataset.name;
            form.querySelector('input[name="latitude"]').value = btn.dataset.latitude;
            form.querySelector('input[name="longitude"]').value = btn.dataset.longitude;
            form.querySelector('input[name="event_date"]').value = btn.dataset.date;
            form.querySelector('textarea[name="details"]').value = btn.dataset.details;

            // Hidden event_id
            let eventIdInput = form.querySelector('input[name="event_id"]');
            if(!eventIdInput){
                eventIdInput = document.createElement('input');
                eventIdInput.type = 'hidden';
                eventIdInput.name = 'event_id';
                form.appendChild(eventIdInput);
            }
            eventIdInput.value = btn.dataset.id;

            // Change submit button to Update
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.name = 'update_event';
            submitBtn.textContent = 'Update Event';

            // Initialize map for existing location
            mapContainer.style.display = "block";
            initMap(btn.dataset.latitude, btn.dataset.longitude);
            setTimeout(() => { map.invalidateSize(); }, 200);

            // Get short name via reverse geocode
            reverseGeocode(btn.dataset.latitude, btn.dataset.longitude, function(shortName){
                locationInput.value = shortName;
            });
        });
    });
});

</script>

</body>
</html>
