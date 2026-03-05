<?php
require_once '../../config.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $sql = "INSERT INTO produtos (nome, descricao, preco) VALUES (:nome, :descricao, :preco)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            'nome' => $nome,
            'descricao'=> $descricao,
            'preco'=> $preco]);

        $mensagem = "Produto salvo com sucesso";
    } catch (PDOException $e) {
        $mensagem = "erro ao salvar o produto: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>produto cadastrado</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <div>
        <h1>produto cadastrado</h1>
        <p><?php echo $mensagem;?></p>
        <a href=""></a>
    </div>
</body>
</html>