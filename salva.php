<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "site";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $n = $_POST['nome'];
    $e = $_POST['email'];
    $s = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $comando = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $stm = $conexao->prepare($comando);
    if ($stm->execute([$n, $e, $s])) {
        echo "Dados salvos!";
    } else {
        echo "Erro ao salvar dados!";
    }
}
$conexao = null;
?>
<br><a href="cadastro.php">Voltar</a>
<br><a href="login.php">Ir para o login</a>
