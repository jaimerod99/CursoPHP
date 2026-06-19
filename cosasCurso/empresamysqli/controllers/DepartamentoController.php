<?php
require_once '../dao/DepartamentoDAO.php';
class DepartamentoController
{
    public function listar()
    {
        try {
            $dao = new DepartamentoDAO();
            $resul = $dao->leerTodos();

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>