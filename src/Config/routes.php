<?php

require_once __DIR__ . "/../Controller/WalletController.php";

$controller = new WalletController();

try {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (isset($_POST['createWallet'])) {

            $controller->create();
            $message = "Wallet créé avec succès";
        }

        if (isset($_POST['depot'])) {

            $controller->depot();
            $message = "Dépôt effectué avec succès";
        }

        if (isset($_POST['retrait'])) {

            $controller->retrait();
            $message = "Retrait effectué avec succès";
        }
    }

} catch (Exception $e) {

    $erreur = $e->getMessage();
}