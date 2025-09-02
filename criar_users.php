<?php
// Inclui o ficheiro de conexão à base de dados
include('includes/db_connect.php');

// Array com os dados dos dois utilizadores
$users_to_create = [
    [
        'usuario' => 'admin',
        'senha_pura' => 'nandowalteradmin',
        'tipo' => 'admin'
    ],
    [
        'usuario' => 'usuario',
        'senha_pura' => 'nandowalter',
        'tipo' => 'usuario'
    ]
];

// Loop para criar cada utilizador no array
foreach ($users_to_create as $user) {
    // Encripta a palavra-passe
    $senha_hash = password_hash($user['senha_pura'], PASSWORD_DEFAULT);

    // Prepara e executa a inserção na base de dados
    $sql = "INSERT INTO usuarios (usuario, senha, tipo) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $user['usuario'], $senha_hash, $user['tipo']);

    if ($stmt->execute()) {
        echo "Usuário '{$user['usuario']}' criado com sucesso. Palavra-passe: '{$user['senha_pura']}'<br>";
    } else {
        echo "Erro ao criar usuário '{$user['usuario']}': " . $stmt->error . "<br>";
    }
}

$stmt->close();
$conn->close();
?>