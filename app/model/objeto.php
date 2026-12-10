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
    public function criarObjeto($nome, $categoria, $local_encontrado, $data_achado
    , $descricao, $imagem, $status, $usuario_id)
    {
        $sql = "INSERT INTO objetos
        (nome,categoria,local_encontrado,data_achado,descricao,imagem,status,usuario_id)
         values(?,?,?,?,?,?,?,?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssssssi", $nome, $categoria, $local_encontrado, $data_achado, $descricao
        , $imagem, $status, $usuario_id);

        $resultado = $stmt->execute();

        $stmt->close();

        return $resultado;
    }
    #Função para ListarObjetos.
    public function listarObjetos()
    {
        $sql = "SELECT * FROM objetos o
            WHERE NOT EXISTS (
                SELECT *
                FROM solicitacoes s
                WHERE s.objeto_id = o.id
                AND s.status IN ('aprovada', 'atendida')
            )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $objetos = $resultado->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $objetos;
    }
    #Com fetch_all Traz todas as linhas da consulta.
    #Com fetch_assoc traz apenas uma linha por vez.
    #MYSQLI_ASSOC: usa os nomes das colunas do banco 
    #como chaves do array (em vez de índices numéricos 0, 1, 2....)
    #Função para buscar Por ID.

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM objetos WHERE id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $resultado = $stmt->get_result();
        $objetos = $resultado->fetch_assoc();

        $stmt->close();


        return $objetos;
    }

}


?>