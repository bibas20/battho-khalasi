<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";
include "models/Route.php";

$routeModel = new Route($conn);
$routesWithStops = $routeModel->getAllRoutesWithStops();
$allStops = $routeModel->getAllUniqueStops();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Interactive Bus Routes & Map - बाठो खलासी</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<link rel="stylesheet" href="assets/css/route.css">
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
<style>
    .stop-popup { text-align: center; }
    .stop-popup h5 { margin: 0 0 5px; color: #3182ce; font-size: 1rem; }
    .stop-badge { background: #667eea; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; }
    .fare-box { background: #ebf8ff; border: 1px solid #90cdf4; border-radius: 8px; padding: 12px; margin-top: 15px; text-align: center; }
    .btn-book { display: inline-block; background: #38a169; color: white; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-weight: 600; margin-top: 8px; }
    .btn-book:hover { background: #2f855a; color: white; }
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

<main>
<div id="map"></div>

<div class="form-container">
<h2>🗺️ Find Bus Route & Stops</h2>
<form id="destination-form">
<div class="form-wrapper">
<div>
<label for="origin">Pickup Location / Stop:</label>
<select id="origin" name="origin" required>
    <option value="">-- Select Pickup Stop --</option>
    <?php foreach($allStops as $s): ?>
        <option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
    <?php endforeach; ?>
</select>
</div>
<div>
<label for="destination">Destination Stop:</label>
<select id="destination" name="destination" required>
    <option value="">-- Select Destination Stop --</option>
    <?php foreach($allStops as $s): ?>
        <option value="<?php echo htmlspecialchars($s); ?>"><?php echo htmlspecialchars($s); ?></option>
    <?php endforeach; ?>
</select>
</div>
</div>
<button type="submit">Find Route & Estimate Fare</button>
</form>

<div id="route-info-box" class="fare-box" style="display: none;">
    <h4 id="route-title" style="margin: 0; color: #2b6cb0;">Route Details</h4>
    <p id="route-summary" style="margin: 5px 0; font-size: 0.95rem; color: #4a5568;"></p>
    <div id="fare-estimate" style="font-size: 1.1rem; font-weight: bold; color: #2d3748; margin-top: 5px;"></div>
    <a id="book-ticket-btn" href="fare.php" class="btn-book">🎟️ Book Ticket Now</a>
</div>

<div id="loading-msg" style="text-align: center; color: #667eea; font-weight: 600; margin-top: 15px; display: none;">
⏳ Finding route segment...
</div>
</div>
</main>

<footer>
<p>&copy; 2026 बाठo खलासी</p>
</footer>

<script>
// Database routes and stops loaded into JS
const dbRoutes = <?php echo json_encode($routesWithStops); ?>;

let busMarker;
let routingControl;
let routePolylines = [];
let stopMarkers = [];

// Initialize Map centered on Kathmandu Valley
const map = L.map("map").setView([27.7000, 85.3300], 12);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 19,
    attribution: '© <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map);

// Custom Bus Stop Icon
const stopIcon = L.divIcon({
    className: 'custom-stop-marker',
    html: '<div style="background-color: #667eea; color: white; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">🚏</div>',
    iconSize: [24, 24],
    iconAnchor: [12, 12]
});

// Render all database routes & stops on the map
function renderDatabaseRoutes() {
    const routeColors = ["#3182ce", "#dd6b20", "#38a169", "#805ad5", "#e53e3e"];

    dbRoutes.forEach((route, index) => {
        const color = routeColors[index % routeColors.length];
        const latLngs = [];

        if (route.stops && route.stops.length > 0) {
            route.stops.forEach((stop) => {
                if (stop.latitude && stop.longitude) {
                    const lat = parseFloat(stop.latitude);
                    const lng = parseFloat(stop.longitude);
                    const pos = [lat, lng];
                    latLngs.push(pos);

                    // Add marker for intermediate stop
                    const marker = L.marker(pos, { icon: stopIcon })
                        .bindPopup(`
                            <div class="stop-popup">
                                <span class="stop-badge">Route: ${escapeHtml(route.source)} ➔ ${escapeHtml(route.destination)}</span>
                                <h5>🚏 ${escapeHtml(stop.stop_name)}</h5>
                                <p style="margin: 3px 0; font-size: 0.85rem; color: #666;">Stop Order: #${stop.stop_order}</p>
                                <p style="margin: 3px 0; font-size: 0.85rem; font-weight: bold; color: #2b6cb0;">Fare from start: रु. ${stop.fare_from_start}</p>
                            </div>
                        `)
                        .addTo(map);

                    stopMarkers.push(marker);
                }
            });

            // Draw line connecting stops
            if (latLngs.length > 1) {
                const line = L.polyline(latLngs, {
                    color: color,
                    weight: 4,
                    opacity: 0.7,
                    dashArray: '8, 8'
                }).addTo(map);

                line.bindTooltip(`${route.source} ➔ ${route.destination} (रु. ${route.fare})`, { sticky: true });
                routePolylines.push(line);
            }
        }
    });
}

renderDatabaseRoutes();

// Helper to escape HTML string
function escapeHtml(text) {
    const div = document.createElement('div');
    div.innerText = text;
    return div.innerHTML;
}

// Find stop coordinates from DB data or fallback to Nominatim geocoding
async function getStopCoordinates(stopName) {
    // Search in loaded dbRoutes first
    for (const route of dbRoutes) {
        for (const stop of route.stops) {
            if (stop.stop_name.toLowerCase() === stopName.toLowerCase() && stop.latitude && stop.longitude) {
                return {
                    lat: parseFloat(stop.latitude),
                    lng: parseFloat(stop.longitude),
                    name: stop.stop_name,
                    fromDb: true
                };
            }
        }
    }

    // Geocode if not in DB stops table
    try {
        const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(stopName + ', Nepal')}&limit=1`);
        const data = await response.json();
        if (data.length > 0) {
            return {
                lat: parseFloat(data[0].lat),
                lng: parseFloat(data[0].lon),
                name: stopName,
                fromDb: false
            };
        } else {
            throw new Error(`Stop position not found for: ${stopName}`);
        }
    } catch (err) {
        console.error("Geocoding error:", err);
        throw err;
    }
}

// Estimate fare between stops
function computeEstimatedFare(originName, destName) {
    let bestFare = 25; // Default

    for (const route of dbRoutes) {
        let sourceOrder = null;
        let destOrder = null;
        let sourceStartFare = 0;
        let destStartFare = 0;

        route.stops.forEach(s => {
            if (s.stop_name.toLowerCase() === originName.toLowerCase()) {
                sourceOrder = s.stop_order;
                sourceStartFare = parseInt(s.fare_from_start);
            }
            if (s.stop_name.toLowerCase() === destName.toLowerCase()) {
                destOrder = s.stop_order;
                destStartFare = parseInt(s.fare_from_start);
            }
        });

        if (sourceOrder !== null && destOrder !== null && sourceOrder < destOrder) {
            bestFare = Math.max(Math.abs(destStartFare - sourceStartFare), 15);
            return bestFare;
        }
    }
    return bestFare;
}

// Handle Form Submission for Route Search
document.getElementById("destination-form").addEventListener("submit", async function(event){
    event.preventDefault();

    const originName = document.getElementById("origin").value.trim();
    const destinationName = document.getElementById("destination").value.trim();
    const loadingMsg = document.getElementById("loading-msg");
    const infoBox = document.getElementById("route-info-box");

    if (!originName || !destinationName) {
        alert("⚠️ Please select both pickup stop and destination stop.");
        return;
    }

    if (originName === destinationName) {
        alert("⚠️ Pickup and destination stops cannot be the same!");
        return;
    }

    loadingMsg.style.display = "block";
    infoBox.style.display = "none";

    try {
        const [originCoords, destCoords] = await Promise.all([
            getStopCoordinates(originName),
            getStopCoordinates(destinationName)
        ]);

        loadingMsg.style.display = "none";

        // Calculate segment fare
        const estimatedFare = computeEstimatedFare(originName, destinationName);

        // Update UI details
        document.getElementById("route-title").innerText = `📍 ${originName} ➔ ${destinationName}`;
        document.getElementById("route-summary").innerText = `Pickup: ${originName} | Drop-off: ${destinationName}`;
        document.getElementById("fare-estimate").innerHTML = `Estimated Regular Fare: <span style="color: #2b6cb0;">रु. ${estimatedFare}</span> (Student: रु. ${Math.round(estimatedFare * 0.6)})`;
        document.getElementById("book-ticket-btn").href = `fare.php?source=${encodeURIComponent(originName)}&destination=${encodeURIComponent(destinationName)}`;
        infoBox.style.display = "block";

        // Plot route on Leaflet Map
        if (routingControl) {
            map.removeControl(routingControl);
        }

        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(originCoords.lat, originCoords.lng),
                L.latLng(destCoords.lat, destCoords.lng)
            ],
            routeWhileDragging: false,
            addWaypoints: false,
            lineOptions: {
                styles: [{color: '#667eea', opacity: 0.9, weight: 5}]
            }
        }).addTo(map);

        setTimeout(() => {
            map.fitBounds([
                [originCoords.lat, originCoords.lng],
                [destCoords.lat, destCoords.lng]
            ], {padding: [60, 60]});
        }, 500);

    } catch (error) {
        loadingMsg.style.display = "none";
        alert("⚠️ " + error.message);
    }
});
</script>

</body>
</html>