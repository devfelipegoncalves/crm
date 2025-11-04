Sistema CRM - PHP Puro com Machine Learning

Sistema completo de gerenciamento de relacionamento com cliente (CRM) desenvolvido em PHP puro, CSS, JavaScript e Python (Machine Learning).
📋 Funcionalidades
Módulos Administrativos

    Dashboard: Visão geral com estatísticas do sistema
    Chamados: Gerenciamento completo de tickets/chamados com produtos
    Clientes: Cadastro e gestão de clientes
    Usuários: Gerenciamento de usuários admin e clientes
    Equipes: Criação de equipes e vinculação de usuários
    Produtos: Cadastro de produtos/serviços
    🤖 Previsões ML: Análise preditiva usando Machine Learning

Área do Cliente

    Visualização de chamados próprios
    Criação de novos chamados com produtos
    Acompanhamento de status e prioridade

Recursos Especiais

    Machine Learning: Previsão de chamados futuros usando Random Forest
    Gráficos Inteligentes: 5 gráficos de previsão (Geral, Equipe, Produto, Cliente, Responsável)
    Modo Escuro: Interface com tema escuro/claro
    Responsivo: Totalmente adaptado para mobile
    Transformar Cliente em Usuário: Permite que clientes acessem o sistema
    Sistema de Permissões: Separação entre admin e cliente
    Priorização de Chamados: Baixa, Média, Alta e Urgente
    Status de Chamados: Aberto, Em Andamento, Aguardando, Resolvido, Fechado
    Vinculação de Produtos: Chamados podem ser vinculados a produtos/serviços
    Vinculação de Equipes: Usuários admin podem ser vinculados a equipes

🚀 Instalação
Requisitos

    PHP 7.4 ou superior
    MySQL 5.7 ou superior
    Python 3.8 ou superior
    Servidor Apache ou Nginx
    Extensões PHP: PDO, PDO_MySQL

Passo 1: Criar o Banco de Dados

Execute o script SQL fornecido em database.sql para criar a estrutura do banco:
sql

-- Copie e execute o conteúdo do primeiro artifact (Estrutura do Banco de Dados)
-- Atenção: A tabela chamados agora inclui o campo produto_id

Passo 2: Configurar a Conexão PHP

Edite o arquivo config/database.php e ajuste as credenciais:
php

define('DB_HOST', 'localhost');
define('DB_NAME', 'crm_system');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('BASE_URL', 'http://seudominio.com/crm');

Passo 3: Instalar Dependências Python

Navegue até a pasta ml/ e instale as dependências:
bash

cd ml/
pip install -r requirements.txt

Passo 4: Configurar Python no Script

Edite o arquivo ml/api.php e ajuste o caminho do Python:
php

$pythonPath = 'python'; // ou 'python3' dependendo do sistema

Passo 5: Estrutura de Pastas

Crie a seguinte estrutura de pastas no seu servidor:

crm/
├── config/
│   └── database.php
├── includes/
│   ├── header.php
│   └── footer.php
├── css/
│   └── style.css
├── js/
│   └── script.js
├── ml/
│   ├── predictor.py
│   ├── api.php
│   └── requirements.txt
├── admin/
│   ├── dashboard.php
│   ├── chamados.php
│   ├── usuarios.php
│   ├── produtos.php
│   ├── equipes.php
│   ├── clientes.php
│   └── previsoes.php
├── cliente/
│   └── meus_chamados.php
├── auth/
│   ├── login.php
│   └── logout.php
├── actions/
│   ├── chamado_actions.php
│   ├── usuario_actions.php
│   ├── produto_actions.php
│   ├── equipe_actions.php
│   └── cliente_actions.php
└── index.php

Passo 6: Configurar Permissões
bash

chmod 755 -R crm/
chmod 644 crm/config/database.php
chmod 755 crm/ml/predictor.py

👤 Acesso Padrão

Após a instalação, use as seguintes credenciais para acessar:

    Email: admin@crm.com
    Senha: admin123

⚠️ IMPORTANTE: Altere a senha padrão imediatamente após o primeiro acesso!
🤖 Machine Learning - Previsões
Como Funciona

O sistema utiliza algoritmo Random Forest Regressor para analisar padrões históricos e gerar previsões de chamados futuros.
Dados Analisados

    Histórico de chamados
    Padrões temporais (dia da semana, hora, mês)
    Médias móveis (7 e 30 dias)
    Distribuição por equipe, produto, cliente e responsável

Gráficos Disponíveis

    Previsão Geral: Tendência total de chamados (30 dias)
    Por Equipe: Comparação entre equipes
    Por Produto: Produtos com mais demanda prevista
    Por Cliente: Top 10 clientes com mais chamados previstos
    Por Responsável: Distribuição de carga de trabalho

Atualização

    As previsões podem ser atualizadas a qualquer momento
    Clique no botão "🔄 Atualizar Previsões"
    O processamento leva alguns segundos

📊 Estrutura do Banco de Dados
Tabelas Principais

    usuarios: Usuários do sistema (admin e clientes)
    clientes: Cadastro de clientes
    chamados: Tickets/chamados de suporte (agora com produto_id)
    produtos: Produtos/serviços oferecidos
    equipes: Equipes de trabalho
    chamado_comentarios: Comentários nos chamados

Relacionamentos

    Clientes podem ter usuários vinculados
    Usuários admin podem pertencer a equipes
    Chamados pertencem a clientes e podem ter produtos e responsáveis
    Chamados podem ter múltiplos comentários

🔒 Segurança

    Senhas criptografadas com password_hash()
    Proteção contra SQL Injection usando PDO Prepared Statements
    Sanitização de dados de entrada
    Verificação de permissões em todas as páginas
    Sessões seguras
    Acesso ML restrito a administradores

🎨 Personalização
Modo Escuro

O sistema possui tema escuro integrado:

    Clique no ícone de lua/sol no cabeçalho
    A preferência é salva no navegador
    Todos os gráficos se adaptam ao tema

Cores do Sistema

Edite o arquivo css/style.css na seção :root para alterar as cores:
css

:root {
    --primary: #2563eb;
    --success: #16a34a;
    --danger: #dc2626;
    --warning: #ea580c;
    --info: #0891b2;
}

Logo e Nome

Edite o arquivo config/database.php:
php

define('SITE_NAME', 'Seu Nome do Sistema');

📱 Mobile

O sistema é totalmente responsivo:

    Menu hambúrguer em dispositivos móveis
    Tabelas com scroll horizontal
    Gráficos adaptados para telas pequenas
    Modais otimizados para mobile
    Botões e formulários touch-friendly

📝 Uso do Sistema
Como Administrador

    Cadastrar Produtos: Adicione produtos/serviços oferecidos
    Cadastrar Clientes: Acesse "Clientes" e adicione novos clientes
    Transformar em Usuário: Clique em "Criar Usuário" para dar acesso ao cliente
    Criar Equipes: Organize usuários em equipes
    Gerenciar Chamados: Atribua produtos, responsáveis e acompanhe o progresso
    Ver Previsões: Acesse "Previsões ML" para análise preditiva

Como Cliente

    Criar Chamados: Descreva o problema e selecione o produto
    Definir Prioridade: Escolha a urgência do chamado
    Acompanhar Status: Veja o andamento de seus chamados
    Ver Detalhes: Acesse informações completas de cada chamado

🛠️ Solução de Problemas
Erro de Conexão com Banco

Verifique as credenciais em config/database.php e se o MySQL está rodando.
Erro ao Gerar Previsões

    Verifique se o Python está instalado: python --version
    Instale as dependências: pip install -r ml/requirements.txt
    Verifique permissões: chmod 755 ml/predictor.py
    Teste o script manualmente: python ml/predictor.py

Página em Branco

Ative a exibição de erros no PHP:
php

ini_set('display_errors', 1);
error_reporting(E_ALL);

Problema com Sessões

Verifique se a pasta de sessões do PHP tem permissão de escrita.
Gráficos não aparecem

    Verifique se há dados suficientes (mínimo 3 chamados)
    Abra o console do navegador (F12) para ver erros
    Verifique se o Chart.js foi carregado corretamente

🚀 Performance
Otimizações Implementadas

    Queries otimizadas com índices
    Cache de previsões (considere implementar)
    Carregamento assíncrono de gráficos
    CSS e JS minificados (recomendado em produção)

Recomendações

    Use OPcache para PHP em produção
    Configure cache de banco de dados
    Implemente CDN para assets estáticos
    Use compressão gzip no servidor

📄 Licença

Este projeto é livre para uso pessoal e comercial.
👨‍💻 Suporte

Para dúvidas e suporte, consulte a documentação ou entre em contato com o desenvolvedor.
🆕 Novidades da Versão 2.0

✨ Machine Learning: Previsões inteligentes de chamados 🌙 Modo Escuro: Interface com tema dark 📱 Mobile First: Design totalmente responsivo 📦 Produtos: Vinculação de produtos aos chamados 📊 Gráficos: 5 tipos de análises preditivas

Desenvolvido com PHP, Python, MySQL, JavaScript e muito ☕
