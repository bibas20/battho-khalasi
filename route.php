<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bus Tracking Map</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
<link rel="stylesheet" href="assets/css/route.css">
<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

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
<h2>🗺️ Set Your Destination</h2>
<form id="destination-form">
<div class="form-wrapper">
<div>
<label for="origin">Pickup Location:</label>
<input type="text" id="origin" name="origin" placeholder="e.g., Chabahil, Kathmandu">
</div>
<div>
<label for="destination">Destination:</label>
<input type="text" id="destination" name="destination" placeholder="e.g., Kalanki, Kathmandu">
</div>
</div>
<button type="submit">Find Route</button>
</form>
<div id="loading-msg" style="text-align: center; color: #667eea; font-weight: 600; margin-top: 15px; display: none;">
⏳ Finding route...
</div>
</div>
</main>

<footer>
<p>&copy; 2026 बाठो खलासी</p>
</footer>

<script>
let busMarker
let routingControl

const map=L.map("map").setView([27.7050,85.2728],12)

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png",{
maxZoom:19,
attribution:'© <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
}).addTo(map)

// Define Kathmandu Ring Road route
const busRoute=[
[27.7050, 85.2728],
[27.7294, 85.2851],
[27.7296, 85.3266],
[27.7249, 85.3431],
[27.6889, 85.3308],
[27.6630, 85.3015],
[27.6133, 85.2739],
[27.6325, 85.2851],
[27.7050, 85.2728]
]

let polyline=L.polyline(busRoute,{color:"blue", weight: 3, opacity: 0.8}).addTo(map)

// Update bus location
function updateBusLocation(lat,lng){
if(busMarker){
busMarker.setLatLng([lat,lng])
}
else{
busMarker=L.marker([lat,lng],{
title:"Current Location"
}).addTo(map)
}
}

// Get current location
function getCurrentLocation(){
if(navigator.geolocation){
navigator.geolocation.getCurrentPosition(
(position)=>{
const {latitude,longitude}=position.coords
updateBusLocation(latitude,longitude)
map.setView([latitude,longitude],13)
},
(error)=>{
console.error("Geolocation not available:", error)
}
)
}
}

getCurrentLocation()

// Geocode place names to coordinates using Nominatim API
async function geocodePlace(placeName) {
  try {
    const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(placeName)}&bounded=1&viewbox=85.2,27.6,85.4,27.8&limit=1`);
    const data = await response.json();
    
    if (data.length > 0) {
      return {
        lat: parseFloat(data[0].lat),
        lng: parseFloat(data[0].lon),
        name: data[0].display_name
      };
    } else {
      throw new Error(`Place not found: ${placeName}`);
    }
  } catch (error) {
    console.error('Geocoding error:', error);
    throw error;
  }
}

// Handle form submission
document.getElementById("destination-form").addEventListener("submit", async function(event){
  event.preventDefault();
  
  const originName = document.getElementById("origin").value.trim();
  const destinationName = document.getElementById("destination").value.trim();
  const loadingMsg = document.getElementById("loading-msg");
  
  if (!originName || !destinationName) {
    alert("⚠️ Please enter both pickup location and destination.");
    return;
  }
  
  loadingMsg.style.display = "block";
  
  try {
    // Geocode both locations
    const [originCoords, destCoords] = await Promise.all([
      geocodePlace(originName),
      geocodePlace(destinationName)
    ]);
    
    loadingMsg.style.display = "none";
    
    // Create markers for both locations
    if (routingControl) {
      map.removeControl(routingControl);
    }
    
    // Add origin marker if not already there
    if (!busMarker) {
      busMarker = L.marker([originCoords.lat, originCoords.lng], {
        title: originCoords.name
      }).addTo(map);
    } else {
      busMarker.setLatLng([originCoords.lat, originCoords.lng]);
    }
    
    // Create routing control
    routingControl = L.Routing.control({
      waypoints: [
        L.latLng(originCoords.lat, originCoords.lng),
        L.latLng(destCoords.lat, destCoords.lng)
      ],
      routeWhileDragging: true,
      lineOptions: {
        styles: [{color: '#667eea', opacity: 0.8, weight: 4}]
      }
    }).addTo(map);
    
    // Fit map to route
    setTimeout(() => {
      map.fitBounds(routingControl.getWaypoints().map(w => w.latLng), {padding: [50, 50]});
    }, 500);
    
  } catch (error) {
    loadingMsg.style.display = "none";
    alert("⚠️ " + error.message + "\n\nTry search with city name like 'Chabahil, Kathmandu'");
  }
});
</script>

</body>
</html>