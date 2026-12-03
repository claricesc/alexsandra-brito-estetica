<?php
$pageTitle = 'Consultar agendamento';
require __DIR__ . '/includes/header.php';
$erro = $_GET['erro'] ?? '';
?>
<section class="page-hero compact"><div class="container"><span class="eyebrow">ACOMPANHE SEU ATENDIMENTO</span><h1>Consultar <em>agendamento.</em></h1><p>Informe seus dados para localizar seus agendamentos.</p></div></section>
<section class="section"><div class="container lookup-wrap">
    <form class="form-card lookup-card" action="resultado.php" method="post">
        <div class="lookup-icon">⌕</div><h2>Localizar agendamentos</h2>
        <p>Por segurança, informe o CPF e o e-mail utilizados no cadastro.</p>
        <?php if ($erro): ?><div class="alert alert-error"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
        <div class="field"><label for="cpf">CPF</label><input id="cpf" name="cpf" required maxlength="14" inputmode="numeric" placeholder="000.000.000-00"></div>
        <div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" required maxlength="150" placeholder="seuemail@exemplo.com"></div>
        <button class="btn btn-primary btn-full" type="submit">Consultar <span>→</span></button>
    </form>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
