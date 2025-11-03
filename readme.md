# Sistema CRM - PHP Puro

Sistema completo de gerenciamento de relacionamento com cliente (CRM) desenvolvido em PHP puro, CSS e JavaScript.

## 📋 Funcionalidades

### Módulos Administrativos
- **Dashboard**: Visão geral com estatísticas do sistema
- **Chamados**: Gerenciamento completo de tickets/chamados
- **Clientes**: Cadastro e gestão de clientes
- **Usuários**: Gerenciamento de usuários admin e clientes
- **Equipes**: Criação de equipes e vinculação de usuários
- **Produtos**: Cadastro de produtos/serviços

### Área do Cliente
- Visualização de chamados próprios
- Criação de novos chamados
- Acompanhamento de status e prioridade

### Recursos Especiais
- **Transformar Cliente em Usuário**: Permite que clientes acessem o sistema
- **Sistema de Permissões**: Separação entre admin e cliente
- **Priorização de Chamados**: Baixa, Média, Alta e Urgente
- **Status de Chamados**: Aberto, Em Andamento, Aguardando, Resolvido, Fechado
- **Vinculação de Equipes**: Usuários admin podem ser vinculados a equipes

## 🚀 Instalação

### Requisitos
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Servidor Apache ou Nginx
- Extensões PHP: PDO, PDO_MySQL

### Passo 1: Criar o Banco de Dados

Execute o script SQL fornecido em `database.sql` para criar a estrutura do banco:

```sql
-- Copie e execute o conteúdo do primeiro artifact (Estrutura do Banco de Dados)
```

### Passo 2: Configurar a Conexão

Edite o arquivo `config/database.php` e ajuste as credenciais:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'crm_system');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('BASE_URL', 'http://seudominio.com/crm');
```

### Passo 3: Estrutura de Pastas

Crie a seguinte estrutura de pastas no seu servidor:

```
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
├── admin/
│   ├── dashboard.php
│   ├── chamados.php
│   ├── usuarios.php
│   ├── produtos.php
│   ├── equipes.php
│   └── clientes.php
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
```

### Passo 4: Copiar os Arquivos

Copie o conteúdo de cada artifact para o arquivo correspondente seguindo a estrutura acima.

### Passo 5: Configurar Permissões

```bash
chmod 755 -R crm/
chmod 644 crm/config/database.php
```

## 👤 Acesso Padrão

Após a instalação, use as seguintes credenciais para acessar:

- **Email**: admin@crm.com
- **Senha**: admin123

⚠️ **IMPORTANTE**: Altere a senha padrão imediatamente após o primeiro acesso!

## 📊 Estrutura do Banco de Dados

### Tabelas Principais

1. **usuarios**: Usuários do sistema (admin e clientes)
2. **clientes**: Cadastro de clientes
3. **chamados**: Tickets/chamados de suporte
4. **produtos**: Produtos/serviços oferecidos
5. **equipes**: Equipes de trabalho
6. **chamado_comentarios**: Comentários nos chamados

### Relacionamentos

- Clientes podem ter usuários vinculados
- Usuários admin podem pertencer a equipes
- Chamados pertencem a clientes e podem ter responsáveis
- Chamados podem ter múltiplos comentários

## 🔒 Segurança

- Senhas criptografadas com `password_hash()`
- Proteção contra SQL Injection usando PDO Prepared Statements
- Sanitização de dados de entrada
- Verificação de permissões em todas as páginas
- Sessões seguras

## 🎨 Personalização

### Cores do Sistema

Edite o arquivo `css/style.css` na seção `:root` para alterar as cores:

```css
:root {
    --primary: #2563eb;
    --success: #16a34a;
    --danger: #dc2626;
    --warning: #ea580c;
    --info: #0891b2;
}
```

### Logo e Nome

Edite o arquivo `config/database.php`:

```php
define('SITE_NAME', 'Seu Nome do Sistema');
```

## 📝 Uso do Sistema

### Como Administrador

1. **Cadastrar Clientes**: Acesse "Clientes" e adicione novos clientes
2. **Transformar em Usuário**: Clique em "Criar Usuário" para dar acesso ao cliente
3. **Criar Equipes**: Organize usuários em equipes
4. **Gerenciar Chamados**: Atribua responsáveis e acompanhe o progresso
5. **Cadastrar Produtos**: Mantenha catálogo de produtos/serviços

### Como Cliente

1. **Criar Chamados**: Descreva o problema ou solicitação
2. **Acompanhar Status**: Veja o andamento de seus chamados
3. **Ver Detalhes**: Acesse informações completas de cada chamado

## 🛠️ Solução de Problemas

### Erro de Conexão com Banco

Verifique as credenciais em `config/database.php` e se o MySQL está rodando.

### Página em Branco

Ative a exibição de erros no PHP:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### Problema com Sessões

Verifique se a pasta de sessões do PHP tem permissão de escrita.

## 📄 Licença

Este projeto é livre para uso pessoal e comercial.

## 👨‍💻 Suporte

Para dúvidas e suporte, consulte a documentação ou entre em contato com o desenvolvedor.

---

**Desenvolvido com PHP Puro, CSS3 e JavaScript**