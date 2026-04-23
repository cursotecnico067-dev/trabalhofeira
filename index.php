<?php
include "conexao.php";

$qr = null;
$codigo = null;

/* =========================
   EXCLUIR ALUNO (AQUI MESMO)
========================= */
if (isset($_GET['excluir'])) {

    $id = $_GET['excluir'];

    $stmt = $conn->prepare("DELETE FROM alunos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}

/* =========================
   CADASTRO
========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];

    $turma = "1A";

    $codigo = uniqid("user_");

    $sql = "INSERT INTO alunos (nome, turma, codigo_qr) 
            VALUES ('$nome', '$turma', '$codigo')";

    if (!$conn->query($sql)) {
        die("ERRO NO BANCO: " . $conn->error);
    }

    $link = "http://192.168.5.108/trabalhofeira_teste/presenca.php?codigo=" . $codigo;

    $qr = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($link);
}

/* =========================
   LISTA
========================= */
$result = $conn->query("SELECT * FROM alunos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Presença QR</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>

<body>

<header>
    <h1>Sistema de Chamada Qrcall</h1>
</header>

<main class="container">

    <section class="form">

        <h2>Cadastro</h2>

        <form method="POST">
            <input type="text" name="nome" placeholder="Digite seu nome" required>
            <input type="email" name="email" placeholder="Digite seu email" required>
            <button type="submit">Gerar QR Code</button>
        </form>

    </section>

    <?php if ($qr) { ?>

        <section class="qr">

            <h2>Seu QR Code</h2>

            <img src="<?= $qr ?>" alt="QR Code">

            <p>Use este código para presença</p>

            <div class="simulacao">
                 Código gerado:
                <br>
                <code><?= $codigo ?></code>
            </div>

        </section>

    <?php } ?>

</main>

<section class="lista">

    <h2>Usuários cadastrados</h2>

    <?php while($user = $result->fetch_assoc()) { ?>

        <div class="card">
            <h3><?= $user["nome"] ?></h3>
            <p><?= $user["turma"] ?></p>
            <small><?= $user["codigo_qr"] ?></small>

            <!-- BOTÃO EXCLUIR (MESMO ARQUIVO) -->
            <form method="GET" onsubmit="return confirm('Tem certeza que deseja excluir este aluno?');">
                <input type="hidden" name="excluir" value="<?= $user["id"] ?>">
                <button type="submit" style="margin-top:10px; background:red; color:white; border:none; padding:5px 10px; cursor:pointer;">
                    Excluir
                </button>
            </form>

        </div>

    <?php } ?>

</section>

</body>
</html>