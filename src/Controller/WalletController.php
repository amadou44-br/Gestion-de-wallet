<?php

class WalletController
{
    private $service;

    public function __construct()
    {
        $this->service = new WalletService();
    }

    public function create()
    {
        $this->service->creerWallet(
            $_POST["nom"],
            $_POST["prenom"],
            $_POST["telephone"],
            $_POST["code"],
            $_POST["solde"]
        );
    }

    public function depot()
    {
        $this->service->depot(
            $_POST["telephone"],
            $_POST["montant"]
        );
    }

    public function retrait()
    {
        $this->service->retrait(
            $_POST["telephone"],
            $_POST["montant"]
        );
    }
}