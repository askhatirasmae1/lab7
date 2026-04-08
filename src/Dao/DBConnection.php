<?php
namespace App\Dao;

use PDO;

class DBConnection
{
    public static function get()
    {
        return new PDO(
            "mysql:host=127.0.0.1;dbname=gestion_etudiants_lab7",
            "root",
            ""
        );
    }
}