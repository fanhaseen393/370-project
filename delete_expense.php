<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = mysqli_prepare($conn,
        "DELETE FROM expense_transaction WHERE expense_id = ? AND user_id = 1");
    mysqli_stmt_bind_param($stmt, "i", $_POST["expense_id"]);
    mysqli_stmt_execute($stmt);
}
header("Location: list_expenses.php");
exit;