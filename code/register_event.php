<?php
session_start();
require_once 'db_connect.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$event_id = $input['event_id'] ?? 0;
$user_id  = $input['user_id'] ?? 0;

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    echo json_encode(['success'=>false,'message'=>'Please login first.']);
    exit;
}

// Check if user already registered
$check = $conn->prepare("SELECT * FROM event_participants WHERE event_id=? AND user_id=?");
$check->bind_param("ii", $event_id, $user_id);
$check->execute();
$res_check = $check->get_result();

if($res_check->num_rows > 0){
    // already registered → cancel registration
    $del = $conn->prepare("DELETE FROM event_participants WHERE event_id=? AND user_id=?");
    $del->bind_param("ii",$event_id,$user_id);
    $del->execute();
    echo json_encode([
        'success'=>true,
        'registered'=>false,
        'message'=>'Registration cancelled successfully.'
    ]);
} else {
    // not registered → add registration
    $ins = $conn->prepare("INSERT INTO event_participants (event_id,user_id) VALUES (?,?)");
    $ins->bind_param("ii",$event_id,$user_id);
    $ins->execute();
    echo json_encode([
        'success'=>true,
        'registered'=>true,
        'message'=>'Registered successfully!'
    ]);
}
?>
