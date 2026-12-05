<?php
session_start();
require_once 'db_connect.php';

// BLOCK UNAUTHORIZED USERS
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$created_events = [];
$pass_message = "";
$profile_message = "";

/* =======================
   HANDLE PASSWORD CHANGE
   ======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'] ?? "";
    $new_pass = $_POST['new_password'] ?? "";
    $confirm_pass = $_POST['confirm_password'] ?? "";

    if (!$current_pass || !$new_pass || !$confirm_pass) {
        $pass_message = "Please fill in all password fields.";
    } elseif ($new_pass !== $confirm_pass) {
        $pass_message = "New passwords do not match.";
    } else {
        $stmtPass = $conn->prepare("SELECT password FROM Users WHERE user_id = ?");
        $stmtPass->bind_param("i", $user_id);
        $stmtPass->execute();
        $resPass = $stmtPass->get_result()->fetch_assoc();
        $stmtPass->close();

        if (!$resPass || !password_verify($current_pass, $resPass['password'])) {
            $pass_message = "Current password is incorrect.";
        } else {
            $hashed_new = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmtUp = $conn->prepare("UPDATE Users SET password = ? WHERE user_id = ?");
            $stmtUp->bind_param("si", $hashed_new, $user_id);
            $pass_message = $stmtUp->execute() ? "Password updated successfully." : "Failed to update password. Try again.";
            $stmtUp->close();
        }
    }
}

/* =======================
   HANDLE PROFILE UPDATE
   ======================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['change_password'])) {
    $new_name = $_POST['name'] ?? "";
    $new_phone = $_POST['phone'] ?? "";
    $new_org = $_POST['organization'] ?? "";
    $new_recommend = $_POST['recommended_events'] ?? "";

    // Handle profile picture
    $profile_pic_path = null;
    if (!empty($_FILES["profile_pic"]["name"])) {
        $target_dir = "uploads/profile_pics/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $profile_pic_path = $target_dir . time() . "_" . basename($_FILES["profile_pic"]["name"]);
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $profile_pic_path);
    }

    // Prepare SQL
    if ($profile_pic_path) {
        $stmt = $conn->prepare("UPDATE Users SET name=?, phone=?, organization=?, recommended_events=?, profile_pic=? WHERE user_id=?");
        $stmt->bind_param("sssssi", $new_name, $new_phone, $new_org, $new_recommend, $profile_pic_path, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE Users SET name=?, phone=?, organization=?, recommended_events=? WHERE user_id=?");
        $stmt->bind_param("ssssi", $new_name, $new_phone, $new_org, $new_recommend, $user_id);
    }

    $profile_message = $stmt->execute() ? "Profile updated successfully." : "Failed to update profile. Try again.";
    $stmt->close();
    header("Location: profile.php"); // Prevent resubmission
    exit;
}

/* =======================
   FETCH USER DATA
   ======================= */
$stmt = $conn->prepare("SELECT user_id, name, email, role, phone, organization, recommended_events, profile_pic FROM Users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$profile_pic = $user['profile_pic'] ?: "img/default-profile.jpg";

/* =======================
   FETCH USER EVENTS
   ======================= */
$stmt = $conn->prepare("SELECT * FROM events WHERE user_id = ? ORDER BY date ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$created_events = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile - CEMS</title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<style>
  /* ===== Cleaned CSS ===== */
  .profile-container { max-width:600px; margin:30px auto; background:linear-gradient(135deg,#fff5f8,#ffeaf0); border:2px solid #f65978; border-radius:16px; box-shadow:0 6px 14px rgba(0,0,0,0.12); padding:25px; text-align:center; position:relative; transition:transform 0.25s ease,box-shadow 0.25s ease; }
  .profile-container:hover { transform:scale(1.01); box-shadow:0 8px 16px rgba(246,89,120,0.25); }
  .profile-container h2, .event-card h2 { color:#f65978; margin-bottom:10px; font-weight:bold; letter-spacing:1px; text-shadow:0 1px 2px rgba(255,182,193,0.5); }
  .profile-container p { margin-bottom:10px; color:#555; }
  fieldset { border:2px solid #ffb6c9; border-radius:10px; padding:20px; margin:20px; background:#fff8fb; transition:background-color 0.3s ease,border-color 0.3s ease,transform 0.3s ease,box-shadow 0.3s ease; }
  fieldset:hover { background-color:#fff; border-color:#f65978; transform:scale(1.03); box-shadow:0 6px 12px rgba(246,89,120,0.18); }
  legend { color:#f65978; font-weight:bold; padding:0 8px; }
  .profile-pic { width:120px; height:120px; border-radius:12%; object-fit:cover; border:3px solid #f65978; margin-bottom:15px; transition:transform 0.3s ease,box-shadow 0.3s ease; }
  .profile-pic:hover { transform: scale(1.05); box-shadow:0 4px 10px rgba(246,89,120,0.3); }
  input, select { width:100%; padding:10px; margin:6px 0; border:1px solid #f65978; border-radius:8px; background:#fffafb; transition:0.3s ease; }
  input:hover, select:hover { border:2px solid #ffc0cb; box-shadow:0 4px 8px rgba(255,182,193,0.4); background:#fff0f6; }
  input:focus, select:focus { outline:none; border:2px solid #f65978; box-shadow:0 0 8px rgba(246,89,120,0.3); background:#fff5fa; }

  .events-section h3 {margin:0 0 15px;font-size:20px;font-weight:bold;}
  .events-table {width:100%;border-collapse:collapse;}
  .events-table th, .events-table td {padding:10px;border:1px solid #ddd;text-align:left;}
  .events-table th {background:#f8f8f8;font-weight:bold;}
  .no-events {padding:15px;text-align:center;color:#666;font-style:italic;}
  .event-row:hover {background:#fafafa;}
  button { background:pink; border:none; padding:8px 16px; border-radius:6px; cursor:pointer; transition:0.3s; margin-top:10px; display:inline-block; text-align: center; }
  button:hover { background:#f65978; color:#fff; transform:scale(1.05); }

  .profile-menu { position:absolute; top:12px; right:12px; cursor:pointer; font-size:20px; padding:6px 8px; background:pink; border-radius:6px; border:1px solid #f65978; z-index:50; }
  .profile-menu:hover { background-color: #f65978; color: #fff; transform: scale(1.05); }
  .profile-dropdown { position:absolute; top:46px; right:12px; background:#fff; border:1px solid #f65978; border-radius:6px; box-shadow:0 4px 8px rgba(0,0,0,0.1); width:180px; display:none; z-index:60; }
  .profile-dropdown a { display:block; padding:10px; color:#f65978; text-decoration:none; border-bottom:1px solid #ffe0ea; }
  .profile-dropdown a:hover { background:pink; color:#fff; }
  .profile-dropdown a:last-child { border-bottom:none; }

  .modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:100; align-items:center; justify-content:center; }
  .modal { background:#fff; border-radius:10px; padding:20px; width:360px; max-width:calc(100%-40px); border:2px solid #f65978; box-shadow:0 6px 18px rgba(0,0,0,0.15); }
  .modal h3 { margin-top:0; background-color:#f8bbd0; color: black }
  .btn-row { display:flex; gap:10px; justify-content:flex-end; margin-top:12px; }
  .btn { padding:8px 12px; border-radius:6px; border:none; cursor:pointer; }
  .btn-cancel { background:#fff; border:1px solid #f65978; color:#f65978; }
  .btn-submit { background:#f65978; color:#fff; }
</style>
</head>
<body>
<header>
  <div>
    <h1>St. Roselle Academy</h1>
          <h1>Event Portal</h1>
        <p>Plan, join, and thrive in a vibrant event community!</p>
  </div>
  <div id="Clogo"></div>
</header>

<nav class="homePage">
  <div class="hamburger" id="hamburger">&#9776;</div>
  <div class="divider"></div>
  <div class="nav-links" id="nav-links">
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="register.html">Register</a></li>
      <li><a href="login.html">Login</a></li>
      <li><a href="profile.php" style="background-color:#f65978;color:#fff;">Profile</a></li>
    </ul>
  </div>
</nav>

<main>
  <div class="profile-container">
    <div class="profile-menu" id="profileMenuBtn" onclick="toggleProfileMenu()">☰</div>
    <div class="profile-dropdown" id="profileDropdown">
      <a href="#" onclick="enterEditMode(); toggleProfileMenu(); return false;">Edit Profile</a>
      <a href="#" onclick="openPasswordModal(); toggleProfileMenu(); return false;">Change Password</a>
      <a href="logout.php">Logout</a>
    </div>

    <img src="<?= htmlspecialchars($profile_pic) ?>" class="profile-pic" alt="Profile Picture">

    <form method="POST" enctype="multipart/form-data">
      <h2><span id="displayName"><?= htmlspecialchars($user['name']) ?></span></h2>
      <input type="text" name="name" id="editName" value="<?= htmlspecialchars($user['name']) ?>" style="display:none;">

      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>

      <p><strong>Phone:</strong>
        <span id="displayPhone"><?= htmlspecialchars($user['phone']) ?></span>
        <input type="text" name="phone" id="editPhone" value="<?= htmlspecialchars($user['phone']) ?>" style="display:none;">
      </p>

      <p><strong>Organization:</strong>
        <span id="displayOrg"><?= htmlspecialchars($user['organization']) ?></span>
        <input type="text" name="organization" id="editOrg" value="<?= htmlspecialchars($user['organization']) ?>" style="display:none;">
      </p>

      <p><strong>Recommended Events:</strong>
        <span id="displayRec"><?= htmlspecialchars($user['recommended_events']) ?></span>
        <input type="text" name="recommended_events" id="editRec" value="<?= htmlspecialchars($user['recommended_events']) ?>" style="display:none;">
      </p>

      <p id="picUpload" style="display:none;">
        <strong>Change Profile Picture:</strong><br>
        <input type="file" name="profile_pic" accept="image/*">
      </p>

      <button type="submit" id="saveBtn" style="display:none;">Save Changes</button>
    </form>
  </div>

  <!-- EVENTS SECTION -->
  <div class="event-section">
   <button type="button" class="createEvent-btn"
        onclick="toggleCreateEvent()"
        style="margin: 20px auto; display: block; padding: 20px; font-size: 1rem; border-radius: 6px">
    Create New Event
  </button>
    <?php include 'create_event_form.php'; ?>
  </div>

<div class="profile-section">
    <h2 class="section-title">🌸 Events You Created</h2>

    <div class="participated-grid">
        <?php if (empty($created_events)): ?>
            <p class="empty-msg">You have not created any events yet.</p>
        <?php else: ?>
            <?php foreach ($created_events as $event): ?>
                <?php
                    $posters = json_decode($event['posters'], true) ?: [];
                    $poster_src = $posters[0] ?? 'img/default-event.jpg';
                ?>

                <div class="participated-card">
                    <img src="<?= htmlspecialchars($poster_src) ?>" class="event-thumb">

                    <h3><?= htmlspecialchars($event['event_name']) ?></h3>

                    <p><strong>Type:</strong> <?= htmlspecialchars($event['type']) ?> (<?= htmlspecialchars($event['mode']) ?>)</p>
                    <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                    <p><strong>Time:</strong> <?= htmlspecialchars($event['time']) ?></p>

                    <p><?= htmlspecialchars($event['description']) ?></p>

                    <div style="margin-top:8px;">
                        <a href="edit_event.php?id=<?= $event['event_id'] ?>">
                            <button class="view-btn">Edit Event</button>
                        </a>
                    </div>

                    <div style="margin-top:8px;">
                        <a href="delete_event.php?id=<?= $event['event_id'] ?>"
                           onclick="return confirm('Are you sure you want to delete this event?');">
                            <button class="view-btn" style="background:#f77">Delete Event</button>
                        </a>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

  <?php include 'participated_events.php'; ?>

</main>

<!-- PASSWORD MODAL -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal">
    <h3>Change Password</h3>
    <form method="POST" onsubmit="return handlePwSubmit(this);">
      <input type="hidden" name="change_password" value="1">
      <p><strong>Current Password:</strong></p>
      <input type="password" name="current_password" required>
      <p><strong>New Password:</strong></p>
      <input type="password" name="new_password" required>
      <p><strong>Confirm New Password:</strong></p>
      <input type="password" name="confirm_password" required>
      <div class="btn-row">
        <button type="button" class="btn btn-cancel" onclick="closePasswordModal()">Cancel</button>
        <button type="submit" class="btn btn-submit">Update Password</button>
      </div>
    </form>
  </div>
</div>

<footer>
  <p>&copy; 2025 All Girls Campus Event Management System</p>
</footer>

<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");
hamburger.addEventListener("click", ()=>{ navLinks.classList.toggle("active"); hamburger.classList.toggle("open"); });

function confirmDelete(id) {
  if (confirm("Are you sure you want to delete this event? This cannot be undone.")) {
    window.location.href = "delete_event.php?id=" + id;
  }
}

function enterEditMode() {
  document.getElementById('saveBtn').style.display = "inline-block";
  ['Name','Phone','Org','Rec'].forEach(id => toggleDisplay('display'+id,'edit'+id,true));
  document.getElementById('picUpload').style.display = "block";
}
function toggleDisplay(textId,inputId,showInput) {
  document.getElementById(textId).style.display = showInput ? "none" : "inline";
  document.getElementById(inputId).style.display = showInput ? "block" : "none";
}
function toggleProfileMenu() {
  const menu = document.getElementById('profileDropdown');
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
document.addEventListener("click", e=>{
  const menu = document.getElementById('profileDropdown');
  const btn = document.getElementById('profileMenuBtn');
  if(menu && btn && !menu.contains(e.target) && !btn.contains(e.target)) menu.style.display="none";
});

const modalOverlay = document.getElementById('modalOverlay');
function openPasswordModal(){ modalOverlay.style.display="flex"; document.getElementById('profileDropdown').style.display="none"; }
function closePasswordModal(){ modalOverlay.style.display="none"; }
function handlePwSubmit(form){ if(form.new_password.value!==form.confirm_password.value){ alert("New passwords do not match."); return false; } return true; }
document.addEventListener('keydown', e=>{ if(e.key==="Escape") closePasswordModal(); });
function toggleCreateEvent(){
  const s = document.getElementById('createEventSection');
  if(!s) return;
  s.style.display = s.style.display==="block"?"none":"block";
}

// Server-side alerts
<?php if($pass_message): ?>alert(<?= json_encode($pass_message) ?>);<?php endif; ?>
<?php if($profile_message): ?>alert(<?= json_encode($profile_message) ?>);<?php endif; ?>
</script>
</body>
</html>