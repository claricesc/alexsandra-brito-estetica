# Alexsandra Brito Estética e Massoterapia — Sistema de agendamento

Projeto acadêmico desenvolvido com HTML, CSS, JavaScript, PHP e MySQL (phpMyAdmin via XAMPP).

## Requisitos
- XAMPP com Apache e MySQL
- Navegador
- VS Code (opcional)

## Instalação
1. Extraia a pasta `ab_estetica_site` em `C:\xampp\htdocs\`.
2. Abra o XAMPP Control Panel e inicie **Apache** e **MySQL**.
3. Acesse `http://localhost/phpmyadmin`.
4. Crie/importa o banco: clique em **Importar**, selecione `database/ab_estetica.sql` e confirme.
5. Confira a conexão em `config/database.php` (padrão XAMPP: usuário `root`, senha vazia).
6. Acesse `http://localhost/ab_estetica_site/`.

## O que funciona
- Página inicial e catálogo de serviços.
- Formulário de agendamento com cadastro automático do cliente.
- Gravação no MySQL usando PDO.
- Verificação para impedir dois agendamentos no mesmo horário.
- Consulta dos agendamentos por CPF + e-mail.

## Antes de apresentar
- Edite os serviços e os preços de exemplo na tabela `valores` pelo phpMyAdmin.
- Troque telefone, endereço, Instagram e textos demonstrativos em `includes/footer.php` e `index.php`.
- Cadastre serviços/preços reais da clínica, se tiver autorização.
- Faça testes de cadastro e consulta.

## Estrutura
- `index.php`: página inicial
- `servicos.php`: catálogo
- `agendar.php`: formulário
- `salvar_agendamento.php`: validação e gravação
- `consultar.php`: consulta por CPF e e-mail
- `resultado.php`: resultados da consulta
- `config/database.php`: conexão PDO
- `database/ab_estetica.sql`: estrutura e dados iniciais
- `assets/css/style.css`: visual responsivo
- `assets/js/script.js`: interações simples

Projeto acadêmico/demonstração. Não publique dados pessoais reais em repositório público.
