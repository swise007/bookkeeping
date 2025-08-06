<?php
include 'includes/db.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="ledger_export.csv"');

// Open output stream
$output = fopen("php://output", "w");

// Column headers
fputcsv($output, ['Date', 'Account Name', 'Account Type', 'Description', 'Debit (KES)', 'Credit (KES)']);

// Fetch and output data
$query = "SELECT t.date, a.name AS account_name, a.type AS account_type, t.description, t.debit, t.credit
          FROM transactions t
          JOIN accounts a ON a.id = t.account_id
          ORDER BY t.date DESC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['date'],
        $row['account_name'],
        $row['account_type'],
        $row['description'],
        number_format($row['debit'], 2),
        number_format($row['credit'], 2)
    ]);
}

fclose($output);
exit;
