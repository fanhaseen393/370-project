<?php
require "db.php";

// for testing only: ?me=1 is Test User, ?me=2 is Test Foster
$me = (($_GET["me"] ?? "1") == "2") ? 2 : 1;
$other = 3 - $me;

if ($_SERVER["REQUEST_METHOD"] == "POST" && trim($_POST["content"]) != "") {
    $stmt = mysqli_prepare($conn,
        "INSERT INTO message (sender_id, receiver_id, content) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iis", $me, $other, $_POST["content"]);
    mysqli_stmt_execute($stmt);
    header("Location: messages.php?me=$me");
    exit;
}

// opening the page marks messages sent to me as read
mysqli_query($conn, "UPDATE message SET is_read = 1
    WHERE receiver_id = $me AND sender_id = $other");

$chat = mysqli_query($conn, "SELECT u.name, m.content, m.sent_at, m.sender_id, m.is_read
    FROM message m
    JOIN user u ON m.sender_id = u.user_id
    WHERE (m.sender_id = $me AND m.receiver_id = $other)
       OR (m.sender_id = $other AND m.receiver_id = $me)
    ORDER BY m.sent_at, m.message_id");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>Messages</h2>
<a href="messages.php?me=1">View as Test User</a> |
<a href="messages.php?me=2">View as Test Foster</a><br><br>
<table>
  <tr><th>From</th><th>Message</th><th>Sent at</th><th>Status</th></tr>
  <?php while ($m = mysqli_fetch_assoc($chat)) { ?>
    <tr>
      <td><?= htmlspecialchars($m["name"]) ?></td>
      <td><?= htmlspecialchars($m["content"]) ?></td>
      <td><?= $m["sent_at"] ?></td>
      <td><?= $m["sender_id"] == $me ? ($m["is_read"] ? "Read" : "Sent") : "" ?></td>
    </tr>
  <?php } ?>
</table><br>
<form method="post">
  <input type="text" name="content" placeholder="Type a message" required>
  <button type="submit">Send</button>
</form>