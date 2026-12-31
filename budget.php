<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $month = $_POST["month"] . "-01";

    // remove the old budget for this category and month, if any
    $stmt = mysqli_prepare($conn, "DELETE FROM budget
        WHERE user_id = 1 AND category_id = ? AND budget_month = ?");
    mysqli_stmt_bind_param($stmt, "is", $_POST["category_id"], $month);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, "INSERT INTO budget
        (user_id, category_id, amount_limit, budget_month) VALUES (1, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ids", $_POST["category_id"], $_POST["amount_limit"], $month);
    mysqli_stmt_execute($stmt);
    header("Location: budget.php");
    exit;
}

$categories = mysqli_query($conn, "SELECT * FROM expense_category");

$result = mysqli_query($conn, "SELECT b.budget_month, c.category_name, b.amount_limit,
        COALESCE(SUM(e.amount), 0) AS spent
    FROM budget b
    JOIN expense_category c ON b.category_id = c.category_id
    LEFT JOIN expense_transaction e ON e.user_id = b.user_id
        AND e.category_id = b.category_id
        AND DATE_FORMAT(e.date, '%Y-%m') = DATE_FORMAT(b.budget_month, '%Y-%m')
    WHERE b.user_id = 1
    GROUP BY b.budget_id, b.budget_month, c.category_name, b.amount_limit
    ORDER BY b.budget_month DESC");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>My Budgets</h2>
<a href="list_expenses.php">Back to expenses</a><br><br>
<form method="post">
  Category:
  <select name="category_id">
    <?php while ($c = mysqli_fetch_assoc($categories)) { ?>
      <option value="<?= $c['category_id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
    <?php } ?>
  </select>
  Month: <input type="month" name="month" required>
  Limit: <input type="number" name="amount_limit" step="0.01" min="0" required>
  <button type="submit">Set budget</button>
</form><br>
<table border="1" cellpadding="6">
  <tr><th>Month</th><th>Category</th><th>Limit</th><th>Spent</th><th>Status</th></tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= date("F Y", strtotime($row["budget_month"])) ?></td>
      <td><?= htmlspecialchars($row["category_name"]) ?></td>
      <td><?= $row["amount_limit"] ?></td>
      <td><?= $row["spent"] ?></td>
      <td><?= $row["spent"] > $row["amount_limit"] ? "Over budget" : "Within budget" ?></td>
    </tr>
  <?php } ?>
</table>