<?php
include('auth_check.php');
include('../includes/db_connect.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
    header("Location: dashboard.php?page=gerenciar");
    exit();
}

$sql = "SELECT * FROM bois WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$boi = $result->fetch_assoc();

if (!$boi) {
    echo "Boi não encontrado.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Boi</title>
    <!-- Inclui o estilo principal do seu projeto -->
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Estilos adicionais para melhorar a aparência do formulário de edição */
        .form-container {
            max-width: 600px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: var(--card-bg-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px var(--shadow-light);
        }

        .form-title {
            color: var(--primary-color);
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--secondary-color);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(44, 123, 229, 0.25);
            outline: none;
        }

        /* Estilo para a pré-visualização da imagem atual */
        .current-image {
            margin-top: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .current-image img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 5px var(--shadow-light);
        }

        /* O botão usa a classe existente 'btn' */
        .btn {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="form-container">
        <h3 class="form-title">Editar Boi: <?php echo htmlspecialchars($boi['nome']); ?></h3>
        <form action="processa_edicao.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $boi['id']; ?>">
            
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($boi['nome']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="cor">Cor:</label>
                <input type="text" id="cor" name="cor" value="<?php echo htmlspecialchars($boi['cor']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="pasto">Pasto:</label>
                <select id="pasto" name="pasto" required>
                    <option value="kalute" <?php echo ($boi['pasto'] == 'kalute') ? 'selected' : ''; ?>>Kalute</option>
                    <option value="quine" <?php echo ($boi['pasto'] == 'quine') ? 'selected' : ''; ?>>Quine</option>
                    <option value="djambeca" <?php echo ($boi['pasto'] == 'djambeca') ? 'selected' : ''; ?>>Djambeca</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="tipo">Tipo:</label>
                <select id="tipo" name="tipo" required onchange="toggleFields()">
                    <option value="cria" <?php echo ($boi['tipo'] == 'cria') ? 'selected' : ''; ?>>Cria</option>
                    <option value="garrote" <?php echo ($boi['tipo'] == 'garrote') ? 'selected' : ''; ?>>Garrote</option>
                    <option value="macho" <?php echo ($boi['tipo'] == 'macho') ? 'selected' : ''; ?>>Macho</option>
                    <option value="touro" <?php echo ($boi['tipo'] == 'touro') ? 'selected' : ''; ?>>Touro</option>
                    <option value="nema" <?php echo ($boi['tipo'] == 'nema') ? 'selected' : ''; ?>>Nema</option>
                    <option value="vaca" <?php echo ($boi['tipo'] == 'vaca') ? 'selected' : ''; ?>>Vaca</option>
                </select>
            </div>

            <div class="form-group" id="nomeMae-field" style="display: <?php echo ($boi['tipo'] == 'cria') ? 'block' : 'none'; ?>;">
                <label for="nome_mae">Nome da Mãe:</label>
                <input type="text" id="nome_mae" name="nome_mae" value="<?php echo htmlspecialchars($boi['nome_mae']); ?>">
            </div>
            
            <div class="form-group">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado" required onchange="toggleFields()">
                    <option value="vivo" <?php echo ($boi['estado'] == 'vivo') ? 'selected' : ''; ?>>Vivo</option>
                    <option value="morto" <?php echo ($boi['estado'] == 'morto') ? 'selected' : ''; ?>>Morto</option>
                    <option value="trocado" <?php echo ($boi['estado'] == 'trocado') ? 'selected' : ''; ?>>Trocado</option>
                    <option value="vendido" <?php echo ($boi['estado'] == 'vendido') ? 'selected' : ''; ?>>Vendido</option>
                </select>
            </div>
            
            <div class="form-group" id="troca-field" style="display: <?php echo ($boi['estado'] == 'trocado') ? 'block' : 'none'; ?>;">
                <label for="detalhe_troca">Detalhes da Troca:</label>
                <textarea id="detalhe_troca" name="detalhe_troca"><?php echo htmlspecialchars($boi['detalhe_troca']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="imagem">Nova Imagem (opcional):</label>
                <input type="file" id="imagem" name="imagem">
                <?php if ($boi['imagem']): ?>
                    <div class="current-image">
                        <p>Imagem atual:</p>
                        <img src="../<?php echo htmlspecialchars($boi['imagem']); ?>" alt="Imagem atual do boi">
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="observacao">Observação:</label>
                <textarea id="observacao" name="observacao"><?php echo htmlspecialchars($boi['observacao']); ?></textarea>
            </div>
            
            <button type="submit" class="btn">Atualizar</button>
        </form>
    </div>
    <script>
        function toggleFields() {
            const tipo = document.getElementById('tipo').value;
            const estado = document.getElementById('estado').value;

            document.getElementById('nomeMae-field').style.display = (tipo === 'cria') ? 'block' : 'none';
            document.getElementById('troca-field').style.display = (estado === 'trocado') ? 'block' : 'none';
        }
        document.addEventListener('DOMContentLoaded', toggleFields);
    </script>
</body>
</html>
