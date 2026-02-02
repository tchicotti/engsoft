# Sistema de Biblioteca

Sistema de gerenciamento de biblioteca desenvolvido em Laravel 12 com Livewire e Flux UI.

## Requisitos

- PHP 8.5 ou superior
- Composer
- Node.js e NPM
- SQLite (ou outro banco de dados configurado)

## Funcionalidades

- **Gerenciamento de Autores** - CRUD completo
- **Gerenciamento de Editoras** - CRUD completo
- **Gerenciamento de Livros** - CRUD com relacionamento a autores e editoras
- **Gerenciamento de Alunos** - CRUD com validação de email e telefone
- **Gerenciamento de Empréstimos** - Controle de empréstimos com regras de negócio:
  - Prazo mínimo de 7 dias
  - Devolução não pode ser em finais de semana
  - Controle de empréstimos ativos e atrasados

## Instalação

### 1. Clonar o repositório

```bash
git clone <url-do-repositorio>
cd engsoft
```

### 2. Instalar dependências do PHP

```bash
composer install
```

### 3. Configurar o ambiente

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar o banco de dados

Edite o arquivo `.env` e configure as variáveis de banco de dados. Por padrão, o projeto usa SQLite:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/caminho/para/database/database.sqlite
```

### 5. Executar as migrations

```bash
php artisan migrate
```

### 6. Instalar dependências do Node.js

```bash
npm install
```

## Iniciando o Projeto

Para iniciar o projeto, você precisa executar dois comandos em terminais separados:

### Terminal 1 - Servidor de desenvolvimento do Vite (assets)

```bash
npm run dev
```

### Terminal 2 - Servidor PHP do Laravel

```bash
php artisan serve
```

## Acessando a Aplicação

Após iniciar os dois servidores, acesse a aplicação no navegador:

🌐 **URL:** [http://localhost:8000](http://localhost:8000)

## Executando os Testes

```bash
php artisan test
```

Para executar testes específicos:

```bash
# Testes da biblioteca
php artisan test --filter=Library

# Testes do dashboard
php artisan test --filter=DashboardTest
```

## Estrutura do Projeto

```
app/
├── Livewire/
│   ├── Dashboard.php
│   └── Library/
│       ├── Authors.php
│       ├── Books.php
│       ├── Loans.php
│       ├── Publishers.php
│       └── Students.php
├── Models/
│   ├── Author.php
│   ├── Book.php
│   ├── Loan.php
│   ├── Publisher.php
│   └── Student.php
tests/
├── Feature/
│   └── Library/
│       ├── AuthorTest.php
│       ├── BookTest.php
│       ├── LoanTest.php
│       ├── PublisherTest.php
│       └── StudentTest.php
```

## Tecnologias Utilizadas

- **Laravel 12** - Framework PHP
- **Livewire 3** - Componentes dinâmicos
- **Flux UI** - Biblioteca de componentes UI
- **Tailwind CSS** - Framework CSS
- **Pest** - Framework de testes
- **Vite** - Build tool para assets

## Licença

Este projeto é open-source sob a licença MIT.
