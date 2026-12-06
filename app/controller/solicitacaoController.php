<?php
require_once __DIR__ . "/../model/solicitacao.php";

class SolicitacaoController
{
    private Solicitacao $solicitacaoModel;

    public function __construct()
    {
        $this->solicitacaoModel = new Solicitacao();
    }

    // Só deixa passar quem está logado (equipe)
    private function exigirLogin()
    {
        if (!isset($_SESSION['id'])) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    // Só aceita requisições POST
    private function exigirPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=dashboard');
            exit;
        }
    }

    // ========== PÚBLICO ==========

    // Recebe o formulário de view/public/solicitacao.php
    public function enviar()
    {
        if (!isset($_POST['objeto_id'], $_POST['nome'], $_POST['contato'], $_POST['vinculo'], $_POST['justificativa'])) {
            header('Location: index.php?action=catalogo');
            exit;
        }

        $objetoId      = (int) $_POST['objeto_id'];
        $nome          = trim($_POST['nome']);
        $contato       = trim($_POST['contato']);
        $vinculo       = trim($_POST['vinculo']);
        $justificativa = trim($_POST['justificativa']);

        if ($objetoId <= 0 || $nome === '' || $contato === '' || $vinculo === '' || $justificativa === '') {
            $erro = "Preencha todos os campos!";
            include __DIR__ . '/../view/public/solicitacao.php';
            return;
        }

        // Limites iguais aos do banco
        if (mb_strlen($nome) > 100 || mb_strlen($contato) > 150 || mb_strlen($vinculo) > 50 || mb_strlen($justificativa) > 500) {
            $erro = "Algum campo ultrapassou o tamanho máximo permitido!";
            include __DIR__ . '/../view/public/solicitacao.php';
            return;
        }

        // Contato: e-mail válido OU telefone (10 a 11 dígitos)
        $digitos = preg_replace('/\D/', '', $contato);
        $emailValido = filter_var($contato, FILTER_VALIDATE_EMAIL);
        $telefoneValido = strlen($digitos) >= 10 && strlen($digitos) <= 11;

        if (!$emailValido && !$telefoneValido) {
            $erro = "Informe um e-mail ou telefone válido!";
            include __DIR__ . '/../view/public/solicitacao.php';
            return;
        }

        $criada = $this->solicitacaoModel->criar($objetoId, $nome, $contato, $vinculo, $justificativa);

        if (!$criada) {
            $erro = "Não foi possível enviar o pedido. Tente novamente!";
            include __DIR__ . '/../view/public/solicitacao.php';
            return;
        }

        header('Location: index.php?action=catalogo&enviado=1');
        exit;
    }

    // ========== EQUIPE (LOGIN OBRIGATÓRIO) ==========

    public function listar()
    {
        $this->exigirLogin();

        $statusValidos = ['pendente', 'aprovada', 'rejeitada', 'atendida'];
        $status = $_GET['status'] ?? null;

        if ($status !== null && !in_array($status, $statusValidos, true)) {
            $status = null;
        }

        $solicitacoes = $this->solicitacaoModel->listarTodas($status);
        include __DIR__ . '/../view/admin/solicitacoes.php';
    }

    public function detalhesSolicitacao()
    {
        $this->exigirLogin();

        $id = (int) ($_GET['id'] ?? 0);
        $solicitacao = $this->solicitacaoModel->buscarPorId($id);

        if (!$solicitacao) {
            header('Location: index.php?action=solicitacoes');
            exit;
        }

        include __DIR__ . '/../view/admin/solicitacao_detalhes.php';
    }

    public function aprovar()
    {
        $this->analisar('aprovada');
    }

    public function rejeitar()
    {
        $this->analisar('rejeitada');
    }

    private function analisar($status)
    {
        $this->exigirLogin();
        $this->exigirPost();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            header('Location: index.php?action=solicitacoes');
            exit;
        }

        $ok = $this->solicitacaoModel->analisar($id, $status, $_SESSION['id']);

        $resultado = $ok ? 'ok' : 'erro';
        header("Location: index.php?action=solicitacoes&resultado=$resultado");
        exit;
    }

    public function registrarEntrega()
    {
        $this->exigirLogin();
        $this->exigirPost();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            header('Location: index.php?action=solicitacoes');
            exit;
        }

        $ok = $this->solicitacaoModel->marcarComoAtendida($id);

        $resultado = $ok ? 'ok' : 'erro';
        header("Location: index.php?action=solicitacoes&resultado=$resultado");
        exit;
    }
}

?>