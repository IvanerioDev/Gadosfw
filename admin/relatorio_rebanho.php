<?php
// Inclui o arquivo de verificação de autenticação e a conexão com o banco de dados
include('auth_check.php');
include('../includes/db_connect.php');

// Inclui a biblioteca FPDF para gerar PDFs
// O caminho é relativo a este arquivo, então '..' para voltar para a raiz
require('../fpdf/fpdf.php');

// Consulta SQL para buscar os dados dos bois, ordenados por pasto e nome
$sql = "SELECT nome, cor, pasto, tipo, estado FROM bois ORDER BY pasto, nome";
$result = $conn->query($sql);

// Cria uma nova instância do FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Relatório do Rebanho'), 0, 1, 'C'); // Título do relatório com suporte a acentos
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, utf8_decode('Gerado em: ') . date('d/m/Y H:i:s'), 0, 1, 'C'); // Data e hora de geração
$pdf->Ln(10);

// Configura o cabeçalho da tabela
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(40, 8, 'Nome', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Cor', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Pasto', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Tipo', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Estado', 1, 1, 'C', true);

// Preenche a tabela com os dados do banco de dados
$pdf->SetFont('Arial', '', 10);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pdf->Cell(40, 8, utf8_decode($row['nome']), 1, 0);
        $pdf->Cell(30, 8, utf8_decode($row['cor']), 1, 0);
        $pdf->Cell(30, 8, utf8_decode(ucfirst($row['pasto'])), 1, 0);
        $pdf->Cell(30, 8, utf8_decode(ucfirst($row['tipo'])), 1, 0);
        $pdf->Cell(30, 8, utf8_decode(ucfirst($row['estado'])), 1, 1);
    }
} else {
    // Se não houver dados
    $pdf->Cell(0, 8, utf8_decode('Nenhum boi encontrado no rebanho.'), 1, 1, 'C');
}

// Envia o PDF para o navegador
$pdf->Output('I', 'relatorio_rebanho.pdf');
$conn->close();
?>
