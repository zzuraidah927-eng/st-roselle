<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>All Girls Campus Event Management System</title>
    <link rel="stylesheet" href="css/style.css" />
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">


    <style>
      h3 {
        background-color: #f8bbd0;
        color: #000;
        text-align: center;
        padding: auto;
        border-radius: 4px;
        margin-top: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      }
      /* 🌸 Cute "View Details" button */
      .view-details-btn {
          display: inline-block;
          padding: 10px 18px;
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

      .view-details-btn:hover {
          background: #f65978; /* deeper pink on hover */
          transform: scale(1.05);
          box-shadow: 0 6px 12px rgba(0,0,0,0.2);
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

    <!-- Navigation -->
    <nav class="homePage">
      <div class="hamburger" id="hamburger">&#9776;</div>

      <div class="nav-links" id="nav-links">
        <ul>
          <li>
            <a href="index.php" style="background-color: #f65978; color: #fff"
              >Home</a
            >
          </li>
          <li><a href="register.html">Register</a></li>
          <li><a href="login.html">Login</a></li>
          <li><a href="profile.php">Profile</a></li>
        </ul>
      </div>
    </nav>

    <main>
      <section>
        <h3>Event Listing</h3>

        <div id="filter">
          <button>All</button>
          <button>Filter 1</button>
          <button>Filter 2</button>
          <button>Filter 3</button>
        </div>

        <?php
        require_once 'db_connect.php';
        $sql = "SELECT * FROM events WHERE status='Approved' ORDER BY date ASC";
        $result = $conn->query($sql); ?>

        <div class="event-grid">
          <?php
        if ($result->num_rows === 0) {
          echo '
          <p style="grid-column: 1/-1; text-align: center; color: pink;">
              No events available.
          </p>
          ';
        } else {
        while ($event = $result->fetch_assoc()) { $posters =
          json_decode($event['posters'], true) ?: []; $poster_src = $posters[0]
          ?? 'img/default-event.jpg'; ?>
          <div class="event">
            <img
              src="<?= htmlspecialchars($poster_src) ?>"
              alt="<?= htmlspecialchars($event['event_name']) ?>"
            />
            <p>
              <strong><?= htmlspecialchars($event['event_name']) ?></strong>
            </p>
            <p>
              Organized by:
              <?= htmlspecialchars($event['organizer']) ?>
            </p>
            <p>
              <?= htmlspecialchars($event['date']) ?>
              @
              <?= htmlspecialchars($event['time']) ?>
            </p>

            <a href="event_detail.php?id=<?= $event['event_id'] ?>">
              <button
                class="view-details-btn"
                type="button"
                style="margin-top: 10px; background-color: #ffc0cb"
              >
                View Details
              </button>
            </a>
          </div>
          <?php
            }
        }
        ?>
        </div>
      </section>
    </main>

    <footer><p>&copy; 2025 St Roselle Academy Event Portal</p></footer>

    <script>
      const hamburger = document.getElementById("hamburger");
      const navLinks = document.getElementById("nav-links");
      hamburger.addEventListener("click", () => {
        navLinks.classList.toggle("active");
        hamburger.classList.toggle("open");
      });
    </script>
  </body>
</html>
