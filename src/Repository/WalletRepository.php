<?php

require_once __DIR__ . "/../Config/Database.php";

class WalletRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    public function save(Wallet $wallet)
    {
        $sql = "INSERT INTO wallets
        (nom,prenom,telephone,code_wallet,solde)
        VALUES (?,?,?,?,?)";

        $req = $this->db->prepare($sql);

        return $req->execute([
            $wallet->nom,
            $wallet->prenom,
            $wallet->telephone,
            $wallet->code,
            $wallet->solde
        ]);
    }

    public function findByTelephone($telephone)
    {
        $req = $this->db->prepare(
            "SELECT * FROM wallets WHERE telephone=?"
        );

        $req->execute([$telephone]);

        return $req->fetch(PDO::FETCH_ASSOC);
    }

    public function updateSolde($id, $solde)
    {
        $req = $this->db->prepare(
            "UPDATE wallets SET solde=? WHERE id=?"
        );

        return $req->execute([$solde, $id]);
    }
}