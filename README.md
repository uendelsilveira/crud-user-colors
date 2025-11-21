# 🧠 Teste de Conhecimentos — PHP + Banco de Dados

## 🎯 Objetivo

Desenvolver um **CRUD simples em PHP puro**, **sem frameworks**, onde seja possível:

* 👤 Criar, editar, excluir e listar **usuários**
* 🎨 Criar, editar, excluir e listar **cores**
* 🎨 Vincular e desvincular **várias cores** a cada usuário

---

## 🗄️ Estrutura de Banco de Dados

O projeto utiliza **SQLite**, com o arquivo de banco localizado em:

```
database/db.sqlite
```

A base já contém:

* Estrutura das tabelas necessárias;
* Alguns registros iniciais;
* Exemplo de conexão.

---

## ⚙️ Regras de Negócio

* 🚫 Um **usuário não pode ter cores repetidas**;
* 🔒 Uma **cor não pode ser excluída** se estiver associada a algum usuário;
* 📋 Na **listagem de usuários**, exibir:

    * Quantidade de cores vinculadas;
* 🎨 Na **listagem de cores**, exibir:

    * Quantidade de usuários vinculados;
* ✨ Cores **sem associação** com usuários devem ser facilmente localizadas na listagem.

---

## 💡 Funcionalidades Opcionais

As funcionalidades abaixo não são obrigatórias, mas contarão pontos extras:

* 🗓️ Relatório de cores vinculadas por período;
* 🔐 Autenticação ou controle de sessão;
* ✅ Cobertura de testes.

---

## 🧩 Critérios de Avaliação

| Critério                 | Descrição                                              |
| ------------------------ | -------------------------------------------------------|
| ⚙️ Funcionalidade        | O CRUD de usuários e cores deve funcionar corretamente |
| 🧱 Organização do código | Estrutura clara e modular                              |
| 🧭 Padrão de projeto     | Aplicação de padrões de projeto                        |
| 🖥️ Usabilidade           | Interface simples, funcional e intuitiva               |



## ▶️ Execução do Projeto

### 1. Instalar Dependências

```bash
composer install
```

### 2. Criar o Banco de Dados

```bash
php database/setup.php
```

Este comando irá:
- Criar o banco de dados SQLite (`database/db.sqlite`)
- Criar todas as tabelas necessárias (`users`, `colors`, `user_colors`, `admins`)
- Inserir dados de exemplo (usuário João Maria com cor Blue)
- Criar admin padrão para login

### 3. Iniciar o Servidor

```bash
php -S localhost:7070 -t public
```

### 4. Acessar a Aplicação

Abra seu navegador e acesse: **http://localhost:7070**

### 5. Fazer Login

Use as credenciais padrão:
- **Email**: `uendel@admin.com`
- **Senha**: `admin123`

### 6. Testar Funcionalidades

Após o login, você pode:
- **Users**: Gerenciar usuários e vincular cores
- **Colors**: Gerenciar cores disponíveis
- **Reports**: Gerar relatórios de vinculações por período
- **Logout**: Clicar no seu nome (canto superior direito) para sair

### 7. Executar Testes (Opcional)

```bash
# Rodar todos os testes
./vendor/bin/phpunit --testdox

# Gerar relatório de cobertura
./vendor/bin/phpunit --coverage-html coverage
open coverage/index.html
```

> **Importante:** Certifique-se de que a extensão **SQLite** está instalada e habilitada no seu PHP.

---

## 🧱 Decisões de arquitetura

O projeto foi estruturado utilizando o padrão **Model-View-Controller (MVC)**. Essa escolha visa separar as responsabilidades da aplicação, tornando o código mais organizado e de fácil manutenção.

- **Models**: Responsáveis por toda a interação com o banco de dados e a lógica de negócio.
- **Views**: Contêm a lógica de apresentação (HTML).
- **Controllers**: Atuam como intermediários, recebendo as requisições do usuário, buscando os dados nos models e carregando as views apropriadas.

Foi utilizado o padrão **Singleton** para a conexão com o banco de dados (`Database::getInstance()`), garantindo que apenas uma instância da conexão PDO seja criada, economizando recursos.

## 📜 Regras implementadas

Todas as regras de negócio descritas no desafio foram implementadas:

- **Um usuário não pode ter cores repetidas**: A regra é garantida pelo método `syncColors` no model `User`, que primeiro apaga todas as associações de cores de um usuário para depois inserir as novas.
- **Uma cor não pode ser excluída se estiver associada a algum usuário**: O método `delete` no model `Color` verifica se existem associações antes de prosseguir com a exclusão.
- **Listagens de usuários e cores exibem contagem de associações**: Tanto a listagem de usuários quanto a de cores exibem a quantidade de cores/usuários aos quais estão associados, respectivamente. Isso é feito através de consultas SQL com `LEFT JOIN` e `COUNT`.
- **Cores sem associação são facilmente localizáveis**: Na lista de cores, a coluna "Usuários" exibe a contagem 0 para cores não associadas, facilitando a identificação.

## ⚠️ Dificuldades enfrentadas

Com base no código, algumas das dificuldades ao desenvolver este projeto sem um framework incluíram:

- **Roteamento**: Criar um sistema de roteamento do zero. 
- **Validação de Dados**: Lidar com a validação de dados (ex: verificação de campos vazios) manualmente em cada método do controller.
- **Gerenciamento de Estado**: O uso direto de `$_SESSION` para mensagens flash (sucesso/erro).
