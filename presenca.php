<?php
$conn = new mysqli("localhost", "root", "", "chamada");

if ($conn->connect_error) {
    die("Erro na conexão");
}

$mensagem = "";

// pega o código vindo do QR
$codigo = $_GET['codigo'] ?? null;

if ($codigo) {

    // ATUALIZA USANDO A COLUNA CERTA DO TEU SISTEMA (codigo_qr)
    $stmt = $conn->prepare("UPDATE alunos SET presenca = 1 WHERE codigo_qr = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $mensagem = "Presença confirmada!";
    } else {
        $mensagem = "Código inválido!";
    }

} else {
    $mensagem = "Código não enviado";
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Presença</title>
</head>

<body style="font-family: Arial; background-color: rgb(55, 109, 167); text-align: center;">

    <div style="
        background-color: white;
        width: 500px;
        margin: 250px auto;
        padding: 20px;
        border-radius: 20px;
        background-color: rgb(0, 0, 0);
    ">
      <h1 style="color: white;"><?php echo $mensagem; ?></h1>
    </div>

</body>
</html>