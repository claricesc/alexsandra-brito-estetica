<?php
require __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("SELECT a.id_agendamento, a.data_agendamento, a.horario, a.status, c.nome, s.nome_servico, v.preco
                      FROM agendamento a JOIN cliente c ON c.id_cliente=a.id_cliente
                      JOIN servico s ON s.id_servico=a.id_servico JOIN valores v ON v.id_valor=a.id_valor
                      WHERE a.id_agendamento=?");
$stmt->execute([$id]);
$ag = $stmt->fetch();
if (!$ag) { header('Location: index.php'); exit; }
$pageTitle = 'Agendamento registrado';
require __DIR__ . '/includes/header.php';
?>
<section class="section success-section"><div class="success-card">
    <div class="success-icon">✓</div><span class="eyebrow">TUDO CERTO</span><h1>Agendamento <em>registrado!</em></h1>
    <p>Obrigada, <?= htmlspecialchars($ag['nome']) ?>. Seus dados foram registrados no sistema.</p>
    <div class="appointment-summary">
        <div><span>Procedimento</span><strong><?= htmlspecialchars($ag['nome_servico']) ?></strong></div>
        <div><span>Data</span><strong><?= date('d/m/Y', strtotime($ag['data_agendamento'])) ?></strong></div>
        <div><span>Horário</span><strong><?= substr($ag['horario'], 0, 5) ?></strong></div>
        <div><span>Valor registrado</span><strong>R$ <?= number_format((float)$ag['preco'], 2, ',', '.') ?></strong></div>
        <div><span>Status</span><strong><?= htmlspecialchars($ag['status']) ?></strong></div>
    </div>
    <p class="small-note">Guarde seu CPF e e-mail para consultar o agendamento posteriormente.</p>
    <a class="btn btn-primary btn-full" href="consultar.php">Consultar meus agendamentos</a>
    <a class="text-link centered" href="index.php">Voltar ao início</a>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
