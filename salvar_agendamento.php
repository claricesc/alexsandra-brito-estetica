<?php
require __DIR__ . '/config/database.php';

function voltarComErro(string $mensagem): never {
    header('Location: agendar.php?erro=' . urlencode($mensagem));
    exit;
}
$nome = trim($_POST['nome'] ?? '');
$cpf = preg_replace('/\D+/', '', $_POST['cpf'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$idServico = filter_input(INPUT_POST, 'id_servico', FILTER_VALIDATE_INT);
$data = $_POST['data_agendamento'] ?? '';
$horario = $_POST['horario'] ?? '';
$observacoes = trim($_POST['observacoes'] ?? '');

if ($nome === '' || strlen($cpf) !== 11 || $telefone === '' || !$email || !$idServico || $data === '' || $horario === '') {
    voltarComErro('Confira os campos preenchidos. CPF deve conter 11 números e o e-mail deve ser válido.');
}
$dataObj = DateTime::createFromFormat('Y-m-d', $data);
if (!$dataObj || $dataObj->format('Y-m-d') !== $data || $data < date('Y-m-d')) {
    voltarComErro('Escolha uma data válida a partir de hoje.');
}
$horariosPermitidos = ['09:00','10:00','11:00','13:00','14:00','15:00','16:00','17:00'];
if (!in_array($horario, $horariosPermitidos, true)) {
    voltarComErro('Escolha um dos horários disponíveis.');
}

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT id_servico FROM servico WHERE id_servico=? AND ativo=1");
    $stmt->execute([$idServico]);
    if (!$stmt->fetch()) {
        $pdo->rollBack();
        voltarComErro('O serviço selecionado não está disponível.');
    }

    $stmt = $pdo->prepare("SELECT id_cliente FROM cliente WHERE cpf=? LIMIT 1");
    $stmt->execute([$cpf]);
    $cliente = $stmt->fetch();
    if ($cliente) {
        $idCliente = (int)$cliente['id_cliente'];
        $update = $pdo->prepare("UPDATE cliente SET nome=?, telefone=?, email=? WHERE id_cliente=?");
        $update->execute([$nome, $telefone, $email, $idCliente]);
    } else {
        $insert = $pdo->prepare("INSERT INTO cliente (nome, cpf, telefone, email) VALUES (?, ?, ?, ?)");
        $insert->execute([$nome, $cpf, $telefone, $email]);
        $idCliente = (int)$pdo->lastInsertId();
    }

    $valorStmt = $pdo->prepare("SELECT id_valor FROM valores WHERE id_servico=? ORDER BY data_vigencia DESC, id_valor DESC LIMIT 1");
    $valorStmt->execute([$idServico]);
    $valor = $valorStmt->fetch();
    if (!$valor) {
        $pdo->rollBack();
        voltarComErro('Este serviço ainda não possui valor cadastrado.');
    }

    $check = $pdo->prepare("SELECT COUNT(*) FROM agendamento WHERE data_agendamento=? AND horario=? AND status <> 'Cancelado'");
    $check->execute([$data, $horario]);
    if ((int)$check->fetchColumn() > 0) {
        $pdo->rollBack();
        voltarComErro('Este horário já foi solicitado. Escolha outro horário.');
    }

    $insertAg = $pdo->prepare("INSERT INTO agendamento (id_cliente, id_servico, id_valor, data_agendamento, horario, status, observacoes) VALUES (?, ?, ?, ?, ?, 'Solicitado', ?)");
    $insertAg->execute([$idCliente, $idServico, (int)$valor['id_valor'], $data, $horario, $observacoes]);
    $idAgendamento = (int)$pdo->lastInsertId();
    $pdo->commit();
    header('Location: sucesso.php?id=' . $idAgendamento);
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    exit('Não foi possível concluir o agendamento. Tente novamente.');
}
