<?php
require "db.php";

$id = $_GET["id"] ?? 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = mysqli_prepare($conn, "UPDATE expense_transaction
        SET category_id = ?, amount = ?, date = ?, description = ?, payment_method = ?
        WHERE expense_id = ? AND user_id = 1");
    mysqli_stmt_bind_param($stmt, "idsssi", $_POST["category_id"], $_POST["amount"],
        $_POST["date"], $_POST["description"], $_POST["payment_method"], $id);
    mysqli_stmt_execute($stmt);
    header("Location: list_expenses.php");
    exit;
}

$stmt = mysqli_prepare($conn,
    "SELECT * FROM expense_transaction WHERE expense_id = ? AND user_id = 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$e = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$e) {
    die("Expense not found.");
}

$categories = mysqli_query($conn, "SELECT * FROM expense_category");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>Edit Expense</h2>
<form method="post">
  Category:
  <select name="category_id">
    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
      <option value="<?= $c['category_id'] ?>" <?= $c['category_id'] == $e['category_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($c['category_name']) ?>
      </option>
    <?php } ?>
  </select><br><br>
  Amount: <input type="number" name="amount" step="0.01" min="0" value="<?= $e['amount'] ?>" required><br><br>
  Date: <input type="date" name="date" value="<?= $e['date'] ?>" required><br><br>
  Description: <input type="text" name="description" value="<?= htmlspecialchars($e['description'] ?? '') ?>"><br><br>
  Payment method: <input type="text" name="payment_method" value="<?= htmlspecialchars($e['payment_method'] ?? '') ?>"><br><br>
  <button type="submit">Update</button>
</form>