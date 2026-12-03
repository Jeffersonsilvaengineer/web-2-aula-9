<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $banco = "site";
    $conexao = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha);
    $n = $_POST['nome'];
    $e = $_POST['email'];
    $comando = "SELECT nome FROM usuarios WHERE nome = ? AND email = ?";
    $stm = $conexao->prepare($comando);
    $stm->execute([$n, $e]);
    $resultado = $stm->fetch(PDO::FETCH_ASSOC);
    if ($resultado) {
        $_SESSION['nome'] = $resultado['nome'];
        echo "Login realizado!";
    } else {
        unset($_SESSION['nome']);
        echo "Nome ou e-mail incorreto!";
    }
    $conexao = null;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<form action="login.php" method="post">
    Nome: <input type="text" name="nome" required><br><br>
    E-mail: <input type="email" name="email" required><br><br>
    <input type="submit" value="Entrar">
</form>
<p><a href="pagina.php">Acessar página do usuário</a></p>
<p><a href="cadastro.php">Cadastro</a></p>
</body>
</html>
