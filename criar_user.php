<?php
// Inclui o ficheiro de conexão à base de dados
include('includes/db_connect.php');

// Define as credenciais do novo utilizador
$usuario = 'teste';
$senha_pura = 'teste123';
$tipo = 'admin';

// Encripta a palavra-passe
$senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

// Prepara e executa a inserção na base de dados
$sql = "INSERT INTO usuarios (usuario, senha, tipo) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $usuario, $senha_hash, $tipo);

if ($stmt->execute()) {
    echo "Usuário 'teste' criado com sucesso. Senha: 'teste123'";
} else {
    echo "Erro ao criar usuário: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>