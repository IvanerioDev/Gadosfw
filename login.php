<?php
session_start();
include('includes/db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT id, senha, tipo FROM usuarios WHERE usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_senha, $tipo);
        $stmt->fetch();

        if (password_verify($senha, $hashed_senha)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['tipo'] = $tipo;
            if ($tipo == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Palavra-passe incorreta.";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Usuário não encontrado.";
        header("Location: index.php");
        exit();
    }
    $stmt->close();
    $conn->close();
}
?>