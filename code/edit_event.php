<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_GET['id'] ?? 0;

$sql = $conn->prepare("SELECT * FROM events WHERE event_id=? AND user_id=?");
$sql->bind_param("ii", $event_id, $user_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    die("Event not found or unauthorized.");
}

$event = $result->fetch_assoc();
$posters = json_decode($event['posters'], true) ?: [];
?>

<?php
// Fetch participants for this event
$participantQuery = $conn->prepare("
    SELECT ep.id AS ep_id, u.name AS username, u.phone
    FROM event_participants ep
    JOIN users u ON ep.user_id = u.user_id
    WHERE ep.event_id = ?
");

$participantQuery->bind_param("i", $event_id);
$participantQuery->execute();
$participants = $participantQuery->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Event</title>
<link rel="stylesheet" href="css/style.css">

<style>
.edit-container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    border: 3px solid #f65978;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    animation: fadeIn 0.4s ease;
}

.edit-container h2 {
    background-color: pink;
    padding: 12px;
    font-weight: bold;
    color: white;
    text-align: center;
    border-radius: 8px;
    margin-bottom: 20px;
}

.edit-container label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #d3466c;
}

.edit-container input,
.edit-container textarea {
    width: 100%;
    padding: 10px;
    border: 2px solid pink;
    border-radius: 6px;
    margin-bottom: 15px;
    background: #fff7fa;
    outline: none;
    transition: 0.2s;
}

.edit-container textarea {
    height: 90px;
    resize: vertical;
}

.edit-container input:focus,
.edit-container textarea:focus {
    border-color: #f65978;
    background: #ffe4ef;
}

.edit-container button {
    width: 100%;
    padding: 12px;
    background-color: #f65978;
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 1rem;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.edit-container button:hover {
    background-color: #d94464;
    transform: scale(1.03);
}

/* poster preview */
.poster-thumb {
    width: 90px;
    border-radius: 6px;
    margin: 5px;
    border: 2px solid pink;
}

.participant-card {
    background: #ffe6f2;
    border: 2px solid #ff9ecf;
    padding: 15px;
    border-radius: 12px;
    margin: 10px 0;
    animation: fadeIn 0.3s;
}

#participantList button {
    display: inline-block;
          max-width: 20%;
          text-align: center;
          background: #ffc0cb; /* soft pink */
          color: #fff;
          font-weight: bold;
          border: none;
          border-radius: 10px;
          cursor: pointer;
          transition: 0.3s ease;
          text-decoration: none; /* for <a> links */
          box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

#participantList button:hover {
    background-color: #d94470;
}


/* fade-in animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px);}
    to { opacity: 1; transform: translateY(0);}
}
</style>

</head>
<body>

<div class="edit-container">
<h2>Edit Event: <?= htmlspecialchars($event['event_name']) ?></h2>

<form action="update_event.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="event_id" value="<?= $event_id ?>">

<label>Event Name:</label>
<input type="text" name="event_name" value="<?= htmlspecialchars($event['event_name']) ?>" required>

<label>Description:</label>
<textarea name="description" required><?= htmlspecialchars($event['description']) ?></textarea>

<label>Organizer:</label>
<input type="text" name="organizer" value="<?= htmlspecialchars($event['organizer']) ?>" required>

<label>Type:</label>
<input type="text" name="type" value="<?= htmlspecialchars($event['type']) ?>" required>

<label>Venue:</label>
<input type="text" name="venue" value="<?= htmlspecialchars($event['venue']) ?>" required>

<label>Date:</label>
<input type="date" name="date" value="<?= htmlspecialchars($event['date']) ?>" required>

<label>Time:</label>
<input type="time" name="time" value="<?= htmlspecialchars($event['time']) ?>" required>

<label>Mode:</label>
<input type="text" name="mode" value="<?= htmlspecialchars($event['mode']) ?>" required>

<label>Registration Close Date:</label>
<input type="date" name="reg_close_date" value="<?= htmlspecialchars($event['registration_close_date']) ?>">

<label>Max Participants:</label>
<input type="number" name="max_participants" value="<?= htmlspecialchars($event['max_participants']) ?>">

<label>Fee:</label>
<input type="text" name="fee" value="<?= htmlspecialchars($event['fee']) ?>">

<label>Contact Person:</label>
<input type="text" name="contact_person" value="<?= htmlspecialchars($event['contact_person']) ?>">

<label>Contact Number:</label>
<input type="text" name="contact_no" value="<?= htmlspecialchars($event['contact_no']) ?>">

<label>Current Posters:</label>
<?php foreach ($posters as $p): ?>
  <img src="<?= $p ?>" class="poster-thumb">
<?php endforeach; ?>

<label>Upload New Posters (optional, max 4):</label>
<input type="file" name="event_poster[]" multiple>

<label>Remarks:</label>
<textarea name="remarks"><?= htmlspecialchars($event['remarks']) ?></textarea>

<label>List of Participants:</label>
<div id="participantList">
    <?php if ($participants->num_rows > 0): ?>
        <?php while ($row = $participants->fetch_assoc()): ?>
            <div class="participant-card" id="p-<?php echo $row['ep_id']; ?>">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($row['username']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>

                <button type="button" onclick="removeParticipant(<?php echo $row['ep_id']; ?>)">
                    Remove
                </button>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No participants yet.</p>
    <?php endif; ?>
</div>
<button type="submit">Save Changes</button>
</form>
</div>

<script>
function removeParticipant(ep_id) {
    if (!confirm("Remove this participant?")) return;

    fetch("remove_participant.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "ep_id=" + ep_id
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === "success") {
            document.getElementById("p-" + ep_id).remove();
        } else {
            alert("Failed to remove participant.");
        }
    });
}
</script>
</body>
</html>
