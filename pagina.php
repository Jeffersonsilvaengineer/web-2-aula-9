<?php
session_start();
if (isset($_SESSION['nome'])) {
    echo "Bem-vindo, " . htmlspecialchars($_SESSION['nome']) . "!";
} else {
    echo "Você precisa acessar a página de login.";
}
?>
<br><a href="login.php">Ir para o login</a>
