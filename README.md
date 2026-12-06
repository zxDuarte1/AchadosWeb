# AchadosWeb

## Aplicação Web de Gestão de Objetos Perdidos e Encontrados

O **AchadosWeb** é um sistema web desenvolvido em PHP para facilitar a gestão de objetos perdidos e encontrados em instituições de ensino. O sistema permite que usuários cadastrem objetos encontrados, solicitem a devolução de objetos perdidos e que a equipe responsável gerencie essas solicitações.

---

## 🎯 Funcionalidades

### Área Pública
- **Catálogo de objetos**: Listagem de itens encontrados com filtros por nome, categoria e local
- **Visualização de detalhes**: Página com informações completas de um objeto
- **Solicitação de devolução**: Formulário para solicitar a devolução de um objeto perdido, com validação de contato (e-mail ou telefone) e justificativa

### Área de Autenticação
- **Cadastro de usuário**: Registro de novos usuários com nome, e-mail e senha
- **Login/logout**: Autenticação de usuários com sessão PHP
- **Controle de acesso**: Usuários logados são redirecionados para o painel; usuários não logados têm acesso às áreas públicas

### Painel da Equipe (Área Restrita)
- **Visão geral**: Indicadores de objetos disponíveis, solicitações pendentes, objetos reservados e devoluções no mês
- **Gerenciamento de solicitações**: Listar, visualizar detalhes, aprovar ou rejeitar solicitações de devolução
- **Registro de entrega**: Marcar solicitação como atendida quando o objeto for entregue
- **Dashboard interativo**: Gráficos e atividades recentes com persistência na sessão do usuário

### Cadastro de Objetos (para equipe logada)
- Formulário completo para cadastrar novos objetos encontrados com nome, categoria, local, data, descrição e foto
- Validação de campos e upload de imagem (JPG, PNG, WebP, até 1 MB)

---

## 🛠️ Tecnologia Stack

- **PHP 7.4+** com orientação a objetos
- **MySQL / MariaDB** como banco de dados
- **HTTP Server** (Apache com mod_rewrite) - configurado via `.htaccess`
- **HTML5, CSS3, JavaScript** (Vanilla) para a interface
- **CSS Grid** e **Flexbox** para layout responsivo
- **Fontes**: `Archivo Black` e `Caacupe One` do Google Fonts

---

## 📋 Requisitos do Sistema

- Servidor web com suporte a PHP (Apache recomendado)
- MySQL 5.7+ ou MariaDB 10.1+
- Extensões PHP: `mysqli`, `PDO` (opcional)
- Acesso para criar banco de dados e tabelas

---

## 🚀 Instalação e Configuração

### 1. Clonar ou copiar o projeto

Coloque os arquivos do projeto no diretório do seu servidor web (ex: `htdocs`, `www`, ou pasta do XAMPP/WAMP/MAMP).

### 2. Configurar o banco de dados

Execute o arquivo SQL para criar o banco e as tabelas:

```bash
mysql -u root -p < app/sql.sql
```

Isso criará:
- Banco de dados `achadosweb`
- Tabela `users` (id, nome, email, senha, tipo)
- Tabela `solicitacoes` (para solicitações de devolução)

### 3. Configurar conexão

O arquivo `app/config/database.php` já vem configurado com:
- Host: `localhost`
- Usuário: `root`
- Senha: *(vazia)*
- Banco: `achadosweb`

Se necessário, ajuste as credenciais no início do arquivo `database.php`.

### 4. Permissões do .htaccess

O arquivo `.htaccess` já está incluso na raiz do projeto e contém regras de:
- Proteção de diretórios internos (`app/config`, `app/controller`, `app/model`)
- Proteção de arquivos sensíveis
- URLs amigáveis
- Bloqueio de acesso direto aos arquivos PHP das views

Certifique-se de que o **mod_rewrite** do Apache está ativado.

### 5. Acessar o sistema

Acesse pelo navegador: `http://localhost/seu-diretorio/`

- Página inicial: catálogo de objetos disponíveis
- Área da equipe: requer login (use credenciais cadastradas ou cadastre um novo usuário)

---

## 📁 Estrutura do Projeto

```
AchadosWeb/
├── .htaccess              # Reescrita de URLs e segurança
├── index.php              # Ponto de entrada (router)
├── README.md              # Esta documentação
├── app/
│   ├── config/
│   │   └── database.php   # Configuração de conexão MySQL
│   ├── controller/
│   │   ├── usuarioController.php
│   │   └── solicitacaoController.php
│   ├── model/
│   │   ├── usuario.php
│   │   └── solicitacao.php
│   ├── view/
│   │   ├── public/
│   │   │   ├── home.php
│   │   │   ├── catalogo.php
│   │   │   ├── detalhes.php
│   │   │   ├── dashboard.php
│   │   │   └── solicitacao.php
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   └── register.php
│   │   └── assets/
│   │       ├── css/
│   │       │   ├── home.css
│   │       │   ├── catalogo.css
│   │       │   └── dashboard.css
│   │       ├── js/
│   │       │   ├── home.js
│   │       │   ├── dashboard.js
│   │       │   └── loading.js
│   │       └── images/
│   │           ├── mochila.jpg
│   │           ├── fone.webp
│   │           └── chaves.jpg
│   └── sql.sql            # Script de criação do banco de dados
└── index.php (raiz)
```

---

## 🗃️ Schema do Banco de Dados

### Tabela `users`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INT AUTO_INCREMENT PRIMARY KEY | Identificador único |
| nome | VARCHAR(100) NOT NULL | Nome do usuário |
| email | VARCHAR(150) NOT NULL UNIQUE | E-mail (único) |
| senha | VARCHAR(255) NOT NULL | Senha criptografada (password_hash) |
| tipo | ENUM('visitante', 'gerente', 'administrador') NOT NULL DEFAULT 'visitante' | Perfil do usuário |

### Tabela `solicitacoes`

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | INT AUTO_INCREMENT PRIMARY KEY | Identificador único |
| objeto_id | INT | ID do objeto encontrado (referência) |
| nome_solicitante | VARCHAR(100) | Nome quem solicita |
| contato | VARCHAR(150) | E-mail ou telefone |
| vinculo | VARCHAR(50) | Vinculação com a instituição (Aluno, Servidor, Professor, Visitante) |
| justificativa | TEXT | Justificativa para a devolução |
| status | ENUM('pendente', 'aprovada', 'rejeitada', 'atendida') NOT NULL DEFAULT 'pendente' | Status da solicitação |
| data_envio | DATETIME | Data de envio da solicitação |
| data_devolucao | DATETIME | Data da entrega (quando atendida) |
| analisado_por | INT | ID do usuário que analisou |
| data_analise | DATETIME | Data da análise |

---

## 🌐 Rotas e Endpoints

O sistema usa uma abordagem de URL amigável via Apache mod_rewrite. As rotas são definidas pelo parâmetro `action` em `index.php`:

### Rotas Públicas
- `/` ou `index.php` - Página inicial (catálogo)
- `index.php?action=catalogo` - Lista de objetos encontrados
- `index.php?action=detalhes` - Detalhes de um objeto
- `index.php?action=solicitacao` - Formulário de solicitação
- `index.php?action=login` - Página de login
- `index.php?action=register` - Página de registro

### Rotas da Área Restrita
- `index.php?action=dashboard` - Painel da equipe (requer login)
- `index.php?action=logout` - Encerra sessão

### Rotas de Ação (POST)
- `enviar_solicitacao` - Enviar nova solicitação de devolução
- `registrar_entrega` - Marcar solicitação como entregue
- `aprovar_solicitacao` - Aprovar solicitação e reservar objeto
- `rejeitar_solicitacao` - Rejeitar solicitação
- `autenticar` - Processar login
- `criarUsuario` - Criar novo usuário

---

## 🔒 Segurança

O `.htaccess` inclui várias camadas de proteção:

1. **Bloqueio de acesso direto** aos pastas `config`, `controller` e `model`
2. **Bloqueio de arquivos `.git`, `.env`, `.sql`, `.bak`, etc.**
3. **Bloqueio de acesso direto** aos arquivos PHP dentro de `app/view/`
4. **Prevenção de listagem de diretórios** (`Options -Indexes`)
5. **Redirecionamento de `/index.html`** para a raiz

---

## 📱 Design e Interface

- **Tema visual**: Cores escuras (azuis escuros e roxo) com destaque em verde
- **Tipografia**: `Archivo Black` (headings) e `Caacupe One` (body)
- **Responsivo**: Layout que se adapta de desktop a dispositivos móveis (breakpoints em 540px, 800px, 920px)
- **Carregamento**: Tela de loading animada durante navegação entre páginas

---

## 🛠️ Desenvolvimento

### Adicionar novas funcionalidades

1. **Novo controlador**: Crie um novo arquivo em `app/controller/` seguindo o padrão dos existentes
2. **Novo modelo**: Crie em `app/model/` com os métodos de banco de dados necessários
3. **Novas views**: Adicione em `app/view/public/` ou `app/view/auth/` conforme necessário
4. **Rotas**: Registre a nova action no `index.php` e adicione regras no `.htaccess` se necessário
5. **CSS/JS**: Estilos em `app/view/assets/css/` e scripts em `app/view/assets/js/`

### Convenções de código

- PHP segue padrão PSR-12 (com identação de 4 espaços)
- Nomes de classes em **StudlyCase**
- Métodos e funções em **camelCase**
- HTML com português do Brasil como padrão
- Validação de entrada de dados tanto no frontend quanto no backend

---

## 📦 Possíveis melhorias futuras

- [ ] Integração com banco de dados de usuários existente (login LDAP/SSO)
- [ ] Envio de e-mail automático para solicitantes
- [ ] Sistema de notificações em tempo real
- [ ] Área de perfis de usuário
- [ ] Relatórios estatísticos exportáveis (CSV/PDF)
- [ ] API REST para integração com aplicativos móveis
- [ ] Upload de múltiplas fotos por objeto
- [ ] Busca avançada com categorias personalizadas

---

## 👥 Autores

Desenvolvido como sistema de gestão para objetos perdidos e encontrados em instituições de ensino.

---

## 📄 Licença

