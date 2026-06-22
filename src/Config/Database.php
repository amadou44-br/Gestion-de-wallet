<?php

class Database
{
    private static $connexion = null;

    public static function getConnexion()
    {
        if(self::$connexion == null)
        {
            self::$connexion = new PDO(
                "pgsql:host=localhost;port=5432;dbname=wallet_db",
                "postgres",
                "Mariame123k"
            );

            self::$connexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
        }

        return self::$connexion;
    }
}