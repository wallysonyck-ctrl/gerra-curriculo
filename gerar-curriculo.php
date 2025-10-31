
<?php
// Recebe os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];
$formacoes = $_POST['formacao'];
$experiencias = $_POST['experiencia'];
$habilidades = $_POST['habilidades'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Currículo de <?php echo htmlspecialchars($nome); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1><?php echo htmlspecialchars($nome); ?></h1>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($telefone); ?></p>
    <p><strong>Endereço:</strong> <?php echo htmlspecialchars($endereco); ?></p>

    <h2>Formação</h2>
    <ul>
        <?php foreach ($formacoes as $f) {
            echo "<li>" . htmlspecialchars($f) . "</li>";
        } ?>
    </ul>

    <h2>Experiência Profissional</h2>
    <ul>
        <?php foreach ($experiencias as $e) {
            echo "<li>" . htmlspecialchars($e) . "</li>";
        } ?>
    </ul>

    <h2>Habilidades</h2>
    <p><?php echo nl2br(htmlspecialchars($habilidades)); ?></p>
</div>
</body>
</html>
