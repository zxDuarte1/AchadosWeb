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

        if (mb_strlen($nome) > 100 || mb_strlen($descricao) > 500 || mb_strlen($local) > 100) {
            $erro = "Limite de caracteres atingido! Nome e local(100), Descrição(500)";
            include __DIR__ . '/../view/private/dashboard.php';
            return;
        }
        $categoriasPermitidas = ['Material', 'Eletrônicos', 'Acessórios', 'Outro'];

        if (!in_array($categoria, $categoriasPermitidas, true)) {
            $erro = "Categoria inválida.";
            include __DIR__ . '/../view/public/dashboard.php';
            return;
        }
        $data = DateTime::createFromFormat('!Y-m-d', $dataEncontrado);

        if (!$data || $data->format('Y-m-d') !== $dataEncontrado) {
            $erro = "Data inválida.";
            include __DIR__ . '/../view/public/dashboard.php';
            return;
        } elseif ($data > new DateTime('today')) {
            $erro = "Data não pode ser futura.";
            include __DIR__ . '/../view/public/dashboard.php';
            return;
        }

        $caminhoFoto = null;

        if ($foto !== null && $foto['error'] === UPLOAD_ERR_OK) {

            $pasta = __DIR__ . '/../view/assets/images/';

            $extensao = pathinfo($foto['name'], PATHINFO_EXTENSION);

            $nomeFoto = uniqid() . '.' . $extensao;

            move_uploaded_file($foto['tmp_name'], $pasta . $nomeFoto);

            $caminhoFoto = 'app/view/assets/images/' . $nomeFoto;
        }

        $objeto = $this->objetoModel->criarObjeto($nome, $categoria, $local, $dataEncontrado, $descricao, $caminhoFoto, 'Disponível', $id_funcionario);
        header("Location: index.php?action=dashboard");
        exit;

    }

    public function listarObjetos()
    {
        $objetos = $this->objetoModel->listarObjetos();

        include __DIR__ . '/../view/public/catalogo.php';
    }

    public function detalhesObjeto()
{
    if (!isset($_GET['id'])) {
        header('Location: index.php?action=catalogo');
        exit;
    }

    $id = (int) $_GET['id'];

    $objeto = $this->objetoModel->buscarPorId($id);

    if (!$objeto) {
        header('Location: index.php?action=catalogo');
        exit;
    }

    include __DIR__ . '/../view/public/detalhes.php';
}
}
?>