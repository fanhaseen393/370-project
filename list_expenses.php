<?php
require "db.php";

$result = mysqli_query($conn, "SELECT e.expense_id, e.date, c.category_name,
        e.amount, e.description, e.payment_method
    FROM expense_transaction e
    JOIN expense_category c ON e.category_id = c.category_id
    WHERE e.user_id = 1
    ORDER BY e.date DESC");
?>
<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<?php require "menu.php"; ?>
<h2>My Expenses</h2>
<a href="add_expense.php">Add new expense</a><br><br>
<table border="1" cellpadding="6">
  <tr><th>Date</th><th>Category</th><th>Amount</th><th>Description</th><th>Payment</th><th>Action</th></tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row["date"] ?></td>
      <td><?= htmlspecialchars($row["category_name"]) ?></td>
      <td><?= $row["amount"] ?></td>
      <td><?= htmlspecialchars($row["description"] ?? "") ?></td>
      <td><?= htmlspecialchars($row["payment_method"] ?? "") ?></td>
      <td>
              <a href="edit_expense.php?id=<?= $row["expense_id"] ?>">Edit</a>  
      <form method="post" action="delete_expense.php">
          <input type="hidden" name="expense_id" value="<?= $row["expense_id"] ?>">
          <button type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php } ?>
</table>