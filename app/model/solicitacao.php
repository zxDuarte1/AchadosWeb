<?php

require_once __DIR__ . '/../config/database.php';

class Solicitacao
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database;
        $this->conn = $db->conectar();
    }

    // Cria um pedido de devolução (status 'pendente' e data_envio vêm do DEFAULT do banco)
    public function criar($objetoId, $nome, $contato, $vinculo, $justificativa)
    {
        $sql = "INSERT INTO solicitacoes (objeto_id, nome_solicitante, contato, vinculo, justificativa)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $objetoId, $nome, $contato, $vinculo, $justificativa);

        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM solicitacoes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // Lista todas; se passar $status, filtra (ex.: 'pendente')
    public function listarTodas($status = null)
    {
        if ($status === null) {
            $sql = "SELECT * FROM solicitacoes ORDER BY data_envio DESC";
            $stmt = $this->conn->prepare($sql);
        } else {
            $sql = "SELECT * FROM solicitacoes WHERE status = ? ORDER BY data_envio DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $status);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function listarPorObjeto($objetoId)
    {
        $sql = "SELECT * FROM solicitacoes 
            WHERE objeto_id = ? AND status = 'pendente'
            ORDER BY data_envio DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $objetoId);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // Aprova ou rejeita uma solicitação pendente
    public function analisar($id, $status, $analisadoPor)
    {
        if (!in_array($status, ['aprovada', 'rejeitada'], true)) {
            return false;
        }

        $sql = "UPDATE solicitacoes
                SET status = ?, analisado_por = ?, data_analise = NOW()
                WHERE id = ? AND status = 'pendente'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $status, $analisadoPor, $id);

        $resultado = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $resultado;
    }

    // Marca como atendida (objeto entregue) — só vale para solicitações aprovadas
    public function marcarComoAtendida($id)
    {
        $sql = "UPDATE solicitacoes
                SET status = 'atendida', data_devolucao = NOW()
                WHERE id = ? AND status = 'aprovada'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        $resultado = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $resultado;
    }
}
?>