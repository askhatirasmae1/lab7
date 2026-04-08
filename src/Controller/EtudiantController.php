<?php
namespace App\Controller;

use App\Dao\EtudiantDao;

class EtudiantController
{
    private $dao;

    public function __construct()
    {
        $this->dao = new EtudiantDao();
    }

    public function index()
    {
        $data = $this->dao->findAll();
        require __DIR__ . '/../../views/etudiant/index.php';
    }

    public function create()
    {
        require __DIR__ . '/../../views/etudiant/create.php';
    }

    public function store($request)
    {
        $this->dao->create($request->all());
        header("Location: /etudiants");
        exit;
    }
}