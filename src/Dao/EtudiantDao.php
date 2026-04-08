<?php
namespace App\Dao;

use App\Dao\DBConnection;

class EtudiantDao
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = DBConnection::get();
    }

    public function findAll()
    {
        return $this->pdo->query("SELECT * FROM etudiant")->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO etudiant(cne,nom,prenom,email,filiere_id) VALUES(?,?,?,?,?)"
        );

        $stmt->execute([
            $data['cne'],
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['filiere_id']
        ]);
    }
}