<?php
include 'includes/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    $account_id = $_POST['account_id'];
    $description = $_POST['description'];
    $debit = $_POST['debit'] ?? 0;
    $credit = $_POST['credit'] ?? 0;

    $stmt = $conn->prepare("INSERT INTO transactions (date, account_id, description, debit, credit) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisdd", $date, $account_id, $description, $debit, $credit);
    $stmt->execute();
}

// Fetch accounts for dropdown
$accounts = mysqli_query($conn, "SELECT * FROM accounts ORDER BY name");

// Fetch all transactions
$transactions = mysqli_query($conn, "SELECT transactions.*, accounts.name as account_name 
                                     FROM transactions 
                                     JOIN accounts ON transactions.account_id = accounts.id 
                                     ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ledger</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="ledger-container">
        <h1>📒 Ledger Entry</h1>

        <form method="POST" class="ledger-form">
            <label>Date:</label>
            <input type="date" name="date" required>

            <label>Account:</label>
            <select name="account_id" required>
                <option value="">--Select Account--</option>
                <?php while ($acc = mysqli_fetch_assoc($accounts)): ?>
                    <option value="<?= $acc['id'] ?>"><?= $acc['name'] ?> (<?= $acc['type'] ?>)</option>
                <?php endwhile; ?>
            </select>

            <label>Description:</label>
            <input type="text" name="description" placeholder="Transaction description">

            <label>Debit (KES):</label>
            <input type="number" step="0.01" name="debit">

            <label>Credit (KES):</label>
            <input type="number" step="0.01" name="credit">

            <button type="submit">Add Transaction</button>
        </form>

        <h2>📋 All Transactions</h2>
        <table class="ledger-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Account</th>
                    <th>Description</th>
                    <th>Debit (KES)</th>
                    <th>Credit (KES)</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($txn = mysqli_fetch_assoc($transactions)): ?>
                    <tr>
                        <td><?= $txn['date'] ?></td>
                        <td><?= $txn['account_name'] ?></td>
                        <td><?= $txn['description'] ?></td>
                        <td><?= number_format($txn['debit'], 2) ?></td>
                        <td><?= number_format($txn['credit'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="nav-links">
            <a href="index.php">🏠 Back to Dashboard</a>
            <a href="accounts.php">📄 Chart of Accounts</a>
        </div>
    </div>
</body>
</html>
