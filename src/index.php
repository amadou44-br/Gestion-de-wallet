<?php

require_once __DIR__ . "/Services/WalletServices.php";
require_once __DIR__ . "/Controller/WalletController.php";
require_once __DIR__ . "/Repository/WalletRepository.php";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion Wallet</title>

    <style>

        body{
            font-family: Arial;
            margin: 30px;
        }

        form{
            margin-bottom:20px;
        }

        input{
            padding:8px;
            margin:5px;
        }

        button{
            padding:8px 15px;
        }

        table{
            border-collapse:collapse;
            width:100%;
        }

        table,th,td{
            border:1px solid black;
        }

        th,td{
            padding:10px;
            text-align:center;
        }

    </style>

</head>

<body>

<h1>Gestion de Wallet</h1>

<?php if(isset($message)): ?>
    <p style="color:green">
        <?= $message ?>
    </p>
<?php endif; ?>

<?php if(isset($erreur)): ?>
    <p style="color:red">
        <?= $erreur ?>
    </p>
<?php endif; ?>

<?php require_once __DIR__ . "/Views/walletForm.php"; ?>

<hr>

<?php require_once __DIR__ . "/Views/modeForm.php"; ?>

<hr>

<h2>Liste des Transactions</h2>

<?php

$repo = new TransactionRepository();
$transactions = $repo->findAll();

?>

<table>

    <tr>
        <th>Code</th>
        <th>Montant</th>
        <th>Type</th>
        <th>Date</th>
    </tr>

    <?php foreach($transactions as $transaction): ?>

        <tr>

            <td>
                <?= $transaction['code_transaction'] ?>
            </td>

            <td>
                <?= $transaction['montant'] ?>
            </td>

            <td>
                <?= $transaction['type'] ?>
            </td>

            <td>
                <?= $transaction['date_heure'] ?>
            </td>

        </tr>

    <?php endforeach; ?>

</table>

</body>
</html>