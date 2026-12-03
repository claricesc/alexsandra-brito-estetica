<?php
require __DIR__ . '/config/database.php';
$cpf = preg_replace('/\D+/', '', $_POST['cpf'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
if (strlen($cpf) !== 11 || !$email) { header('Location: consultar.php?erro=' . urlencode('Informe CPF e e-mail válidos.')); exit; }
$stmt = $pdo->prepare("SELECT a.id_agendamento, a.data_agendamento, a.horario, a.status, a.observacoes, s.nome_servico, v.preco
                      FROM agendamento a JOIN cliente c ON c.id_cliente=a.id_cliente
                      JOIN servico s ON s.id_servico=a.id_servico JOIN valores v ON v.id_valor=a.id_valor
                      WHERE c.cpf=? AND c.email=? ORDER BY a.data_agendamento DESC, a.horario DESC");
$stmt->execute([$cpf, $email]);
$agendamentos = $stmt->fetchAll();
$pageTitle = 'Resultado da consulta';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact"><div class="container"><span class="eyebrow">SUA ÁREA DE CONSULTA</span><h1>Seus <em>agendamentos.</em></h1></div></section>
<section class="section"><div class="container">
    <?php if (!$agendamentos): ?><div class="empty-state"><h2>Nenhum agendamento encontrado</h2><p>Confira se o CPF e o e-mail foram informados corretamente.</p><a class="btn btn-primary" href="consultar.php">Tentar novamente</a></div>
    <?php else: ?><div class="appointments-list">
        <?php foreach ($agendamentos as $a): ?>
        <article class="appointment-card">
            <div class="appointment-top"><span class="status-pill"><?= htmlspecialchars($a['status']) ?></span><span class="appointment-id">Nº <?= (int)$a['id_agendamento'] ?></span></div>
            <h2><?= htmlspecialchars($a['nome_servico']) ?></h2>
            <div class="appointment-details"><span>Data: <strong><?= date('d/m/Y', strtotime($a['data_agendamento'])) ?></strong></span><span>Horário: <strong><?= substr($a['horario'], 0, 5) ?></strong></span><span>Valor: <strong>R$ <?= number_format((float)$a['preco'], 2, ',', '.') ?></strong></span></div>
            <?php if ($a['observacoes']): ?><p class="small-note">Observação: <?= htmlspecialchars($a['observacoes']) ?></p><?php endif; ?>
        </article>
        <?php endforeach; ?>
    </div><?php endif; ?>
    <p class="centered"><a class="text-link" href="index.php">Voltar ao início</a></p>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
