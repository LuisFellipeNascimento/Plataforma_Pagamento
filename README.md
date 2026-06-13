# 💳 Plataforma de Pagamento

Uma solução robusta para gestão de pagamentos e solicitações financeiras, desenvolvida com o ecossistema Laravel. Este sistema permite a gestão de usuários financeiros e funcionários, lidando com múltiplas moedas e conversões automáticas.

## 🚀 Começando

Estas instruções permitirão que você tenha uma cópia do projeto em execução na sua máquina local para fins de desenvolvimento e teste.

### 📋 Pré-requisitos

Antes de iniciar, certifique-se de ter instalado em sua máquina:

*   [PHP >= 8.2](https://www.php.net/)
*   [Composer](https://getcomposer.org/)
*   [Node.js & NPM](https://nodejs.org/)
*   Servidor de Banco de Dados (MySQL, PostgreSQL ou SQLite)

---

## 🔧 Configuração Local

Siga os passos abaixo para configurar o ambiente de desenvolvimento:

### 1. Clonar o repositório

```bash
git clone https://github.com/SeuUsuario/Plataforma_Pagamento.git
cd Plataforma_Pagamento
```

### 2. Instalar as dependências

**Backend (PHP):**
```bash
composer install
```

**Frontend (JavaScript):**
```bash
npm install
```

### 3. Configuração do ambiente

Crie o seu arquivo de ambiente local:
```bash
cp .env.example .env
```

Gere a chave de criptografia da aplicação:
```bash
php artisan key:generate
```

### 4. Configurar o Banco de Dados

Abra o arquivo `.env` e configure as credenciais do seu banco de dados:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nome_do_seu_banco
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 5. Migrações e Dados Iniciais (Seeders)

Execute as migrações para criar a estrutura das tabelas e os seeders para popular com dados de teste (incluindo usuários financeiros e funcionários):
```bash
php artisan migrate --seed
```

---

## 💻 Executando a Aplicação

1. Inicie o servidor local do Laravel:
```bash
php artisan serve
```

2. Em um terminal separado, compile os assets:
```bash
npm run dev
```

Acesse a aplicação em: `http://localhost:8000`

---

## 🔐 Acesso ao Sistema (Dados de Teste)

O sistema já vem pré-configurado com os seguintes acessos iniciais:

*   **Gestor Financeiro:**
    *   Email: `finance@empresa.com`
    *   Senha: `admin123`
*   **Funcionários (Exemplos):**
    *   Emails: `john.us@example.com`, `tiago.br@example.com`, `jean.fr@example.com`
    *   Senha padrão: `password123`

---

## 🛠️ Tecnologias Utilizadas

*   Laravel - Framework PHP.
*   Blade - Engine de templates.
*   FakerPHP - Geração de dados fakes para testes.
*   Carbon - Manipulação de datas e horas.
*   Vite - Ferramenta de build para o frontend.

---
Desenvolvido por Luis Fellipe
