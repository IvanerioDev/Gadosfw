<?php
include('auth_check.php');
include('../includes/db_connect.php');

$pasto_selecionado = isset($_GET['pasto']) ? $_GET['pasto'] : 'djambeca';
$sql = "SELECT * FROM bois WHERE pasto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $pasto_selecionado);
$stmt->execute();
$result = $stmt->get_result();

// Função para renderizar os cards, seja via AJAX ou na carga inicial da página
function renderizarCards($result) {
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="card cattle-card">';
            echo '<img src="../' . htmlspecialchars($row['imagem'] ?? 'images/placeholder.jpg') . '" alt="' . htmlspecialchars($row['nome']) . '">';
            echo '<div class="card-content">';
            echo '<h4>' . htmlspecialchars($row['nome']) . '</h4>';
            echo '<p><strong>Tipo:</strong> ' . htmlspecialchars(ucfirst($row['tipo'])) . '</p>';
            echo '<p><strong>Cor:</strong> ' . htmlspecialchars(ucfirst($row['cor'])) . '</p>';
            echo '<p><strong>Pasto:</strong> ' . htmlspecialchars(ucfirst($row['pasto'])) . '</p>';
            echo '<p><strong>Estado:</strong> ' . htmlspecialchars(ucfirst($row['estado'])) . '</p>';
            if ($row['tipo'] == 'cria' && !empty($row['nome_mae'])) {
                echo '<p><strong>Mãe:</strong> ' . htmlspecialchars($row['nome_mae']) . '</p>';
            }
            if ($row['estado'] == 'trocado' && !empty($row['detalhe_troca'])) {
                echo '<p><strong>Detalhes da Troca:</strong> ' . htmlspecialchars($row['detalhe_troca']) . '</p>';
            }
            if (!empty($row['observacao'])) {
                echo '<p><strong>Obs:</strong> ' . htmlspecialchars($row['observacao']) . '</p>';
            }
            // Adicionado um contêiner para alinhar os botões
            echo '<div class="btn-group-card">';
            echo '<a href="editar_gado.php?id=' . $row['id'] . '" class="btn btn-small btn-edit">Editar</a>';
            echo '<a href="excluir_gado.php?id=' . $row['id'] . '" class="btn btn-small btn-delete" onclick="return confirm(\'Tem certeza que deseja excluir este boi?\');">Excluir</a>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>Nenhum boi encontrado neste pasto.</p>';
    }
}

// Se a requisição for AJAX, retorna apenas o HTML da listagem
if (isset($_GET['ajax']) && $_GET['ajax'] == 'true') {
    renderizarCards($result);
    $stmt->close();
    $conn->close();
    exit();
}
?>

<h3>Gerenciar Gado</h3>
<div class="pasto-selectors">
    <a href="#" onclick="loadBoisByPasto('djambeca')" class="btn <?php echo ($pasto_selecionado == 'djambeca') ? 'active-pasto' : ''; ?>">Djambeca</a>
    <a href="#" onclick="loadBoisByPasto('quine')" class="btn <?php echo ($pasto_selecionado == 'quine') ? 'active-pasto' : ''; ?>">Quine</a>
    <a href="#" onclick="loadBoisByPasto('kalute')" class="btn <?php echo ($pasto_selecionado == 'kalute') ? 'active-pasto' : ''; ?>">Kalute</a>
</div>

<div class="card-grid cattle-list-grid" id="bois-listagem">
    <?php renderizarCards($result); ?>
</div>

<style>
.pasto-selectors {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}
.pasto-selectors .btn {
    padding: 10px 20px;
    background-color: #f0f0f0;
    color: #333;
    border: 1px solid #ccc;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
}
.pasto-selectors .btn:hover {
    background-color: #e0e0e0;
}
.pasto-selectors .btn.active-pasto {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}
/* Alinhamento dos botões nos cards */
.btn-group-card {
    display: flex;
    justify-content: space-around; /* Distribuir o espaço entre os botões */
    align-items: center;
    margin-top: auto; /* Empurra o grupo de botões para o fundo do card */
    padding-top: 1rem;
    border-top: 1px solid #eee;
}
.btn-group {
    display: flex;
    gap: 0.5rem;
    margin-top: 0.5rem;
    justify-content: center;
}
.btn-small {
    padding: 0.4rem 0.6rem;
    font-size: 0.7rem;
    width: auto;
}
.btn-edit {
    background-color: var(--primary-color);
}
.btn-delete {
    background-color: #dc3545;
}
.btn-edit:hover {
    background-color: var(--primary-dark);
}
.btn-delete:hover {
    background-color: #c82333;
}
.cattle-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
}
.cattle-card p {
  font-size: 0.85rem;
  color: var(--secondary-color);
  margin-top: 0;
  margin-bottom: 0.2rem;
}
.cattle-card p strong {
  color: var(--text-color);
  min-width: 50px;
  display: inline-block;
}
</style>
<script>
    function loadBoisByPasto(pasto) {
        // Remove a classe 'active-pasto' de todos os botões e adiciona ao clicado
        document.querySelectorAll('.pasto-selectors .btn').forEach(btn => btn.classList.remove('active-pasto'));
        event.target.classList.add('active-pasto');

        const xhr = new XMLHttpRequest();
        xhr.open('GET', `gerenciar_gado.php?pasto=${pasto}&ajax=true`, true);
        xhr.onload = function() {
            if (this.status === 200) {
                document.getElementById('bois-listagem').innerHTML = this.responseText;
            }
        };
        xhr.send();
    }
</script>
