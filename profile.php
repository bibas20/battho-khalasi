<?php
session_start();
require_once "config/db.php";
require_once "models/User.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$userModel = new User($conn);
$currentUser = $_SESSION['user'];
$userData = $userModel->getUserByUsername($currentUser);

if (!$userData) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$successMsg = "";
$errorMsg = "";

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $newUsername  = trim($_POST['new_username']);
    $email        = trim($_POST['email']);
    $password     = trim($_POST['password']);
    $fullName     = trim($_POST['full_name']);
    $phone        = trim($_POST['phone']);
    $address      = trim($_POST['address']);
    $isStudent    = isset($_POST['is_student']) ? 1 : 0;

    if (empty($newUsername) || empty($email)) {
        $errorMsg = "Username and Email are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address.";
    } else {
        $ok = $userModel->updateProfile($currentUser, $newUsername, $email, $password, $fullName, $phone, $address, $isStudent);
        if ($ok) {
            $_SESSION['user'] = $newUsername;
            $currentUser = $newUsername;
            $userData = $userModel->getUserByUsername($currentUser);
            $successMsg = "✅ Profile updated successfully!";
        } else {
            $errorMsg = "❌ Could not update profile. Username may already be taken.";
        }
    }
}

// Load stats
$stats      = $userModel->getUserTicketCount($currentUser);
$tickets    = $userModel->getRecentTickets($currentUser, 5);
$totalTickets = intval($stats['total'] ?? 0);
$totalSpent   = intval($stats['total_spent'] ?? 0);

// Avatar initials
$displayName = !empty($userData['full_name']) ? $userData['full_name'] : $userData['username'];
$initials    = strtoupper(substr($displayName, 0, 1));
if (str_contains($displayName, ' ')) {
    $parts    = explode(' ', $displayName);
    $initials = strtoupper($parts[0][0] . end($parts)[0]);
}

$memberSince = date("M Y", strtotime($userData['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile – बाठो खलासी</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #1a1c2e 0%, #2d1b69 50%, #11998e 100%);
    min-height: 100vh;
    color: #1a202c;
  }

  /* ── HEADER ── */
  header {
    position: sticky; top: 0; z-index: 100;
    background: rgba(15, 23, 42, 0.88);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }
  .header-container {
    max-width: 1200px; margin: auto;
    display: flex; justify-content: space-between; align-items: center;
    padding: 14px 24px;
  }
  .logo { font-size: 22px; font-weight: 800; color: #fff; text-decoration: none; letter-spacing: 1px; }
  header nav { display: flex; gap: 8px; }
  header nav a {
    color: #cbd5e1; text-decoration: none;
    padding: 7px 16px; border-radius: 20px; font-size: 14px; font-weight: 500;
    transition: all 0.25s;
  }
  header nav a:hover { background: rgba(102,126,234,0.25); color: #fff; }
  .user-menu { display: flex; gap: 10px; }
  .btn { padding: 8px 18px; border-radius: 20px; text-decoration: none; font-size: 14px; font-weight: 600; transition: 0.3s; }
  .btn-primary { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
  .btn-danger  { background: #ff4d4d; color: #fff; }
  .btn:hover   { transform: translateY(-2px); opacity: 0.9; }

  /* ── MAIN LAYOUT ── */
  main { max-width: 1100px; margin: 40px auto; padding: 0 20px 60px; }

  .profile-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 24px;
  }

  /* ── CARD BASE ── */
  .card {
    background: rgba(255,255,255,0.97);
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    overflow: hidden;
  }

  /* ── LEFT PANEL ── */
  .left-panel {}

  .avatar-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 30px 30px;
    text-align: center;
    position: relative;
  }

  .avatar-circle {
    width: 100px; height: 100px;
    background: rgba(255,255,255,0.2);
    border: 4px solid rgba(255,255,255,0.5);
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 36px; font-weight: 800; color: #fff;
    letter-spacing: 1px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
    transition: transform 0.3s;
  }
  .avatar-circle:hover { transform: scale(1.05); }

  .avatar-section h2 {
    color: #fff; font-size: 20px; margin-top: 14px; font-weight: 700;
  }
  .avatar-section .role-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    color: #fff; font-size: 12px; font-weight: 600;
    padding: 4px 14px; border-radius: 20px; margin-top: 8px; letter-spacing: 0.5px;
  }
  .avatar-section .member-since {
    color: rgba(255,255,255,0.7); font-size: 12px; margin-top: 6px;
  }

  /* STATS ROW */
  .stats-row {
    display: grid; grid-template-columns: 1fr 1fr;
    border-top: 1px solid #f0f0f0;
  }
  .stat-box {
    padding: 20px; text-align: center;
    border-right: 1px solid #f0f0f0;
  }
  .stat-box:last-child { border-right: none; }
  .stat-box .stat-num {
    font-size: 26px; font-weight: 800;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
  }
  .stat-box .stat-label { font-size: 11px; color: #888; font-weight: 500; margin-top: 3px; }

  /* QUICK INFO */
  .quick-info { padding: 20px 24px; }
  .quick-info-item {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 0; border-bottom: 1px solid #f5f5f5; font-size: 14px;
  }
  .quick-info-item:last-child { border-bottom: none; }
  .quick-info-item i { width: 32px; height: 32px; background: #f0f0ff; border-radius: 8px;
    display: flex; align-items: center; justify-content: center; color: #667eea; font-size: 14px; flex-shrink: 0; }
  .quick-info-item .info-label { font-size: 11px; color: #999; }
  .quick-info-item .info-value { font-weight: 600; color: #2d3748; font-size: 14px; }

  /* ── RIGHT PANEL ── */
  .right-panel { display: flex; flex-direction: column; gap: 24px; }

  /* TABS */
  .tabs { display: flex; gap: 0; border-bottom: 2px solid #f0f0f0; padding: 0 28px; }
  .tab-btn {
    padding: 16px 20px; font-size: 14px; font-weight: 600;
    color: #999; cursor: pointer; border: none; background: none;
    border-bottom: 3px solid transparent; margin-bottom: -2px;
    transition: all 0.25s; white-space: nowrap;
  }
  .tab-btn.active { color: #667eea; border-bottom-color: #667eea; }
  .tab-btn i { margin-right: 7px; }

  /* TAB PANELS */
  .tab-content { padding: 28px; }
  .tab-panel { display: none; }
  .tab-panel.active { display: block; }

  /* EDIT FORM */
  .form-section-title {
    font-size: 13px; font-weight: 700; color: #999; text-transform: uppercase;
    letter-spacing: 1px; margin: 24px 0 14px;
  }
  .form-section-title:first-child { margin-top: 0; }

  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .form-group { margin-bottom: 16px; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; color: #4a5568; margin-bottom: 7px; }
  .form-group label i { color: #667eea; margin-right: 5px; }
  .form-group input,
  .form-group textarea,
  .form-group select {
    width: 100%; padding: 11px 14px;
    border: 1.5px solid #e2e8f0; border-radius: 10px;
    font-size: 14px; font-family: 'Inter', sans-serif;
    color: #2d3748; background: #f8fafc;
    transition: all 0.25s;
  }
  .form-group input:focus,
  .form-group textarea:focus {
    outline: none; border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102,126,234,0.15);
    background: #fff;
  }
  .form-group input[readonly] { background: #eef2ff; color: #5a67d8; cursor: not-allowed; }

  .student-check {
    display: flex; align-items: center; gap: 12px;
    background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 10px;
    padding: 14px 16px; cursor: pointer;
  }
  .student-check input[type=checkbox] { width: 18px; height: 18px; accent-color: #16a34a; cursor: pointer; }
  .student-check label { font-size: 14px; font-weight: 600; color: #166534; cursor: pointer; }
  .student-check small { color: #4ade80; font-size: 12px; }

  .save-btn {
    width: 100%; padding: 14px; margin-top: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff; font-size: 15px; font-weight: 700;
    border: none; border-radius: 12px; cursor: pointer;
    transition: all 0.3s; letter-spacing: 0.3px;
  }
  .save-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(102,126,234,0.4); }

  /* ALERTS */
  .alert {
    padding: 14px 16px; border-radius: 10px;
    font-size: 14px; font-weight: 600; margin-bottom: 18px;
  }
  .alert-success { background: #f0fdf4; color: #16a34a; border: 1.5px solid #86efac; }
  .alert-danger  { background: #fef2f2; color: #dc2626; border: 1.5px solid #fca5a5; }

  /* PASSWORD STRENGTH */
  #pw-strength { height: 4px; border-radius: 4px; margin-top: 6px; transition: all 0.3s; background: #e2e8f0; }
  #pw-strength-label { font-size: 11px; color: #999; margin-top: 4px; }

  /* TICKET HISTORY TABLE */
  .ticket-table { width: 100%; border-collapse: collapse; font-size: 13px; }
  .ticket-table thead th {
    padding: 12px 14px; text-align: left;
    background: #f8fafc; color: #666; font-weight: 600; font-size: 12px;
    text-transform: uppercase; letter-spacing: 0.5px;
    border-bottom: 2px solid #f0f0f0;
  }
  .ticket-table tbody td { padding: 13px 14px; border-bottom: 1px solid #f5f5f5; color: #2d3748; }
  .ticket-table tbody tr:hover { background: #fafbff; }
  .badge {
    display: inline-block; padding: 3px 10px; border-radius: 20px;
    font-size: 11px; font-weight: 700; letter-spacing: 0.3px;
  }
  .badge-green  { background: #f0fdf4; color: #16a34a; }
  .badge-yellow { background: #fffbeb; color: #d97706; }
  .badge-blue   { background: #eff6ff; color: #2563eb; }
  .badge-gray   { background: #f1f5f9; color: #64748b; }
  .empty-state {
    text-align: center; padding: 50px 20px; color: #aaa;
  }
  .empty-state i { font-size: 48px; margin-bottom: 14px; color: #e2e8f0; }

  /* SECURITY */
  .security-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 0; border-bottom: 1px solid #f5f5f5;
  }
  .security-item:last-child { border-bottom: none; }
  .security-label { font-weight: 600; color: #2d3748; }
  .security-desc  { font-size: 12px; color: #999; margin-top: 3px; }
  .security-tag   { font-size: 12px; font-weight: 600; padding: 4px 12px; border-radius: 20px; }
  .tag-safe { background: #f0fdf4; color: #16a34a; }
  .tag-warn { background: #fffbeb; color: #d97706; }

  footer { text-align: center; padding: 30px 20px; color: rgba(255,255,255,0.6); font-size: 14px; }

  @media (max-width: 900px) {
    .profile-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
  }
</style>
</head>
<body>

<header>
  <div class="header-container">
    <a href="index.php" class="logo">बाठो खलासी</a>
    <nav>
      <a href="index.php"><i class="fa-solid fa-home"></i> Home</a>
      <a href="fare.php"><i class="fa-solid fa-coins"></i> Fare</a>
      <a href="route.php"><i class="fa-solid fa-map"></i> Routes</a>
    </nav>
    <div class="user-menu">
      <a href="profile.php" class="btn btn-primary"><i class="fa-solid fa-user"></i> Profile</a>
      <a href="logout.php" class="btn btn-danger"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>
</header>

<main>
  <div class="profile-grid">

    <!-- LEFT PANEL -->
    <div class="left-panel card">
      <!-- Avatar Section -->
      <div class="avatar-section">
        <div class="avatar-circle"><?php echo htmlspecialchars($initials); ?></div>
        <h2><?php echo htmlspecialchars($displayName); ?></h2>
        <div class="role-badge">
          <?php echo strtoupper($userData['role']); ?>
          <?php if($userData['is_student']): ?> &nbsp;· Student<?php endif; ?>
        </div>
        <div class="member-since">Member since <?php echo $memberSince; ?></div>
      </div>

      <!-- Stats -->
      <div class="stats-row">
        <div class="stat-box">
          <div class="stat-num"><?php echo $totalTickets; ?></div>
          <div class="stat-label">Trips Taken</div>
        </div>
        <div class="stat-box">
          <div class="stat-num">रु.<?php echo number_format($totalSpent); ?></div>
          <div class="stat-label">Total Spent</div>
        </div>
      </div>

      <!-- Quick Info -->
      <div class="quick-info">
        <div class="quick-info-item">
          <i class="fa-solid fa-at"></i>
          <div>
            <div class="info-label">Username</div>
            <div class="info-value">@<?php echo htmlspecialchars($userData['username']); ?></div>
          </div>
        </div>
        <div class="quick-info-item">
          <i class="fa-solid fa-envelope"></i>
          <div>
            <div class="info-label">Email</div>
            <div class="info-value"><?php echo htmlspecialchars($userData['email']); ?></div>
          </div>
        </div>
        <?php if(!empty($userData['phone'])): ?>
        <div class="quick-info-item">
          <i class="fa-solid fa-phone"></i>
          <div>
            <div class="info-label">Phone</div>
            <div class="info-value"><?php echo htmlspecialchars($userData['phone']); ?></div>
          </div>
        </div>
        <?php endif; ?>
        <?php if(!empty($userData['address'])): ?>
        <div class="quick-info-item">
          <i class="fa-solid fa-location-dot"></i>
          <div>
            <div class="info-label">Address</div>
            <div class="info-value"><?php echo htmlspecialchars($userData['address']); ?></div>
          </div>
        </div>
        <?php endif; ?>
        <div class="quick-info-item">
          <i class="fa-solid fa-graduation-cap"></i>
          <div>
            <div class="info-label">Student Status</div>
            <div class="info-value" style="color: <?php echo $userData['is_student'] ? '#16a34a' : '#6b7280'; ?>">
              <?php echo $userData['is_student'] ? '✅ Verified Student' : 'Regular Passenger'; ?>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
      <div class="card">
        <!-- Tabs -->
        <div class="tabs">
          <button class="tab-btn active" onclick="switchTab('edit')"><i class="fa-solid fa-pen-to-square"></i>Edit Profile</button>
          <button class="tab-btn" onclick="switchTab('tickets')"><i class="fa-solid fa-ticket"></i>Trip History</button>
          <button class="tab-btn" onclick="switchTab('security')"><i class="fa-solid fa-shield-halved"></i>Security</button>
        </div>

        <div class="tab-content">

          <!-- EDIT PROFILE TAB -->
          <div id="tab-edit" class="tab-panel active">
            <?php if($successMsg): ?>
              <div class="alert alert-success"><?php echo $successMsg; ?></div>
            <?php endif; ?>
            <?php if($errorMsg): ?>
              <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
              <div class="form-section-title"><i class="fa-solid fa-user" style="color:#667eea; margin-right:6px;"></i> Personal Information</div>
              <div class="form-row">
                <div class="form-group">
                  <label><i class="fa-solid fa-id-card"></i>Full Name</label>
                  <input type="text" name="full_name" placeholder="e.g. Ram Bahadur Thapa" value="<?php echo htmlspecialchars($userData['full_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                  <label><i class="fa-solid fa-at"></i>Username <span style="color:#dc2626;">*</span></label>
                  <input type="text" name="new_username" required value="<?php echo htmlspecialchars($userData['username']); ?>">
                </div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label><i class="fa-solid fa-envelope"></i>Email Address <span style="color:#dc2626;">*</span></label>
                  <input type="email" name="email" required value="<?php echo htmlspecialchars($userData['email']); ?>">
                </div>
                <div class="form-group">
                  <label><i class="fa-solid fa-phone"></i>Phone Number</label>
                  <input type="tel" name="phone" placeholder="e.g. 9841234567" value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>">
                </div>
              </div>
              <div class="form-group">
                <label><i class="fa-solid fa-location-dot"></i>Home Address / Area</label>
                <input type="text" name="address" placeholder="e.g. Chabahil, Kathmandu" value="<?php echo htmlspecialchars($userData['address'] ?? ''); ?>">
              </div>

              <!-- Student Status -->
              <div class="form-group">
                <div class="student-check">
                  <input type="checkbox" name="is_student" id="is_student_chk" <?php echo $userData['is_student'] ? 'checked' : ''; ?>>
                  <label for="is_student_chk">
                    <i class="fa-solid fa-graduation-cap" style="color:#16a34a; margin-right:6px;"></i>
                    I am a Student (40% Discount on fares)
                    <small style="display:block; font-weight:400; color:#6b7280; margin-top:2px;">Student discount applied at fare calculation automatically.</small>
                  </label>
                </div>
              </div>

              <div class="form-section-title"><i class="fa-solid fa-lock" style="color:#667eea; margin-right:6px;"></i> Change Password</div>
              <div class="form-row">
                <div class="form-group">
                  <label><i class="fa-solid fa-lock"></i>New Password</label>
                  <input type="password" name="password" id="pw-input" placeholder="Leave blank to keep current">
                  <div id="pw-strength"></div>
                  <div id="pw-strength-label"></div>
                </div>
                <div class="form-group">
                  <label><i class="fa-solid fa-key"></i>Member Since</label>
                  <input type="text" readonly value="<?php echo $memberSince; ?>" style="background:#eef2ff; color:#5a67d8; cursor:not-allowed;">
                </div>
              </div>

              <input type="hidden" name="update_profile" value="1">
              <button type="submit" class="save-btn">
                <i class="fa-solid fa-cloud-arrow-up" style="margin-right:8px;"></i>Save Changes
              </button>
            </form>
          </div>

          <!-- TRIP HISTORY TAB -->
          <div id="tab-tickets" class="tab-panel">
            <div class="form-section-title"><i class="fa-solid fa-clock-rotate-left" style="color:#667eea; margin-right:6px;"></i> Recent Trips</div>
            <?php if(empty($tickets)): ?>
              <div class="empty-state">
                <i class="fa-solid fa-bus-simple"></i>
                <p style="font-size:16px; font-weight:600; color:#6b7280;">No trips yet</p>
                <p style="font-size:13px; margin-top:8px;">Book your first ticket on the <a href="fare.php" style="color:#667eea;">Fare page</a>.</p>
              </div>
            <?php else: ?>
              <div style="overflow-x:auto;">
                <table class="ticket-table">
                  <thead>
                    <tr>
                      <th>Route</th>
                      <th>Fare</th>
                      <th>Type</th>
                      <th>Status</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach($tickets as $t): ?>
                    <tr>
                      <td>
                        <strong><?php echo htmlspecialchars($t['source']); ?></strong>
                        <span style="color:#999; margin:0 4px;">➔</span>
                        <strong><?php echo htmlspecialchars($t['destination']); ?></strong>
                      </td>
                      <td style="font-weight:700; color:#667eea;">रु.<?php echo $t['fare']; ?></td>
                      <td>
                        <?php if($t['is_student']): ?>
                          <span class="badge badge-green">Student</span>
                        <?php else: ?>
                          <span class="badge badge-gray">Regular</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if(($t['payment_status'] ?? '') === 'completed'): ?>
                          <span class="badge badge-green">Paid</span>
                        <?php else: ?>
                          <span class="badge badge-yellow">Pending</span>
                        <?php endif; ?>
                      </td>
                      <td style="color:#999; font-size:12px;"><?php echo date("d M y, h:i a", strtotime($t['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
              <p style="text-align:center; margin-top:18px; font-size:13px; color:#aaa;">
                Showing last 5 trips · Total: <strong style="color:#667eea;"><?php echo $totalTickets; ?> trips</strong>
              </p>
            <?php endif; ?>
          </div>

          <!-- SECURITY TAB -->
          <div id="tab-security" class="tab-panel">
            <div class="form-section-title"><i class="fa-solid fa-shield-halved" style="color:#667eea; margin-right:6px;"></i> Account Security</div>
            <div class="security-item">
              <div>
                <div class="security-label"><i class="fa-solid fa-key" style="color:#667eea; margin-right:8px;"></i>Password</div>
                <div class="security-desc">Last changed: unknown — change in Edit Profile tab</div>
              </div>
              <span class="security-tag tag-warn">Update Recommended</span>
            </div>
            <div class="security-item">
              <div>
                <div class="security-label"><i class="fa-solid fa-envelope-circle-check" style="color:#667eea; margin-right:8px;"></i>Email Verified</div>
                <div class="security-desc"><?php echo htmlspecialchars($userData['email']); ?></div>
              </div>
              <span class="security-tag tag-safe">Registered</span>
            </div>
            <div class="security-item">
              <div>
                <div class="security-label"><i class="fa-solid fa-graduation-cap" style="color:#667eea; margin-right:8px;"></i>Student Discount</div>
                <div class="security-desc">40% off on every fare when enabled</div>
              </div>
              <span class="security-tag <?php echo $userData['is_student'] ? 'tag-safe' : 'tag-warn'; ?>">
                <?php echo $userData['is_student'] ? 'Active' : 'Inactive'; ?>
              </span>
            </div>
            <div class="security-item">
              <div>
                <div class="security-label"><i class="fa-solid fa-user-shield" style="color:#667eea; margin-right:8px;"></i>Account Role</div>
                <div class="security-desc">Access level assigned by system</div>
              </div>
              <span class="security-tag tag-safe"><?php echo ucfirst($userData['role']); ?></span>
            </div>

            <div style="margin-top:28px; background:#fef2f2; border:1.5px solid #fca5a5; border-radius:12px; padding:18px;">
              <p style="font-size:14px; font-weight:700; color:#dc2626; margin-bottom:8px;">
                <i class="fa-solid fa-triangle-exclamation" style="margin-right:6px;"></i>Danger Zone
              </p>
              <p style="font-size:13px; color:#6b7280;">To deactivate your account, contact the system administrator.</p>
            </div>
          </div>

        </div><!-- end tab-content -->
      </div><!-- end card -->
    </div><!-- end right-panel -->

  </div><!-- end grid -->
</main>

<footer>
  <p>&copy; 2026 बाठो खलासी &nbsp;·&nbsp; Built with ❤️ for Nepal</p>
</footer>

<script>
function switchTab(name) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  event.currentTarget.classList.add('active');
}

// Password strength indicator
document.getElementById('pw-input').addEventListener('input', function(){
  const val = this.value;
  const bar = document.getElementById('pw-strength');
  const lbl = document.getElementById('pw-strength-label');
  if(val.length === 0) { bar.style.width = '0'; bar.style.background = '#e2e8f0'; lbl.textContent = ''; return; }
  let score = 0;
  if(val.length >= 8) score++;
  if(/[A-Z]/.test(val)) score++;
  if(/[0-9]/.test(val)) score++;
  if(/[^A-Za-z0-9]/.test(val)) score++;
  const colors = ['#e2e8f0', '#ef4444', '#f59e0b', '#22c55e', '#10b981'];
  const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
  bar.style.width = (score * 25) + '%';
  bar.style.background = colors[score];
  lbl.textContent = labels[score];
  lbl.style.color = colors[score];
});
</script>

</body>
</html>