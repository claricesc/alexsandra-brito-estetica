<?php
require __DIR__ . '/config/database.php';
$pageTitle = 'Agendar';
$servicos = $pdo->query("SELECT id_servico, nome_servico FROM servico WHERE ativo=1 ORDER BY nome_servico")->fetchAll();
$selected = filter_input(INPUT_GET, 'servico', FILTER_VALIDATE_INT) ?: '';
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero compact"><div class="container"><span class="eyebrow">RESERVE SEU MOMENTO</span><h1>Faça seu <em>agendamento.</em></h1><p>Preencha os dados abaixo para solicitar seu horário.</p></div></section>
<section class="section form-section"><div class="container form-layout">
    <div class="form-aside"><span class="aside-icon">✧</span><h2>Um cuidado de cada vez.</h2><p>Escolha o procedimento, informe seus dados e selecione a data e o horário desejados.</p><p class="small-note">O agendamento ficará registrado para consulta nesta página.</p></div>
    <form class="form-card" action="salvar_agendamento.php" method="post">
        <h2>Seus dados</h2>
        <div class="field"><label for="nome">Nome completo *</label><input id="nome" name="nome" required maxlength="120" autocomplete="name"></div>
        <div class="field-row">
            <div class="field"><label for="cpf">CPF *</label><input id="cpf" name="cpf" required inputmode="numeric" maxlength="14" placeholder="000.000.000-00"></div>
            <div class="field"><label for="telefone">Telefone *</label><input id="telefone" name="telefone" required inputmode="tel" maxlength="20" placeholder="(00) 00000-0000"></div>
        </div>
        <div class="field"><label for="email">E-mail *</label><input id="email" type="email" name="email" required maxlength="150" autocomplete="email"></div>
        <hr>
        <h2>Seu atendimento</h2>
        <div class="field"><label for="servico">Procedimento *</label><select id="servico" name="id_servico" required><option value="">Selecione um serviço</option><?php foreach ($servicos as $s): ?><option value="<?= (int)$s['id_servico'] ?>" <?= (string)$selected === (string)$s['id_servico'] ? 'selected' : '' ?>><?= htmlspecialchars($s['nome_servico']) ?></option><?php endforeach; ?></select></div>
        <div class="field-row">
            <div class="field"><label for="data">Data desejada *</label><input id="data" type="date" name="data_agendamento" min="<?= date('Y-m-d') ?>" required></div>
            <div class="field"><label for="horario">Horário desejado *</label><select id="horario" name="horario" required><option value="">Selecione</option><?php foreach (['09:00','10:00','11:00','13:00','14:00','15:00','16:00','17:00'] as $hora): ?><option value="<?= $hora ?>"><?= $hora ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="field"><label for="observacoes">Observações (opcional)</label><textarea id="observacoes" name="observacoes" rows="3" maxlength="500" placeholder="Conte se há alguma informação importante..."></textarea></div>
        <button class="btn btn-primary btn-full" type="submit">Confirmar agendamento <span>→</span></button>
        <p class="form-disclaimer">* Campos obrigatórios. O horário será registrado conforme disponibilidade do sistema.</p>
    </form>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
