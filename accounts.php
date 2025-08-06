<?php
include 'includes/db.php';

// Handle new account submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $type = $_POST['type'];

    $stmt = $conn->prepare("INSERT INTO accounts (name, type) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $type);
    $stmt->execute();
}

// Fetch all accounts
$accounts = mysqli_query($conn, "SELECT * FROM accounts ORDER BY type, name");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Chart of Accounts</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="accounts-container">
        <h1>📄 Chart of Accounts</h1>

        <form method="POST" class="account-form">
            <label>Account Name:</label>
            <input type="text" name="name" required placeholder="e.g. Sales, Rent Expense">

            <label>Account Type:</label>
            <select name="type" required>
                <option value="">--Select Type--</option>
                <option value="Asset">Asset</option>
                <option value="Liability">Liability</option>
                <option value="Equity">Equity</option>
                <option value="Income">Income</option>
                <option value="Expense">Expense</option>
            </select>

            <button type="submit">Add Account</button>
        </form>

        <h2>📘 All Accounts</h2>
        <table class="accounts-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($acc = mysqli_fetch_assoc($accounts)): ?>
                    <tr>
                        <td><?= $acc['name'] ?></td>
                        <td><?= $acc['type'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="nav-links">
            <a href="index.php">🏠 Back to Dashboard</a>
            <a href="ledger.php">📒 Ledger</a>
        </div>
    </div>
</body>
</html>
