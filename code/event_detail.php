<?php
session_start();
require_once 'db_connect.php';

$event_id = $_GET['id'] ?? 0;

// fetch event details
$sql = $conn->prepare("SELECT * FROM events WHERE event_id=? AND status='Approved'");
$sql->bind_param("i", $event_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    die("Event not found or not approved.");
}

$event = $result->fetch_assoc();
$posters = json_decode($event['posters'], true) ?: [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Event Details - <?= htmlspecialchars($event['event_name']) ?></title>
<link rel="stylesheet" href="css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<style>
/* 🌸 Event Details Styling */
.event-container {
    max-width: 700px;
    margin: 30px auto;
    background: #fff;
    border: 3px solid #f65978;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    animation: fadeIn 0.4s ease;
}

.event-container h2 {
    background-color: pink;
    color: white;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.event-container img {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}

.event-container p {
    margin: 8px 0;
    color: #d3466c;
    font-weight: 500;
}

.register-btn {
    display: block;
    width: 100%;
    padding: 12px;
    background-color: #f65978;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
    margin-top: 15px;
    transition: 0.3s;
    text-align: center;
    text-decoration: none;
}

.register-btn:hover {
    background-color: #d94464;
    transform: scale(1.03);
}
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
<div class="divider"></div>

<nav class="homePage">
    <div class="hamburger" id="hamburger">&#9776;</div>
    <div class="nav-links" id="nav-links">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="register.html">Register</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="profile.php">Profile</a></li>
        </ul>
    </div>
</nav>

<main>
<div class="event-container">
    <h2><?= htmlspecialchars($event['event_name']) ?></h2>

    <?php if (!empty($posters)): ?>
        <img src="<?= htmlspecialchars($posters[0]) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>">
    <?php endif; ?>

    <p><strong>Description:</strong> <?= htmlspecialchars($event['description']) ?></p>
    <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer']) ?></p>
    <p><strong>Type:</strong> <?= htmlspecialchars($event['type']) ?></p>
    <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
    <p><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($event['time']) ?></p>
    <p><strong>Mode:</strong> <?= htmlspecialchars($event['mode']) ?></p>
    <p><strong>Registration Close Date:</strong> <?= htmlspecialchars($event['registration_close_date']) ?></p>
    <p><strong>Max Participants:</strong> <?= htmlspecialchars($event['max_participants']) ?></p>
    <p><strong>Fee:</strong> <?= htmlspecialchars($event['fee']) ?></p>
    <p><strong>Contact Person:</strong> <?= htmlspecialchars($event['contact_person']) ?></p>
    <p><strong>Contact Number:</strong> <?= htmlspecialchars($event['contact_no']) ?></p>
    <p><strong>Remarks:</strong> <?= htmlspecialchars($event['remarks']) ?></p>

    <?php
    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === TRUE) {
        $user_id = $_SESSION['user_id'];
        // check if user already registered
        $check = $conn->prepare("SELECT * FROM event_participants WHERE event_id=? AND user_id=?");
        $check->bind_param("ii", $event_id, $user_id);
        $check->execute();
        $res_check = $check->get_result();
        $registered = $res_check->num_rows > 0;
        ?>
        <button id="regBtn" 
            class="register-btn" 
            data-event="<?= $event_id ?>" 
            data-user="<?= $user_id ?>">
            <?php echo $registered ? "Cancel Registration" : "Register for this Event"; ?>
        </button>
    <?php
    } else {
        ?>
        <a href="login.html" class="register-btn">Login to Register</a>
    <?php
    }
    ?>

    </div>
    <div id="notif" style="
        display:none;
        position:fixed;
        top:20px;
        left:50%;
        transform:translateX(-50%);
        background-color:#f3b3e2;
        color:white;
        padding:12px 20px;
        border-radius:10px;
        box-shadow:0 4px 8px rgba(0,0,0,0.2);
        z-index:1000;
        font-weight:bold;
    "></div>

</main>

<footer><p>&copy; 2025 All Girls Campus Event Management System</p></footer>

<script>
const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");
hamburger.addEventListener("click", () => {
  navLinks.classList.toggle("active");
  hamburger.classList.toggle("open");
});
const regBtn = document.getElementById('regBtn');
const notif = document.getElementById('notif');

regBtn?.addEventListener('click', () => {
    const eventId = regBtn.dataset.event;
    const userId = regBtn.dataset.user;

    fetch('register_event.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ event_id: eventId, user_id: userId })
    })
    .then(res => res.json())
    .then(data => {
        notif.innerText = data.message;
        notif.style.backgroundColor = data.success ? '#f65978' : 'grey';
        notif.style.display = 'block';
        setTimeout(() => { notif.style.display = 'none'; }, 2000);

        if(data.success) {
            regBtn.innerText = data.registered ? 'Cancel Registration' : 'Register for this Event';
        }
    })
    .catch(err => console.error(err));
});
</script>
</body>
</html>
