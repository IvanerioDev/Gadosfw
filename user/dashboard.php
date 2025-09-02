<?php
include('auth_check.php');
include('../includes/db_connect.php');

// Obtém as estatísticas gerais do rebanho, independentemente do pasto
$total_vivos = $conn->query("SELECT COUNT(*) FROM bois WHERE estado = 'vivo'")->fetch_row()[0];
$total_mortos = $conn->query("SELECT COUNT(*) FROM bois WHERE estado = 'morto'")->fetch_row()[0];
$total_trocados = $conn->query("SELECT COUNT(*) FROM bois WHERE estado = 'trocado'")->fetch_row()[0];
$total_vendidos = $conn->query("SELECT COUNT(*) FROM bois WHERE estado = 'vendido'")->fetch_row()[0];

// Verifica se um pasto foi selecionado. Se não, a variável fica nula.
$pasto_selecionado = isset($_GET['pasto']) ? $_GET['pasto'] : null;
$tipo_selecionado = isset($_GET['tipo']) ? $_GET['tipo'] : null;

// Inicializa as variáveis para os resultados das consultas
$bois_do_pasto = null;
$tipos_do_pasto = null;
$bois_do_tipo = null;

if ($pasto_selecionado) {
    // Consulta para contar o número de bois por tipo no pasto selecionado
    $sql_tipos = "SELECT tipo, COUNT(*) AS total FROM bois WHERE pasto = ? GROUP BY tipo";
    $stmt_tipos = $conn->prepare($sql_tipos);
    $stmt_tipos->bind_param("s", $pasto_selecionado);
    $stmt_tipos->execute();
    $tipos_do_pasto = $stmt_tipos->get_result();

    // Se um tipo de gado foi selecionado, busca apenas os bois daquele tipo
    if ($tipo_selecionado) {
        $sql = "SELECT * FROM bois WHERE pasto = ? AND tipo = ? ORDER BY nome ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $pasto_selecionado, $tipo_selecionado);
        $stmt->execute();
        $bois_do_tipo = $stmt->get_result();
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard NandoWalterUser</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="dashboard-container">
    <div class="sidebar">
        <div>
            <h2>BEM VINDO</h2>
            <ul id="pasto-list">
                <li><a href="dashboard.php" class="<?php echo ($pasto_selecionado == null) ? 'active' : ''; ?>">Visão Geral</a></li>
                <li><a href="dashboard.php?pasto=djambeca" class="<?php echo ($pasto_selecionado == 'djambeca') ? 'active' : ''; ?>">Djambeca</a></li>
                <li><a href="dashboard.php?pasto=quine" class="<?php echo ($pasto_selecionado == 'quine') ? 'active' : ''; ?>">Quine</a></li>
                <li><a href="dashboard.php?pasto=kalute" class="<?php echo ($pasto_selecionado == 'kalute') ? 'active' : ''; ?>">Kalute</a></li>
            </ul>
        </div>
        <a href="../logout.php" class="btn">Sair</a>
    </div>
    <div class="main-content">
        <h1>Fazenda Fernando Walter!</h1>
        
        <?php if (!$pasto_selecionado): ?>
            <h2>Visão Geral do Rebanho</h2>
            <div class="card-grid stats-grid">
                <div class="card stats-card">
                    <div class="card-content">
                        <h4>Total de Vivos</h4>
                        <p class="h1"><?php echo $total_vivos; ?></p>
                    </div>
                </div>
                <div class="card stats-card">
                    <div class="card-content">
                        <h4>Total de Mortos</h4>
                        <p class="h1"><?php echo $total_mortos; ?></p>
                    </div>
                </div>
                <div class="card stats-card">
                    <div class="card-content">
                        <h4>Total de Trocados</h4>
                        <p class="h1"><?php echo $total_trocados; ?></p>
                    </div>
                </div>
                <div class="card stats-card">
                    <div class="card-content">
                        <h4>Total de Vendidos</h4>
                        <p class="h1"><?php echo $total_vendidos; ?></p>
                    </div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 2rem;">
                <a href="relatorio.php" class="btn">Gerar Relatório PDF</a>
            </div>
        <?php endif; ?>

        <?php if ($pasto_selecionado && !$tipo_selecionado): ?>
            <h3 style="margin-top: 2rem;">Balanço pasto <?php echo ucfirst($pasto_selecionado); ?></h3>
            <div class="card-grid type-count-grid">
                <?php if ($tipos_do_pasto->num_rows > 0): ?>
                    <?php while($tipo = $tipos_do_pasto->fetch_assoc()): ?>
                        <a href="?pasto=<?php echo htmlspecialchars($pasto_selecionado); ?>&tipo=<?php echo htmlspecialchars($tipo['tipo']); ?>" class="card stats-card link-card">
                            <div class="card-content">
                                <h4><?php echo htmlspecialchars(ucfirst($tipo['tipo'])); ?></h4>
                                <p class="h1"><?php echo htmlspecialchars($tipo['total']); ?></p>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhum tipo de gado encontrado neste pasto.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($tipo_selecionado): ?>
            <div class="back-link-container">
                <a href="?pasto=<?php echo htmlspecialchars($pasto_selecionado); ?>" class="btn">← Voltar para o Balanço</a>
            </div>
            <h3 style="margin-top: 2rem;">Rebanho - <?php echo ucfirst($tipo_selecionado); ?> do pasto <?php echo ucfirst($pasto_selecionado); ?></h3>
            <div class="card-grid cattle-list-grid">
                <?php if ($bois_do_tipo->num_rows > 0): ?>
                    <?php while($row = $bois_do_tipo->fetch_assoc()): ?>
                        <div class="card cattle-card">
                            <img src="../<?php echo htmlspecialchars($row['imagem'] ?? 'images/placeholder.jpg'); ?>" alt="Imagem de <?php echo htmlspecialchars($row['nome']); ?>">
                            <div class="card-content">
                                <h4><?php echo htmlspecialchars($row['nome']); ?></h4>
                                <p>Cor: <?php echo htmlspecialchars(ucfirst($row['cor'])); ?></p>
                                <p>Pasto: <?php echo htmlspecialchars(ucfirst($row['pasto'])); ?></p>
                                <p>Tipo: <?php echo htmlspecialchars(ucfirst($row['tipo'])); ?></p>
                                <p>Estado: <?php echo htmlspecialchars(ucfirst($row['estado'])); ?></p>
                                <?php if (!empty($row['nome_mae'])): ?>
                                    <p>Nome da Mãe: <?php echo htmlspecialchars(ucfirst($row['nome_mae'])); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($row['observacao'])): ?>
                                    <p>Observação: <?php echo htmlspecialchars($row['observacao']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($row['detalhe_troca'])): ?>
                                    <p>Detalhes da Troca: <?php echo htmlspecialchars($row['detalhe_troca']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhum boi do tipo <?php echo htmlspecialchars($tipo_selecionado); ?> encontrado neste pasto.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>