<?php
// Connect to DB
include 'includes/db.php';

// Fetch total income
$incomeQuery = "SELECT SUM(credit) as total_income FROM transactions 
                JOIN accounts ON transactions.account_id = accounts.id 
                WHERE accounts.type = 'Income'";
$incomeResult = mysqli_query($conn, $incomeQuery);
$income = mysqli_fetch_assoc($incomeResult)['total_income'] ?? 0;

// Fetch total expenses
$expenseQuery = "SELECT SUM(debit) as total_expense FROM transactions 
                 JOIN accounts ON transactions.account_id = accounts.id 
                 WHERE accounts.type = 'Expense'";
$expenseResult = mysqli_query($conn, $expenseQuery);
$expense = mysqli_fetch_assoc($expenseResult)['total_expense'] ?? 0;

// Fetch cash balance
$cashQuery = "SELECT 
                (SELECT SUM(debit) FROM transactions WHERE account_id IN 
                    (SELECT id FROM accounts WHERE name = 'Cash')) -
                (SELECT SUM(credit) FROM transactions WHERE account_id IN 
                    (SELECT id FROM accounts WHERE name = 'Cash')) AS cash_balance";
$cashResult = mysqli_query($conn, $cashQuery);
$cash = mysqli_fetch_assoc($cashResult)['cash_balance'] ?? 0;

// Number of transactions
$txnQuery = "SELECT COUNT(*) as txn_count FROM transactions";
$txnResult = mysqli_query($conn, $txnQuery);
$txnCount = mysqli_fetch_assoc($txnResult)['txn_count'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bookkeeping Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <h1>📒 Bookkeeping Dashboard</h1>
        <div class="summary-cards">
            <div class="card income-card">
                <h3>Total Income</h3>
                <p>KES <?= number_format($income, 2) ?></p>
            </div>
            <div class="card expense-card">
                <h3>Total Expenses</h3>
                <p>KES <?= number_format($expense, 2) ?></p>
            </div>
            <div class="card cash-card">
                <h3>Cash Balance</h3>
                <p>KES <?= number_format($cash, 2) ?></p>
            </div>
            <div class="card txn-card">
                <h3>Transactions</h3>
                <p><?= $txnCount ?></p>
            </div>
        </div>

        <div class="nav-links">
            <a href="ledger.php">➕ Add/View Ledger</a>
            <a href="accounts.php">📄 Chart of Accounts</a>
            <a href="reports.php">📊 View Reports</a>
            <a href="export.php">📤 Export Data</a>
        </div>
    </div>
</body>
</html>
