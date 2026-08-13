<?php
// members.php
// Retrieves every row from the signups table and displays it

require "db_connect.php";

$result = $conn->query(
    "SELECT full_name, email, style_preference, is_artist, sms_alerts, created_at
     FROM signups ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crew Members | Drilla Kenya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">DRILLA</div>
        <ul class="nav-links">
            <li><a href="index.html">Home</a></li>
            <li><a href="explore.html">The Collection</a></li>
            <li><a href="gallery.html">Gallery</a></li>
            <li><a href="join.html">Join the Crew</a></li>
        </ul>
    </nav>

    <main class="container">
        <h1>THE CREW</h1>
        <p>Everyone who has joined the Drilla movement so far.</p>

        <table style="width:100%; border-collapse: collapse; margin-top: 2rem;">
            <thead>
                <tr style="text-align:left; border-bottom: 2px solid var(--accent-color);">
                    <th style="padding:0.8rem;">Name</th>
                    <th style="padding:0.8rem;">Email</th>
                    <th style="padding:0.8rem;">Style</th>
                    <th style="padding:0.8rem;">Artist?</th>
                    <th style="padding:0.8rem;">SMS Alerts</th>
                    <th style="padding:0.8rem;">Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid #333;">
                            <td style="padding:0.8rem;"><?= htmlspecialchars($row["full_name"]) ?></td>
                            <td style="padding:0.8rem;"><?= htmlspecialchars($row["email"]) ?></td>
                            <td style="padding:0.8rem;"><?= htmlspecialchars($row["style_preference"]) ?></td>
                            <td style="padding:0.8rem;"><?= $row["is_artist"] === "yes" ? "Yes" : "No" ?></td>
                            <td style="padding:0.8rem;"><?= $row["sms_alerts"] ? "Yes" : "No" ?></td>
                            <td style="padding:0.8rem;"><?= htmlspecialchars($row["created_at"]) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="padding:1rem;">No crew members yet. Be the first to join!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>

    <footer>
        <p>&copy; <span class="current-year">2026</span> Drilla Fashion Kenya. All rights reserved.</p>
    </footer>
</body>
</html>