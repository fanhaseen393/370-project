<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // copy the amount from the booking, only if it is yours and not paid yet
    $stmt = mysqli_prepare($conn, "INSERT INTO payment
        (booking_id, transaction_id, method, platform_fee, amount)
        SELECT booking_id, ?, ?, total_amount * 0.10, total_amount
        FROM booking
        WHERE booking_id = ? AND owner_id = 1
        AND booking_id NOT IN (SELECT booking_id FROM payment)");
    $txn = uniqid("TXN");
    mysqli_stmt_bind_param($stmt, "ssi", $txn, $_POST["method"], $_POST["booking_id"]);
    mysqli_stmt_execute($stmt);
    header("Location: payment.php");
    exit;
}

$unpaid = mysqli_query($conn, "SELECT booking_id, total_amount FROM booking
    WHERE owner_id = 1 AND booking_id NOT IN (SELECT booking_id FROM payment)");

$history = mysqli_query($conn, "SELECT p.transaction_id, p.booking_id, p.method,
        p.amount, p.platform_fee, p.paid_at
    FROM payment p
    JOIN booking b ON p.booking_id = b.booking_id
    WHERE b.owner_id = 1
    ORDER BY p.paid_at DESC");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>Unpaid Bookings</h2>
<?php while ($b = mysqli_fetch_assoc($unpaid)) { ?>
  <form method="post">
    Booking #<?= $b["booking_id"] ?>: <?= $b["total_amount"] ?> Tk
    <input type="hidden" name="booking_id" value="<?= $b["booking_id"] ?>">
    <select name="method">
      <option>bKash</option>
      <option>Nagad</option>
      <option>Card</option>
      <option>Cash</option>
    </select>
    <button type="submit">Pay now</button>
  </form><br>
<?php } ?>

<h2>Payment History</h2>
<table>
  <tr><th>Transaction</th><th>Booking</th><th>Method</th><th>Amount</th><th>Platform fee</th><th>Paid at</th></tr>
  <?php while ($row = mysqli_fetch_assoc($history)) { ?>
    <tr>
      <?php foreach ($row as $value) { ?>
        <td><?= htmlspecialchars($value) ?></td>
      <?php } ?>
    </tr>
  <?php } ?>
</table>