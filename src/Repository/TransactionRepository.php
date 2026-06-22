<?php

require_once __DIR__ . "/../Config/Database.php";

class TransactionRepository
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    public function save(
        $code,
        $montant,
        $type,
        $walletId
    ) {

        $sql = "INSERT INTO transactions
        (code_transaction,montant,date_heure,type,wallet_id)
        VALUES (?,?,NOW(),?,?)";

        $req = $this->db->prepare($sql);

        return $req->execute([
            $code,
            $montant,
            $type,
            $walletId
        ]);
    }

    public function findAll()
    {
        return $this->db
            ->query("SELECT * FROM transactions ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }
}