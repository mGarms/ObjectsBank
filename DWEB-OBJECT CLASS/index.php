

 <?php
require_once __DIR__ . '/includes/header.php';
include('classes/Account.php');
include('classes/Customer.php');
$accounts = [
    new Account("0011223344", "Savings Account", 12000.50),
    new Account("0099887766", "Checking Account", -1500.00),
    new Account("0077553311", "Payroll Account", 8900.75),
    new Account("0044221100", "Investment Account", 25000.00)
];

$customer = new Customer("Jepoy", "Dizon", $accounts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bank Accounts - <?php echo $customer->getFullName(); ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="bank-container">
        <header>
            <h1>Welcome, <?php echo $customer->getFullName(); ?></h1>
        </header>

        <table>
            <tr>
                <th>Account Number</th>
                <th>Account Type</th>
                <th>Balance (₱)</th>
            </tr>
            <?php foreach ($customer->accounts as $account): ?>
                <tr>
                    <td><?php echo $account->getAccountNumber(); ?></td>
                    <td><?php echo $account->getType(); ?></td>
                    <?php if ($account->getBalance() >= 0): ?>
                        <td class="credit"><?php echo number_format($account->getBalance(), 2); ?></td>
                    <?php else: ?>
                        <td class="overdrawn"><?php echo number_format($account->getBalance(), 2); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php
require_once __DIR__ . '/includes/footer.php';
?>
</body>
</html>
