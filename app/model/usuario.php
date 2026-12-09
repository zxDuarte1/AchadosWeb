<?php

require_once __DIR__ . '/../config/database.php';

class Usuario
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database;
        $this->conn = $db->conectar();
    }

    public function buscarPorEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function criarUsuario($nome, $email, $senha, $perfil = 'funcionario')
    {
        $sql = "INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES (?, ?, ?, ?)";

        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nome, $email, $senhaHash, $perfil);

        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }
}
?>