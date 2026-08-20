<?php
// Dados do banco de dados
$host = 'localhost';
$dbName = 'financas';
$dbUser = 'root';
$dbPassword = '';

// Conectando ao banco de dados
$pdo = new PDO(
    "mysql:host=$host;dbname=$dbName;charset=utf8mb4",
    $dbUser,
    $dbPassword
);

// Pega o ID enviado pela URL
$id = $_GET['id'];

// Busca o usuário pelo ID
$sql = "SELECT * FROM usuarios WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se o usuário existe
if (!$usuario) {
    echo "Usuário não encontrado.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuário</title>
</head>

<body>

    <h1>Formulário de Edição</h1>

    <form action="funcaoeditar.php" method="POST">

        <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

        <div>
            <label for="nome">Nome</label>
            <input 
                type="text" 
                name="nome" 
                id="nome" 
                value="<?= htmlspecialchars($usuario['nome']) ?>"
            >
        </div>

        <div>
            <label for="email">Email</label>
            <input 
                type="email" 
                name="email" 
                id="email" 
                value="<?= htmlspecialchars($usuario['email']) ?>"
            >
        </div>

        <div>
            <label for="senha">Senha</label>
            <input 
                type="text" 
                name="senha" 
                id="senha" 
                value="<?= htmlspecialchars($usuario['senha']) ?>"
            >
        </div>

        <div>
            <label for="nivel">Nível</label>

            <select name="nivel" id="nivel">

                <option 
                    value="admin"
                    <?= $usuario['nivel'] === 'admin' ? 'selected' : '' ?>
                >
                    Administrador
                </option>

                <option 
                    value="cliente"
                    <?= $usuario['nivel'] === 'cliente' ? 'selected' : '' ?>
                >
                    Cliente
                </option>

            </select>
        </div>

        <div>
            <label for="data-nascimento">Data de nascimento</label>

            <input 
                type="date" 
                name="data-nascimento" 
                id="data-nascimento" 
                value="<?= $usuario['data-nascimento'] ?? '' ?>"
            >
        </div>

        <button type="submit">Editar</button>

    </form>

    <br>

    <a href="dashboard.php">Voltar</a>

</body>
</html>