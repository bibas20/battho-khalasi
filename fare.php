<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// Include database connection and Route model to fetch routes
include "config/db.php";
include "models/Route.php";

$routeModel = new Route($conn);
$routesWithStops = $routeModel->getAllRoutesWithStops();
$allStops = $routeModel->getAllUniqueStops();

$username = $_SESSION['user'];

// Pre-selected stops from GET parameters if navigated from route map
$selectedSource = isset($_GET['source']) ? trim($_GET['source']) : '';
$selectedDest = isset($_GET['destination']) ? trim($_GET['destination']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculate Fare - बाठो खलासी</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<link rel="stylesheet" href="assets/css/2.css?v=2">
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<style>
    .fare-card-wrapper { max-width: 900px; margin: 30px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    #miniMap { height: 260px; width: 100%; border-radius: 10px; margin-top: 15px; border: 1px solid #cbd5e1; }
    .fare-summary-badge { font-size: 1.1rem; background: #e0e7ff; color: #3730a3; padding: 10px; border-radius: 8px; font-weight: 600; text-align: center; }
</style>
</head>
<body>
<header>
<div class="header-container">
<a href="index.php" class="logo">बाठो खलासी</a>
<nav>
<a href="index.php">Home</a>
<a href="fare.php">Fare</a>
<a href="route.php">Routes</a>
</nav>
<div class="user-menu">
<a href="profile.php" class="btn btn-primary">Profile</a>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>
</div>
</header>

<main class="container">
<div class="fare-card-wrapper">
<h2 class="mb-4 text-center text-primary">💰 Calculate Bus Fare & Book Ticket</h2>

<div class="row">
<div class="col-md-6">
<form action="fareController.php" method="POST" id="fareForm">

<!-- Pickup Location / Stop -->
<div class="form-group mb-3">
<label class="form-label fw-bold">Pickup Stop</label>
<select name="source" id="source" class="form-select" required onchange="calculateFare()">
<option value="">-- Select Pickup Stop --</option>
<?php foreach($allStops as $src): ?>
<option value="<?php echo htmlspecialchars($src); ?>" <?php echo ($selectedSource === $src) ? 'selected' : ''; ?>><?php echo htmlspecialchars($src); ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- Destination Stop -->
<div class="form-group mb-3">
<label class="form-label fw-bold">Destination Stop</label>
<select name="destination" id="destination" class="form-select" required onchange="calculateFare()">
<option value="">-- Select Destination Stop --</option>
<?php foreach($allStops as $dest): ?>
<option value="<?php echo htmlspecialchars($dest); ?>" <?php echo ($selectedDest === $dest) ? 'selected' : ''; ?>><?php echo htmlspecialchars($dest); ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- Username (Auto-filled) -->
<div class="form-group mb-3">
<label class="form-label fw-bold">Passenger Username</label>
<input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" readonly>
</div>

<!-- Student Checkbox -->
<div class="form-check mb-3">
<input type="checkbox" id="student" name="student" class="form-check-input" value="1" onchange="calculateFare()">
<label class="form-check-label fw-bold text-success" for="student">Apply Student Status (40% Discount)</label>
</div>

<!-- Fare Display -->
<div class="form-group mb-3">
<label class="form-label fw-bold">Final Payable Fare (रु.)</label>
<input type="number" id="fare" name="fare" class="form-control form-control-lg fw-bold text-primary" placeholder="0" value="0" required readonly>
<div class="mt-2 text-muted small">
  Base Regular Fare: रु.<span id="baseFare">0</span> | 
  Discounted Fare: रु.<span id="discountedFare">0</span>
</div>
</div>

<div id="errorMsg" class="text-danger mb-3 fw-bold"></div>

<!-- Submit Button -->
<button type="submit" name="save_fare" class="btn btn-success btn-lg w-100 fw-bold">✓ Confirm & Proceed to Payment</button>

</form>
</div>

<div class="col-md-6 d-flex flex-column">
<h5 class="fw-bold text-secondary">🗺️ Route Segment Preview</h5>
<div id="miniMap"></div>
<div id="segmentDetails" class="fare-summary-badge mt-3" style="display:none;">
    <span id="segmentTitle">Select stops to preview route</span>
</div>
</div>
</div>

</div>
</main>

<footer>
<p>&copy; 2026 बाठो खलासी</p>
</footer>

<script>
const dbRoutes = <?php echo json_encode($routesWithStops); ?>;

// Initialize Mini Map
const miniMap = L.map('miniMap').setView([27.7000, 85.3300], 12);
L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
}).addTo(miniMap);

let segmentPolyline = null;
let markerSource = null;
let markerDest = null;

function computeStageFare(source, destination) {
    if (!source || !destination || source === destination) return 0;

    // Search inside database routes with stops
    for (const route of dbRoutes) {
        let sourceOrder = null, destOrder = null;
        let sourceFare = 0, destFare = 0;

        route.stops.forEach(s => {
            if (s.stop_name.toLowerCase() === source.toLowerCase()) {
                sourceOrder = parseInt(s.stop_order);
                sourceFare = parseInt(s.fare_from_start);
            }
            if (s.stop_name.toLowerCase() === destination.toLowerCase()) {
                destOrder = parseInt(s.stop_order);
                destFare = parseInt(s.fare_from_start);
            }
        });

        if (sourceOrder !== null && destOrder !== null && sourceOrder < destOrder) {
            return Math.max(Math.abs(destFare - sourceFare), 15);
        }
    }
    return 25; // Default standard fare if custom route segment not defined
}

function getStopCoords(stopName) {
    for (const route of dbRoutes) {
        for (const stop of route.stops) {
            if (stop.stop_name.toLowerCase() === stopName.toLowerCase() && stop.latitude && stop.longitude) {
                return [parseFloat(stop.latitude), parseFloat(stop.longitude)];
            }
        }
    }
    return null;
}

function calculateFare() {
  const source = document.getElementById("source").value;
  const destination = document.getElementById("destination").value;
  const isStudent = document.getElementById("student").checked;
  const errorMsg = document.getElementById("errorMsg");
  
  errorMsg.innerHTML = "";
  
  if (source && destination && source === destination) {
    errorMsg.innerHTML = "❌ Pickup and destination stops cannot be the same!";
    document.getElementById("fare").value = 0;
    document.getElementById("baseFare").innerHTML = 0;
    document.getElementById("discountedFare").innerHTML = 0;
    document.getElementById("segmentDetails").style.display = "none";
    return;
  }
  
  if (source && destination) {
    const baseFare = computeStageFare(source, destination);
    let finalFare = baseFare;
    
    if (isStudent) {
      finalFare = Math.round(baseFare * 0.6); // 40% discount
    }
    
    document.getElementById("baseFare").innerHTML = baseFare;
    document.getElementById("discountedFare").innerHTML = finalFare;
    document.getElementById("fare").value = finalFare;

    // Update Mini Map & Segment preview
    updateMiniMapPreview(source, destination);
  }
}

function updateMiniMapPreview(source, destination) {
    const sourceCoords = getStopCoords(source);
    const destCoords = getStopCoords(destination);
    const segmentDetails = document.getElementById("segmentDetails");
    const segmentTitle = document.getElementById("segmentTitle");

    // Clear old map layers
    if (segmentPolyline) miniMap.removeLayer(segmentPolyline);
    if (markerSource) miniMap.removeLayer(markerSource);
    if (markerDest) miniMap.removeLayer(markerDest);

    if (sourceCoords && destCoords) {
        markerSource = L.marker(sourceCoords).bindPopup(`<b>Pickup:</b> ${source}`).addTo(miniMap);
        markerDest = L.marker(destCoords).bindPopup(`<b>Drop-off:</b> ${destination}`).addTo(miniMap);

        segmentPolyline = L.polyline([sourceCoords, destCoords], { color: '#4f46e5', weight: 5 }).addTo(miniMap);
        miniMap.fitBounds([sourceCoords, destCoords], { padding: [30, 30] });

        segmentTitle.innerText = `🚏 ${source} ➔ ${destination}`;
        segmentDetails.style.display = "block";
    } else {
        segmentDetails.style.display = "none";
    }
}

// Initial calculation on page load
document.addEventListener("DOMContentLoaded", function() {
    calculateFare();
});
</script>

</body>
</html>