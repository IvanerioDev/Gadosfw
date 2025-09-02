<?php
include('auth_check.php');
include('../includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $cor = $_POST['cor'];
    $pasto = $_POST['pasto'];
    $tipo = $_POST['tipo'];
    $estado = $_POST['estado'];
    $detalhe_troca = ($_POST['estado'] == 'trocado') ? $_POST['detalhe_troca'] : NULL;
    $nome_mae = ($_POST['tipo'] == 'cria') ? $_POST['nome_mae'] : NULL;
    $observacao = $_POST['observacao'];

    $imagem_path = NULL;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $target_dir = "../uploads/";
        $imagem_name = uniqid() . '_' . basename($_FILES["imagem"]["name"]);
        $target_file = $target_dir . $imagem_name;
        
        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $target_file)) {
            $imagem_path = "uploads/" . $imagem_name;
        }
    }

    $sql = "INSERT INTO bois (nome, cor, pasto, tipo, imagem, estado, detalhe_troca, nome_mae, observacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $nome, $cor, $pasto, $tipo, $imagem_path, $estado, $detalhe_troca, $nome_mae, $observacao);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php?page=gerenciar&msg=success");
    } else {
        header("Location: dashboard.php?page=cadastro&msg=error");
    }

    $stmt->close();
    $conn->close();
}
?>