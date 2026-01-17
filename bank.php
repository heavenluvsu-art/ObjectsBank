<?php
include 'Account.php';
include 'Customer.php';



$accounts = [
    new Account('10001234', 'Savings', 25000),
    new Account('10005678', 'Checking', -1500),
    new Account('10007890', 'Payroll', 18000),
    new Account('10009999', 'Time Deposit', 50000)
];

$customer = new Customer('Sophia', 'Fernando', $accounts);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank Accounts</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<?php include 'header.php'; ?>

<section>
    <h2><?php echo $customer->getFullName(); ?></h2>

    <table>
        <tr>
            <th>Account No</th>
            <th>Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
        <tr>
            <td><?php echo $account->accountNumber; ?></td>
            <td><?php echo $account->type; ?></td>

            <?php if ($account->balance >= 0): ?>
                <td class="credit">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php else: ?>
                <td class="overdrawn">₱<?php echo number_format($account->balance, 2); ?></td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>

    </table>
</section>

<?php include 'footer.php'; ?>

</body>
</html>
