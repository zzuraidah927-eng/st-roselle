<?php
if (!isset($_SESSION)) session_start();
require_once 'db_connect.php';

$user_id = $_SESSION['user_id'];

// Fetch events this user participated in
$sql = $conn->prepare("
    SELECT 
        e.event_id, e.event_name, e.date, e.time, e.organizer, 
        e.venue, e.type, e.posters
    FROM event_participants ep
    JOIN events e ON ep.event_id = e.event_id
    WHERE ep.user_id = ?
    ORDER BY e.date ASC
");
$sql->bind_param("i", $user_id);
$sql->execute();
$result = $sql->get_result();
?>
<style>
.profile-section {
    margin-top: 30px;
    background: #fff0f7;
    border: 2px solid pink;
    padding: 20px;
    border-radius: 12px;
}

.section-title {
    text-align: center;
    background: pink;
    padding: 10px;
    border-radius: 8px;
    color: white;
    margin-bottom: 20px;
}

.participated-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.participated-card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    border: 2px solid #ff9ecf;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.participated-card:hover {
    transform: scale(1.02)
}

.event-thumb {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.view-btn {
    background-color: #ffc0cb;
    padding: 8px 15px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 8px;
    transition: .2s;
}

.view-btn:hover {
    background-color: #f78aa0;
    transform: scale(1.05);
}

.empty-msg {
    text-align: center;
    color: #ff6fa5;
}
</style>

<div class="profile-section">
    <h2 class="section-title">🌸 Events You Participated In</h2>

    <div class="participated-grid">
        <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>
                <?php 
                    $posters = json_decode($row['posters'], true) ?: [];
                    $poster = $posters[0] ?? 'img/default-event.jpg';
                ?>

                <div class="participated-card">
                    <img src="<?= htmlspecialchars($poster) ?>" class="event-thumb">

                    <h3><?= htmlspecialchars($row['event_name']) ?></h3>

                    <p><strong>Date:</strong> <?= htmlspecialchars($row['date']) ?></p>
                    <p><strong>Time:</strong> <?= htmlspecialchars($row['time']) ?></p>
                    <p><strong>Organizer:</strong> <?= htmlspecialchars($row['organizer']) ?></p>

                    <a href="event_detail.php?id=<?= $row['event_id'] ?>">
                        <button class="view-btn">View Event</button>
                    </a>
                </div>
            <?php endwhile; ?>

        <?php else: ?>
            <p class="empty-msg">You have not joined any events.</p>
        <?php endif; ?>
    </div>
</div>