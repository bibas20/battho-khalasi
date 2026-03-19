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

// Fetch all available routes from the database
$routeModel = new Route($conn);
$allRoutes = $routeModel->getAllRoutes();

// Store the logged-in username to use in the form later
$username = $_SESSION['user'];

// We need to extract unique pickup locations and unique destinations to show in the dropdowns.
// We also create a single list (array) of all route prices so the JavaScript can calculate the fare.
$sources = [];
$destinations = [];
$faresData = [];

foreach($allRoutes as $route) {
    // Add the source to our list if it's not already there
    if(!in_array($route['source'], $sources)) {
        $sources[] = $route['source'];
    }
    
    // Add the destination to our list if it's not already there
    if(!in_array($route['destination'], $destinations)) {
        $destinations[] = $route['destination'];
    }
    
    // Create a dictionary key like "Chabahil-Kalanki" with its fare amount
    $faresData[$route['source'] . '-' . $route['destination']] = intval($route['fare']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Calculate Fare</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/2.css?v=2">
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
<div class="card">
<h1>💰 Calculate Fare</h1>

<form action="fareController.php" method="POST" id="fareForm">

<!-- Pickup Location -->
<div class="form-group">
<label>Pickup Location</label>
<select name="source" id="source" required onchange="calculateFare()">
<option value="">-- Select Pickup --</option>
<?php foreach($sources as $src): ?>
<option value="<?php echo htmlspecialchars($src); ?>"><?php echo htmlspecialchars($src); ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- Destination -->
<div class="form-group">
<label>Destination</label>
<select name="destination" id="destination" required onchange="calculateFare()">
<option value="">-- Select Destination --</option>
<?php foreach($destinations as $dest): ?>
<option value="<?php echo htmlspecialchars($dest); ?>"><?php echo htmlspecialchars($dest); ?></option>
<?php endforeach; ?>
</select>
</div>

<!-- Username (Auto-filled) -->
<div class="form-group">
<label>Your Username</label>
<input type="text" name="username" value="<?php echo $username; ?>" readonly>
</div>

<!-- Fare Amount -->
<div class="form-group">
<label>Fare Amount (रु.)</label>
<input type="number" id="fare" name="fare" placeholder="0" value="0" required readonly>
<small>
  Base Fare: रु.<span id="baseFare">0</span> | 
  With Discount: रु.<span id="discountedFare">0</span>
</small>
</div>

<!-- Student Checkbox -->
<div class="form-check">
<input type="checkbox" id="student" name="student" value="1" onchange="calculateFare()">
<label class="form-check-label" for="student">Are you a student? (40% discount)</label>
</div>

<div id="errorMsg"></div>

<!-- QR Code Section -->
<div id="qrSection">
<h3>📱 Scan to Pay</h3>
<img id="qrCode" src="" alt="Payment QR Code">
<p>Scan this QR code to complete payment</p>
</div>

<!-- Submit Button -->
<button type="submit" name="save_fare" class="btn btn-success">✓ Save Fare</button>

</form>
</div>
</main>

<footer>
<p>&copy; 2026 बाठो खलासी</p>
</footer>
</body>
</html>

<script>
// Fare table for different routes loaded dynamically
const fares = <?php echo json_encode($faresData); ?>;

function calculateFare() {
  const source = document.getElementById("source").value;
  const destination = document.getElementById("destination").value;
  const isStudent = document.getElementById("student").checked;
  const errorMsg = document.getElementById("errorMsg");
  const qrSection = document.getElementById("qrSection");
  
  // Clear error
  errorMsg.innerHTML = "";
  qrSection.classList.remove("show");
  
  // Check if same location
  if(source && destination && source === destination) {
    errorMsg.innerHTML = "❌ Pickup and destination cannot be the same!";
    document.getElementById("fare").value = 0;
    document.getElementById("baseFare").innerHTML = 0;
    document.getElementById("discountedFare").innerHTML = 0;
    return;
  }
  
  // Get fare
  if(source && destination) {
    const routeKey = source + "-" + destination;
    const baseFare = fares[routeKey] || 0;
    let finalFare = baseFare;
    
    // Apply 40% discount for students
    if(isStudent) {
      finalFare = Math.round(baseFare * 0.6); // 60% of original = 40% discount
    }
    
    document.getElementById("baseFare").innerHTML = baseFare;
    document.getElementById("discountedFare").innerHTML = finalFare;
    document.getElementById("fare").value = finalFare;
    
    // Generate QR Code
    if(finalFare > 0) {
      generateQRCode(source, destination, finalFare, isStudent);
      qrSection.classList.add("show");
    }
  }
}

function generateQRCode(source, destination, fare, isStudent) {
  const username = "<?php echo $username; ?>";
  const studentStatus = isStudent ? "Student" : "Regular";
  
  // Create payment data
  const paymentData = username + "|" + source + "|" + destination + "|" + fare + "|" + studentStatus;
  
  // Generate QR code using API
  const qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" + encodeURIComponent(paymentData);
  
  document.getElementById("qrCode").src = qrCodeUrl;
}
</script>

</body>
</html>