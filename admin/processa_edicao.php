<?php
include('auth_check.php');
include('../includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $cor = $_POST['cor'];
    $pasto = $_POST['pasto'];
    $tipo = $_POST['tipo'];
    $estado = $_POST['estado'];
    $detalhe_troca = ($estado == 'trocado') ? $_POST['detalhe_troca'] : NULL;
    $nome_mae = ($tipo == 'cria') ? $_POST['nome_mae'] : NULL;
    $observacao = $_POST['observacao'];

    $imagem_path = NULL;
    // Lógica para upload de nova imagem, se houver
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $target_dir = "../uploads/";
        $imagem_name = uniqid() . '_' . basename($_FILES["imagem"]["name"]);
        $target_file = $target_dir . $imagem_name;
        
        if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $target_file)) {
            $imagem_path = "uploads/" . $imagem_name;
        }
    }

    // Prepara a query de atualização
    if ($imagem_path) {
        $sql = "UPDATE bois SET nome=?, cor=?, pasto=?, tipo=?, imagem=?, estado=?, detalhe_troca=?, nome_mae=?, observacao=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssssi", $nome, $cor, $pasto, $tipo, $imagem_path, $estado, $detalhe_troca, $nome_mae, $observacao, $id);
    } else {
        $sql = "UPDATE bois SET nome=?, cor=?, pasto=?, tipo=?, estado=?, detalhe_troca=?, nome_mae=?, observacao=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssi", $nome, $cor, $pasto, $tipo, $estado, $detalhe_troca, $nome_mae, $observacao, $id);
    }
    
    if ($stmt->execute()) {
        header("Location: dashboard.php?page=gerenciar&msg=edit_success");
    } else {
        echo "Erro ao atualizar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>