<?php
// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta os dados do formulário
    $nome = $_POST["nome"];
    $matricula = $_POST["matricula"];
    $nota1 = floatval($_POST["nota1"]);
    $nota2 = floatval($_POST["nota2"]);

    // Calcula a média
    $media = ($nota1 + $nota2) / 2;

    // Determina o status do aluno
    if ($media >= 7) {
        $status = "Aprovado";
    } elseif ($media >= 4) {
        $status = "Prova Final";
    } else {
        $status = "Reprovado";
    }
} else {
    // Redireciona de volta se o acesso não foi via POST
    header("Location: formulario.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Resultado do Aluno</h2>
    <p><strong>Nome:</strong> <?= htmlspecialchars($nome) ?></p>
    <p><strong>Matrícula:</strong> <?= htmlspecialchars($matricula) ?></p>
    <p><strong>Média:</strong> <?= number_format($media, 2) ?></p>
    <p><strong>Status:</strong> <?= $status ?></p>

    <br>
    <a href="formulario.html">Voltar ao Formulário</a>
</body>
</html>
