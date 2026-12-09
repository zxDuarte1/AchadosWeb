<?php
require_once __DIR__ . '/../model/objeto.php';
class ObjetoController
{
    private $objetoModel;

    public function __construct()
    {
        $this->objetoModel = new Objeto();
    }

    public function cadastroObjeto()
    {
        if (
            !isset(
            $_POST['nome'],
            $_POST['categoria'],
            $_POST['local'],
            $_POST['dataEncontrado'],
            $_POST['descricao'],
            $_SESSION['id']
        )
        ) {
            header('Location: index.php?action=dashboard');
            exit;
        }

        $nome = trim($_POST['nome']);
        $categoria = trim($_POST['categoria']);
        $local = trim($_POST['local']);
        $dataEncontrado = trim($_POST['dataEncontrado']);
        $descricao = trim($_POST['descricao']);
        $foto = $_FILES['foto'] ?? null;
        $id_funcionario = $_SESSION['id'];

        if ($nome === '' || $categoria === '' || $local === '' || $dataEncontrado === '' || $descricao === '') {
            $erro = "Preencha todos os campos!";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        }

        if (mb_strlen($nome) > 100 || mb_strlen($descricao) > 500|| mb_strlen($local) > 100 ) {
            $erro = "Limite de caracteres atingido! Nome e local(100), Descrição(500)";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        }
        $categoriasPermitidas = ['Material', 'Eletrônicos', 'Acessórios', 'Outro'];

        if (!in_array($categoria, $categoriasPermitidas, true)) {
            $erro = "Categoria inválida.";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        }
        $data = DateTime::createFromFormat('!Y-m-d', $dataEncontrado);

        if (!$data || $data->format('Y-m-d') !== $dataEncontrado) {
            $erro = "Data inválida.";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        } elseif ($data > new DateTime('today')) {
            $erro = "Data não pode ser futura.";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        }

        if ($foto !== null && $foto['error'] !== UPLOAD_ERR_NO_FILE) {

            if ($foto['error'] !== UPLOAD_ERR_OK || $foto['size'] > 1048576) {
                $erro = "Erro ao enviar a foto Ou A foto deve ter no máximo 1 MB.";
                include __DIR__ . '/../view/private/dashboard.php';
                return;
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $tipo = $finfo->file($foto['tmp_name']);

                $tiposPermitidos = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!in_array($tipo, $tiposPermitidos, true)) {
                    $erro = "Formato de imagem não permitido.";
                    include __DIR__ . '/../view/private/dashboard.php';
                    return;
                }
            }

        }

        $objeto = $this->objetoModel->criarObjeto($nome, $descricao, $categoria, $local, $dataEncontrado, $foto, 'disponivel', $id_funcionario);
        header("Location: index.php?action=dashboard");
        exit;

    }
}
?>