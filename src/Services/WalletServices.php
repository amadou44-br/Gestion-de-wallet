<?php

class WalletService
{
    private $walletRepo;
    private $transactionRepo;

    public function __construct()
    {
        $this->walletRepo = new WalletRepository();
        $this->transactionRepo = new TransactionRepository();
    }

    public function creerWallet(
        $nom,
        $prenom,
        $telephone,
        $code,
        $solde
    ) {

        if ($solde < 0) {
            throw new Exception("Solde invalide");
        }

        if ($this->walletRepo->findByTelephone($telephone)) {
            throw new Exception("Téléphone déjà utilisé");
        }

        $wallet = new Wallet(
            $nom,
            $prenom,
            $telephone,
            $code,
            $solde
        );

        return $this->walletRepo->save($wallet);
    }

    public function depot($telephone, $montant)
    {
        $wallet =
            $this->walletRepo
                ->findByTelephone($telephone);

        if (!$wallet) {
            throw new Exception("Wallet introuvable");
        }

        if ($montant <= 0) {
            throw new Exception("Montant invalide");
        }

        $nouveauSolde =
            $wallet["solde"] + $montant;

        $this->walletRepo->updateSolde(
            $wallet["id"],
            $nouveauSolde
        );

        $this->transactionRepo->save(
            uniqid("DEP"),
            $montant,
            "Depot",
            $wallet["id"]
        );
    }

    public function retrait($telephone, $montant)
    {
        $wallet =
            $this->walletRepo
                ->findByTelephone($telephone);

        if (!$wallet) {
            throw new Exception("Wallet introuvable");
        }

        $frais = $montant * 0.01;

        if ($frais > 5000) {
            $frais = 5000;
        }

        $total = $montant + $frais;

        if ($wallet["solde"] < $total) {
            throw new Exception("Solde insuffisant");
        }

        $nouveauSolde =
            $wallet["solde"] - $total;

        $this->walletRepo->updateSolde(
            $wallet["id"],
            $nouveauSolde
        );

        $this->transactionRepo->save(
            uniqid("RET"),
            $montant,
            "Retrait",
            $wallet["id"]
        );
    }
}