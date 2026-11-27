# GameZone — E-commerce escolar

Projeto de loja virtual de games desenvolvido para a atividade final do 4º bimestre. O sistema demonstra catálogo ligado ao banco de dados, autenticação, carrinho em sessão, checkout simulado e painel administrativo.

## Tecnologias
- HTML5, CSS3, Bootstrap 5 e JavaScript
- PHP 8.0 ou superior
- MySQL/MariaDB
- PDO e Prepared Statements
- Sessões PHP

## Estrutura
- `admin/`: painel, produtos e pedidos
- `assets/`: CSS e JavaScript
- `config/`: configuração, sessão, conexão PDO e funções auxiliares
- `database/schema.sql`: criação das tabelas e carga inicial
- `includes/`: cabeçalho e rodapé
- arquivos PHP da raiz: loja, login, cadastro, carrinho e checkout

## Como executar no XAMPP
1. Instale e abra o XAMPP.
2. Inicie os módulos **Apache** e **MySQL**.
3. Copie a pasta `GameZone` para `C:\\xampp\\htdocs\\`.
4. Abra `http://localhost/phpmyadmin`.
5. Importe `database/schema.sql` (o script cria o banco `gamezone`).
6. Na pasta do projeto, copie `.env.example` e renomeie a cópia para `.env`.
7. Confira as variáveis do `.env`. No XAMPP padrão, normalmente `DB_HOST=localhost`, `DB_NAME=gamezone`, `DB_USER=root` e `DB_PASS=` (vazio).
8. Abra `http://localhost/GameZone`.

## Acesso de demonstração
- E-mail: `admin@gamezone.com`
- Senha: `password`

A conta acima é apenas para demonstração escolar. Altere a senha após o primeiro acesso e não use essa senha em outros serviços.

## Funcionalidades
- Cadastro de clientes com e-mail único e senha protegida por `password_hash()`.
- Login com `password_verify()` e encerramento de sessão.
- Catálogo dinâmico, busca por nome e filtro por categoria.
- Página individual com preço, descrição, imagem e estoque.
- Carrinho em `$_SESSION`, com atualização, remoção e validação de estoque.
- Checkout autenticado com escolha simulada de PIX, boleto ou cartão.
- Pedido e itens gravados no banco; preço unitário é salvo no momento da compra.
- Estoque atualizado dentro de transação e carrinho limpo após a confirmação.
- Área administrativa protegida por sessão, com indicadores, CRUD de produtos e consulta de pedidos.

## Segurança e observações
- As consultas usam PDO com prepared statements.
- Senhas são armazenadas com `password_hash()` e verificadas com `password_verify()`.
- Formulários que alteram dados usam token CSRF.
- O perfil administrativo é verificado no servidor.
- Credenciais ficam no `.env`, que está listado no `.gitignore`.
- Os pagamentos são apenas simulados; não há integração com banco, operadora ou cobrança real.
- As imagens de exemplo usam URLs externas. É possível substituir pelas imagens próprias ou por outras URLs.
- Para publicar o projeto, troque a senha de demonstração, configure HTTPS e revise as configurações do servidor.

## Git e entrega
A atividade pede repositório remoto (GitHub/GitLab) e histórico de commits que mostre o desenvolvimento. Não envie apenas um commit com tudo pronto. Uma sequência possível:
1. `git init`
2. `git add . && git commit -m "Cria estrutura inicial do projeto"`
3. `git add . && git commit -m "Adiciona banco de dados e conexão PDO"`
4. `git add . && git commit -m "Implementa cadastro e login"`
5. `git add . && git commit -m "Cria catálogo e carrinho"`
6. `git add . && git commit -m "Implementa checkout e painel administrativo"`
7. Crie o repositório no GitHub e siga as instruções de `git remote add origin ...` e `git push -u origin main`.

Os commits devem ser feitos durante o desenvolvimento real, e não simulados retroativamente.
