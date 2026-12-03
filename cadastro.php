<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Cadastro</title></head>
<body>
<h2>Cadastro de usuário</h2>
<form action="salva.php" method="post">
    Nome: <input type="text" name="nome" required><br><br>
    E-mail: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <input type="submit" value="Cadastrar">
</form>
<p><a href="login.php">Login</a></p>
<p><a href="mostra.php">Mostrar nomes e idades</a></p>
</body>
</html>
