# Central de Mensagens

Projeto em PHP puro, HTML, CSS, JavaScript opcional e MySQL.

## Funcionalidades

- Cadastro de usuarios
- Login com senha criptografada
- Controle de sessao
- Mural global de mensagens
- Publicacao de mensagens
- Busca por mensagens
- Edicao e exclusao das proprias mensagens
- Mensagens de confirmacao e erros visuais
- Layout com Bootstrap

## Banco de dados

Tabela `usuarios`:

- `id`
- `nome`
- `email`
- `senha_hash`
- `data_criacao`

Tabela `mensagens`:

- `id`
- `id_usuario`
- `mensagem`
- `data_hora`

A tabela `mensagens` possui chave estrangeira para `usuarios`.

## Como executar

1. Coloque a pasta do projeto dentro do `htdocs` do XAMPP ou da pasta publica do seu servidor PHP.
2. Crie o banco executando o arquivo `database.sql` no phpMyAdmin ou no MySQL.
3. Confira as credenciais em `config/database.php`.
4. Acesse no navegador:

```text
http://localhost/Central%20de%20Mensagens/
```

Se o nome da pasta for alterado, ajuste a URL conforme o novo nome.

## Estrutura

```text
assets/css/style.css
assets/js/app.js
config/database.php
includes/auth.php
includes/header.php
includes/footer.php
index.php
cadastro.php
mural.php
salvar_mensagem.php
editar_mensagem.php
excluir_mensagem.php
logout.php
database.sql
```
