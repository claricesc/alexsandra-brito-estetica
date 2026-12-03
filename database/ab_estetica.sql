CREATE DATABASE IF NOT EXISTS ab_estetica CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ab_estetica;

CREATE TABLE IF NOT EXISTS cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    cpf CHAR(11) NOT NULL UNIQUE,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    data_nascimento DATE NULL,
    endereco VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS servico (
    id_servico INT AUTO_INCREMENT PRIMARY KEY,
    nome_servico VARCHAR(120) NOT NULL,
    descricao TEXT NULL,
    duracao_minutos INT NOT NULL DEFAULT 60,
    ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS valores (
    id_valor INT AUTO_INCREMENT PRIMARY KEY,
    id_servico INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    data_vigencia DATE NOT NULL,
    CONSTRAINT fk_valores_servico FOREIGN KEY (id_servico) REFERENCES servico(id_servico)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS agendamento (
    id_agendamento INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_servico INT NOT NULL,
    id_valor INT NOT NULL,
    data_agendamento DATE NOT NULL,
    horario TIME NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Solicitado',
    observacoes TEXT NULL,
    CONSTRAINT fk_agendamento_cliente FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente),
    CONSTRAINT fk_agendamento_servico FOREIGN KEY (id_servico) REFERENCES servico(id_servico),
    CONSTRAINT fk_agendamento_valor FOREIGN KEY (id_valor) REFERENCES valores(id_valor),
    INDEX idx_data_horario (data_agendamento, horario)
) ENGINE=InnoDB;

INSERT INTO servico (nome_servico, descricao, duracao_minutos) VALUES
('Limpeza de pele', 'Procedimento de cuidado facial e higienização da pele.', 60),
('Massagem relaxante', 'Massagem voltada ao relaxamento e bem-estar.', 60),
('Drenagem linfática', 'Técnica de massagem com movimentos suaves.', 60),
('Massagem terapêutica', 'Atendimento de massoterapia personalizado.', 60);

-- PREÇOS DE EXEMPLO: altere no phpMyAdmin conforme os valores reais da clínica.
INSERT INTO valores (id_servico, preco, data_vigencia) VALUES
(1, 100.00, CURRENT_DATE()),
(2, 120.00, CURRENT_DATE()),
(3, 110.00, CURRENT_DATE()),
(4, 130.00, CURRENT_DATE());
