<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Serviços';
$stmt = $pdo->query("SELECT s.id_servico, s.nome_servico, s.descricao, s.duracao_minutos,
                            (SELECT v.preco FROM valores v WHERE v.id_servico=s.id_servico ORDER BY v.data_vigencia DESC, v.id_valor DESC LIMIT 1) AS preco
                     FROM servico s WHERE s.ativo=1 ORDER BY s.nome_servico");
$servicos = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow">NOSSOS PROCEDIMENTOS</span><h1>Serviços para <em>seu bem-estar.</em></h1><p>Conheça as opções disponíveis e escolha seu próximo momento de cuidado.</p></div></section>
<section class="section"><div class="container">
    <?php if (!$servicos): ?><div class="empty-state">Ainda não há serviços cadastrados. Em breve teremos novidades.</div><?php else: ?>
    <div class="service-list">
        <?php foreach ($servicos as $servico): ?>
        <article class="service-row">
            <div class="service-symbol">✧</div>
            <div class="service-info"><h2><?= htmlspecialchars($servico['nome_servico']) ?></h2><p><?= htmlspecialchars($servico['descricao'] ?? '') ?></p><span class="service-meta"><?= (int)$servico['duracao_minutos'] ?> minutos</span></div>
            <div class="service-price"><strong><?= $servico['preco'] !== null ? 'R$ ' . number_format((float)$servico['preco'], 2, ',', '.') : 'Consulte' ?></strong><a class="btn btn-outline" href="agendar.php?servico=<?= (int)$servico['id_servico'] ?>">Agendar</a></div>
        </article>
        <?php endforeach; ?>
    </div><?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
