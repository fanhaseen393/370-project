<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = 1; // test user for now
    $stmt = mysqli_prepare($conn, "INSERT INTO expense_transaction
        (user_id, category_id, amount, date, description, payment_method)
        VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iidsss", $user_id, $_POST["category_id"],
        $_POST["amount"], $_POST["date"], $_POST["description"], $_POST["payment_method"]);
    mysqli_stmt_execute($stmt);
header("Location: list_expenses.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM expense_category");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>Add Expense</h2>
<form method="post">
  Category:
  <select name="category_id">
    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
      <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
    <?php } ?>
  </select><br><br>
  Amount: <input type="number" name="amount" step="0.01" min="0" required><br><br>
  Date: <input type="date" name="date" required><br><br>
  Description: <input type="text" name="description"><br><br>
  Payment method: <input type="text" name="payment_method"><br><br>
  <button type="submit">Save</button>
</form>