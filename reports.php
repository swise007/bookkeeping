<?php
include 'includes/db.php';

// Profit & Loss (Income & Expenses)
$income = mysqli_query($conn, "SELECT name, SUM(credit) as amount FROM transactions 
                               JOIN accounts ON accounts.id = transactions.account_id 
                               WHERE accounts.type = 'Income' 
                               GROUP BY account_id");

$expenses = mysqli_query($conn, "SELECT name, SUM(debit) as amount FROM transactions 
                                 JOIN accounts ON accounts.id = transactions.account_id 
                                 WHERE accounts.type = 'Expense' 
                                 GROUP BY account_id");

// Trial Balance
$trialBalance = mysqli_query($conn, "SELECT name, 
    SUM(debit) as total_debit, 
    SUM(credit) as total_credit 
    FROM transactions 
    JOIN accounts ON accounts.id = transactions.account_id 
    GROUP BY account_id");

// Balance Sheet
$assets = mysqli_query($conn, "SELECT name, SUM(debit - credit) as balance FROM transactions 
                               JOIN accounts ON accounts.id = transactions.account_id 
                               WHERE type = 'Asset' 
                               GROUP BY account_id");

$liabilities = mysqli_query($conn, "SELECT name, SUM(credit - debit) as balance FROM transactions 
                                    JOIN accounts ON accounts.id = transactions.account_id 
                                    WHERE type = 'Liability' 
                                    GROUP BY account_id");

$equity = mysqli_query($conn, "SELECT name, SUM(credit - debit) as balance FROM transactions 
                               JOIN accounts ON accounts.id = transactions.account_id 
                               WHERE type = 'Equity' 
                               GROUP BY account_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="reports-container">
    <h1>📊 Financial Reports</h1>

    <!-- Profit and Loss -->
    <section>
        <h2>📈 Profit & Loss Statement</h2>
        <table class="report-table">
            <thead><tr><th>Income</th><th>Amount (KES)</th></tr></thead>
            <tbody>
            <?php $total_income = 0; while($row = mysqli_fetch_assoc($income)): $total_income += $row['amount']; ?>
                <tr><td><?= $row['name'] ?></td><td><?= number_format($row['amount'], 2) ?></td></tr>
            <?php endwhile; ?>
            <tr class="totals"><td><strong>Total Income</strong></td><td><strong><?= number_format($total_income, 2) ?></strong></td></tr>
            </tbody>
        </table>

        <table class="report-table">
            <thead><tr><th>Expenses</th><th>Amount (KES)</th></tr></thead>
            <tbody>
            <?php $total_expense = 0; while($row = mysqli_fetch_assoc($expenses)): $total_expense += $row['amount']; ?>
                <tr><td><?= $row['name'] ?></td><td><?= number_format($row['amount'], 2) ?></td></tr>
            <?php endwhile; ?>
            <tr class="totals"><td><strong>Total Expenses</strong></td><td><strong><?= number_format($total_expense, 2) ?></strong></td></tr>
            </tbody>
        </table>

        <h3>🧾 Net Profit/Loss: <span><?= number_format($total_income - $total_expense, 2) ?> KES</span></h3>
    </section>

    <!-- Trial Balance -->
    <section>
        <h2>📋 Trial Balance</h2>
        <table class="report-table">
            <thead><tr><th>Account</th><th>Total Debit</th><th>Total Credit</th></tr></thead>
            <tbody>
            <?php 
                $total_debit = 0; 
                $total_credit = 0;
                while ($row = mysqli_fetch_assoc($trialBalance)):
                    $total_debit += $row['total_debit'];
                    $total_credit += $row['total_credit'];
            ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= number_format($row['total_debit'], 2) ?></td>
                    <td><?= number_format($row['total_credit'], 2) ?></td>
                </tr>
            <?php endwhile; ?>
                <tr class="totals">
                    <td><strong>Total</strong></td>
                    <td><strong><?= number_format($total_debit, 2) ?></strong></td>
                    <td><strong><?= number_format($total_credit, 2) ?></strong></td>
                </tr>
            </tbody>
        </table>
    </section>

    <!-- Balance Sheet -->
    <section>
        <h2>🧾 Balance Sheet</h2>
        <div class="balance-sheet">
            <div>
                <h3>Assets</h3>
                <ul>
                <?php $total_assets = 0; while($row = mysqli_fetch_assoc($assets)): $total_assets += $row['balance']; ?>
                    <li><?= $row['name'] ?>: <?= number_format($row['balance'], 2) ?> KES</li>
                <?php endwhile; ?>
                </ul>
                <strong>Total Assets: <?= number_format($total_assets, 2) ?> KES</strong>
            </div>

            <div>
                <h3>Liabilities</h3>
                <ul>
                <?php $total_liabilities = 0; while($row = mysqli_fetch_assoc($liabilities)): $total_liabilities += $row['balance']; ?>
                    <li><?= $row['name'] ?>: <?= number_format($row['balance'], 2) ?> KES</li>
                <?php endwhile; ?>
                </ul>
                <strong>Total Liabilities: <?= number_format($total_liabilities, 2) ?> KES</strong>

                <h3>Equity</h3>
                <ul>
                <?php $total_equity = 0; while($row = mysqli_fetch_assoc($equity)): $total_equity += $row['balance']; ?>
                    <li><?= $row['name'] ?>: <?= number_format($row['balance'], 2) ?> KES</li>
                <?php endwhile; ?>
                </ul>
                <strong>Total Equity: <?= number_format($total_equity, 2) ?> KES</strong>
            </div>
        </div>

        <h3>📐 Assets = Liabilities + Equity?</h3>
        <p>
            <?= number_format($total_assets, 2) ?> = 
            <?= number_format($total_liabilities, 2) ?> + 
            <?= number_format($total_equity, 2) ?> → 
            <strong><?= ($total_assets == ($total_liabilities + $total_equity)) ? "✔️ Balanced" : "❌ Not Balanced" ?></strong>
        </p>
    </section>

    <div class="nav-links">
        <a href="index.php">🏠 Back to Dashboard</a>
        <a href="ledger.php">📒 Ledger</a>
        <a href="accounts.php">📄 Accounts</a>
    </div>
</div>
</body>
</html>
