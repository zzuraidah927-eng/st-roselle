<?php
require_once "db_connect.php";

if (isset($_POST['ep_id'])) {
    $ep_id = intval($_POST['ep_id']);

    $stmt = $conn->prepare("DELETE FROM event_participants WHERE id = ?");
    $stmt->bind_param("i", $ep_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }
}
?>
