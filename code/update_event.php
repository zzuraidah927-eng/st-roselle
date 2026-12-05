<?php
session_start();
require_once "db_connect.php";

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$event_id = $_POST['event_id'];

// Fetch existing event
$sqlOld = $conn->prepare("SELECT posters FROM events WHERE event_id=? AND user_id=?");
$sqlOld->bind_param("ii", $event_id, $user_id);
$sqlOld->execute();
$resOld = $sqlOld->get_result()->fetch_assoc();
$old_posters = json_decode($resOld['posters'], true) ?: [];

// Collect edited fields
$fields = [
    "event_name","description","organizer","type","venue",
    "date","time","mode","reg_close_date","max_participants",
    "fee","contact_person","contact_no","remarks"
];

$data = [];
foreach ($fields as $f) {
    $data[$f] = $_POST[$f] ?? "";
}

// Handle new poster uploads
$new_posters = [];
if (!empty($_FILES["event_poster"]["name"][0])) {
    $target_dir = "uploads/event_posters/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    foreach ($_FILES["event_poster"]["name"] as $i => $filename) {
        if ($i >= 4) break;
        $new_name = time() . "_" . basename($filename);
        $path = $target_dir . $new_name;

        if (move_uploaded_file($_FILES["event_poster"]["tmp_name"][$i], $path)) {
            $new_posters[] = $path;
        }
    }
}

// If no new posters uploaded → keep old
$final_posters = !empty($new_posters) ? $new_posters : $old_posters;

$poster_json = json_encode($final_posters);

// Update DB
$sql = $conn->prepare("
    UPDATE events SET
    event_name=?, description=?, organizer=?, type=?, venue=?, 
    date=?, time=?, mode=?, registration_close_date=?, max_participants=?,
    fee=?, contact_person=?, contact_no=?, remarks=?, posters=?
    WHERE event_id=? AND user_id=?
");

$sql->bind_param(
    "sssssssssssssssii",
    $data['event_name'], $data['description'], $data['organizer'], $data['type'],
    $data['venue'], $data['date'], $data['time'], $data['mode'],
    $data['reg_close_date'], $data['max_participants'], $data['fee'],
    $data['contact_person'], $data['contact_no'], $data['remarks'],
    $poster_json, $event_id, $user_id
);

if ($sql->execute()) {
    header("Location: profile.php?success=event_updated");
} else {
    header("Location: profile.php?error=update_failed");
}
?>
