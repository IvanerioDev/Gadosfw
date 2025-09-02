<?php
include('auth_check.php');
include('../includes/db_connect.php');

$cadastro_sucesso = false;
$erro_mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $cor = $_POST['cor'];
    $pasto = $_POST['pasto'];
    $tipo = $_POST['tipo'];
    $estado = $_POST['estado'];
    $observacao = $_POST['observacao'] ?? null;
    $nome_mae = ($tipo == 'cria') ? $_POST['nome_mae'] : null;
    $detalhe_troca = ($estado == 'trocado') ? $_POST['detalhe_troca'] : null;
    $imagem_path = null;

    // Processamento da imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $imagem_name = uniqid() . '_' . basename($_FILES['imagem']['name']);
        $imagem_path = $upload_dir . $imagem_name;
        
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], '../' . $imagem_path)) {
            // Imagem movida com sucesso
        } else {
            $erro_mensagem = "Erro ao mover a imagem.";
        }
    }

    if (empty($erro_mensagem)) {
        $sql = "INSERT INTO bois (nome, cor, pasto, tipo, nome_mae, estado, detalhe_troca, observacao, imagem) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssss", $nome, $cor, $pasto, $tipo, $nome_mae, $estado, $detalhe_troca, $observacao, $imagem_path);

        if ($stmt->execute()) {
            $cadastro_sucesso = true;
        } else {
            $erro_mensagem = "Erro ao cadastrar boi: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<h3>Cadastro de Gado</h3>

<form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
    </div>
    <div class="form-group">
        <label for="cor">Cor:</label>
        <input type="text" id="cor" name="cor" required>
    </div>
    <div class="form-group">
        <label for="pasto">Pasto:</label>
        <select id="pasto" name="pasto" required>
            <option value="kalute">Kalute</option>
            <option value="quine">Quine</option>
            <option value="djambeca">Djambeca</option>
        </select>
    </div>
    <div class="form-group">
        <label for="tipo">Tipo:</label>
        <select id="tipo" name="tipo" required onchange="toggleFields()">
            <option value="cria">Cria</option>
            <option value="garrote">Garrote</option>
            <option value="macho">Macho</option>
            <option value="touro">Touro</option>
            <option value="nema">Nema</option>
            <option value="vaca">Vaca</option>
        </select>
    </div>
    <div class="form-group" id="nomeMae-field" style="display:none;">
        <label for="nome_mae">Nome da Mãe:</label>
        <input type="text" id="nome_mae" name="nome_mae">
    </div>
    <div class="form-group">
        <label for="estado">Estado:</label>
        <select id="estado" name="estado" required onchange="toggleFields()">
            <option value="vivo">Vivo</option>
            <option value="morto">Morto</option>
            <option value="trocado">Trocado</option>
            <option value="vendido">Vendido</option>
        </select>
    </div>
    <div class="form-group" id="troca-field" style="display:none;">
        <label for="detalhe_troca">Detalhes da Troca:</label>
        <textarea id="detalhe_troca" name="detalhe_troca"></textarea>
    </div>
    <div class="form-group">
        <label for="imagem">Imagem do Boi:</label>
        <input type="file" id="imagem" name="imagem">
    </div>
    <div class="form-group">
        <label for="observacao">Observação:</label>
        <textarea id="observacao" name="observacao"></textarea>
    </div>
    <button type="submit" class="btn">Cadastrar</button>
</form>

<?php if ($cadastro_sucesso): ?>
    <script>
        alert('Boi cadastrado com sucesso!');
        window.location.href = 'dashboard.php?page=cadastro';
    </script>
<?php endif; ?>

<?php if (!empty($erro_mensagem)): ?>
    <script>
        alert('<?php echo htmlspecialchars($erro_mensagem); ?>');
    </script>
<?php endif; ?>

<script>
function toggleFields() {
    const tipo = document.getElementById('tipo').value;
    const estado = document.getElementById('estado').value;

    document.getElementById('nomeMae-field').style.display = (tipo === 'cria') ? 'block' : 'none';
    document.getElementById('troca-field').style.display = (estado === 'trocado') ? 'block' : 'none';
}
document.addEventListener('DOMContentLoaded', toggleFields);
</script>
