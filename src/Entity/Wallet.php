<?php

class Wallet
{
    public $id;
    public $nom;
    public $prenom;
    public $telephone;
    public $code;
    public $solde;

    public function __construct(
        $nom,
        $prenom,
        $telephone,
        $code,
        $solde = 0
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->telephone = $telephone;
        $this->code = $code;
        $this->solde = $solde;
    }
}