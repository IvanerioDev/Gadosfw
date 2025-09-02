<?php
include('auth_check.php');
include('../includes/db_connect.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // Apaga a imagem associada antes de excluir o registo
    $sql_imagem = "SELECT imagem FROM bois WHERE id = ?";
    $stmt_imagem = $conn->prepare($sql_imagem);
    $stmt_imagem->bind_param("i", $id);
    $stmt_imagem->execute();
    $result_imagem = $stmt_imagem->get_result();
    $row = $result_imagem->fetch_assoc();
    if ($row && !empty($row['imagem'])) {
        $file_path = "../" . $row['imagem'];
        if (file_exists($file_path)) {
            unlink($file_path); // Apaga o ficheiro
        }
    }
    $stmt_imagem->close();

    $sql = "DELETE FROM bois WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php?page=gerenciar&msg=delete_success");
    } else {
        echo "Erro ao excluir: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: dashboard.php?page=gerenciar");
}
exit();
?>