<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "exemplo";
$conexao = new PDO("mysql:host=$servidor;dbname=$banco;charset=utf8mb4", $usuario, $senha);
$comando = "SELECT nome, idade FROM dados";
$stm = $conexao->prepare($comando);
$stm->execute();
while ($resultado = $stm->fetch(PDO::FETCH_ASSOC)) {
    echo htmlspecialchars($resultado['nome']) . " - " . $resultado['idade'] . " anos<br>";
}
$conexao = null;
?>
<br><a href="cadastro.php">Voltar</a>
