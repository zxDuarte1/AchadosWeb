<?php
require_once __DIR__ . '/../config/database.php';

class Objeto
{
    private $conn = '';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->conectar();
    }
    #Função para criar objetos.
    public function criarObjeto($nome, $descricao, $categoria, $local_encontrado, $data_encontrado, $foto, $status, $funcionario_id)
    {

        $sql = "INSERT INTO objetos(nome,descricao,categoria,local_encontrado,data_encontrado,foto,status,funcionario_id) values(?,?,?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssssssi", $nome, $descricao, $categoria, $local_encontrado, $data_encontrado, $foto, $status, $funcionario_id);

        $resultado = $stmt->execute();

        $stmt->close();

        return $resultado;
    }
    #Função para ListarObjetos.
    public function listarObjetos()
    {
        $sql = "SELECT * FROM objetos";

        $stmt = $this->conn->prepare($sql);

        $stmt -> execute();

        $resultado = $stmt->get_result();
        $objetos = $resultado -> fetch_all(MYSQLI_ASSOC);
        #Com fetch_all Traz todas as linhas da consulta.
        #Com fetch_assoc traz apenas uma linha por vez.
        #MYSQLI_ASSOC: usa os nomes das colunas do banco como chaves do array (em vez de índices numéricos 0, 1, 2....)

        $stmt -> close();


        return $objetos;

    }

    #Função para buscar Por ID.
    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM objetos WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt -> execute();

        $resultado = $stmt->get_result();
        $objetos = $resultado -> fetch_assoc();

        $stmt -> close();


        return $objetos;
    }

}


?>