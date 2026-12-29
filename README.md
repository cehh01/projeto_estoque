# 📦 Controle de Estoque

Sistema web gratuito e simples para saber **o que você tem, o que entrou, o que saiu e o que está acabando**. Pensado para pequenos empreendedores e aberto a qualquer pessoa.

### 🔗 [Acesse o sistema](https://controle-estoque-production-rwxsbb.laravel.cloud)

Crie uma conta gratuita para testar, pelo computador ou pelo celular.

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Bootstrap 5.3](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![PHPUnit 12](https://img.shields.io/badge/PHPUnit-12-3C9CD7)

![Dashboard com os totais do estoque, os produtos com estoque baixo e as últimas movimentações](docs/dashboard.png)

> Projeto acadêmico desenvolvido para a **Atividade Extensionista II** da **UNINTER**. Os dados que aparecem nas imagens são fictícios.

## Sumário

- [Sobre o projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Telas](#telas)
- [Tecnologias](#tecnologias)
- [Como executar](#como-executar)
- [Testes](#testes)
- [Banco de dados](#banco-de-dados)
- [Privacidade](#privacidade)
- [Autoria](#autoria)

## Sobre o projeto

Muitos pequenos negócios controlam o estoque de cabeça, no caderno ou em planilhas. Com isso, é comum comprar o que já tem, deixar faltar o que mais vende e perder dinheiro com produto parado.

Este sistema reúne o essencial em poucas telas, com linguagem simples, para quem não tem experiência com sistemas de gestão.

O público principal são os pequenos empreendedores, mas qualquer pessoa pode usar: para organizar a despensa de casa, os materiais de um projeto ou os itens de uma associação, por exemplo.

### Objetivos de Desenvolvimento Sustentável

| ODS | Como o projeto contribui |
|---|---|
| **8 – Trabalho Decente e Crescimento Econômico** | Oferece uma ferramenta gratuita que ajuda pequenos empreendedores a organizar o negócio. |
| **12 – Consumo e Produção Responsáveis** | Mostra os saldos e avisa sobre o estoque baixo, favorecendo compras mais conscientes e menos desperdício. |

### Desenho Universal

- Situações identificadas por texto e cor, nunca só pela cor.
- Campos com rótulo visível e mensagens de erro em português.
- Telas que se adaptam ao computador e ao celular.

## Funcionalidades

- **Dashboard:** totais de produtos, estoque baixo, itens sem estoque e movimentações do dia.
- **Produtos:** cadastro com código, categoria, unidade de medida e estoque mínimo, com filtros por produto, categoria e status.
- **Movimentações:** entradas e saídas com saldo atualizado na hora, histórico completo e filtros por período, produto e tipo.
- **Proteção do saldo:** o sistema não deixa sair mais do que existe no estoque.
- **Dados separados por usuário:** cada pessoa vê somente os próprios produtos e movimentações.
- **Sugestões:** sugestões e problemas enviados pela tela viram *issues* neste repositório, sem o nome de quem enviou.
- **Registros de acesso:** lista das telas abertas, com exportação em PDF, visível somente para o administrador.
- **Conta:** cadastro, login, recuperação de senha, edição do perfil e exclusão da conta.

## Telas

### Produtos

![Lista de produtos com código, categoria, saldo, estoque mínimo e ações](docs/produtos.png)

### Movimentações

![Histórico de entradas e saídas com filtros por data, produto e tipo](docs/movimentacoes.png)

<details>
<summary><strong>Ver mais telas</strong></summary>

### Boas-vindas

![Mensagem exibida a quem acabou de se cadastrar, com os primeiros passos e o aviso de uso acadêmico](docs/boas-vindas.png)

### Registros de acesso (somente para o administrador)

Este item do menu não aparece para os demais usuários.

![Lista com usuário, tela e data de cada acesso](docs/registros-acesso.png)

### No celular

<img src="docs/celular.png" alt="Dashboard em uma tela estreita" width="320">

</details>

## Tecnologias

| Camada | Ferramentas |
|---|---|
| Back-end | PHP, Laravel 13, Laravel Breeze (autenticação) |
| Front-end | Blade, Bootstrap 5.3, jQuery, DataTables, Vite |
| Banco de dados | MySQL/MariaDB ou SQLite |
| Qualidade | PHPUnit, Laravel Pint |
| Integração | API do GitHub (criação de *issues*) |
| Envio de e-mails | [Brevo](https://www.brevo.com), por SMTP |
| Hospedagem | [Laravel Cloud](https://cloud.laravel.com), com banco MySQL |

## Como executar

### Requisitos

- PHP 8.3 ou superior, com as extensões `bcmath` e `pdo_sqlite` (ou `pdo_mysql`)
- [Composer](https://getcomposer.org)
- [Node.js](https://nodejs.org) 22.12 ou superior

### Instalação

```bash
git clone https://github.com/cehh01/projeto_estoque.git
cd projeto_estoque
composer run setup
php artisan db:seed
php artisan serve
```

Acesse <http://localhost:8000> e crie sua conta.

O comando `composer run setup` instala as dependências, cria o arquivo `.env`, prepara o banco e gera o CSS e o JavaScript. O `db:seed` cadastra as categorias de produtos.

### Usar MySQL ou MariaDB

Por padrão, o projeto usa SQLite, que não precisa de instalação. Para usar MySQL ou MariaDB, crie um banco vazio, altere o `.env` e rode `php artisan migrate --seed`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=estoque
DB_USERNAME=root
DB_PASSWORD=
```

### Configurações opcionais

| Variável do `.env` | Para que serve |
|---|---|
| `LINKEDIN_URL` | Link da publicação exibido na mensagem de boas-vindas. |
| `GITHUB_TOKEN` | Token com permissão de escrita somente em *Issues*. Sem ele, as sugestões ficam só no banco. |
| `GITHUB_REPOSITORIO` | Repositório que recebe as *issues*, no formato `usuario/repositorio`. |
| `MAIL_*` | Envio de e-mail da recuperação de senha. Sem configurar, o link é gravado em `storage/logs/laravel.log`. |

### Definir o administrador

O administrador é quem vê os registros de acesso. Depois de criar a conta, troque o e-mail abaixo pelo seu:

```bash
php artisan tinker --execute 'App\Models\User::where("email", "voce@example.com")->update(["admin" => true]);'
```

## Testes

```bash
php artisan test
```

Os testes cobrem as regras de saldo, a separação dos dados entre usuários, a validação dos formulários, o acesso do administrador e a autenticação. Eles usam um banco temporário e não fazem chamadas reais ao GitHub.

## Banco de dados

![Diagrama com as tabelas users, produtos, categorias, movimentacoes, registros_acesso e feedbacks](docs/diagrama.png)

O saldo de um produto só muda por meio de uma movimentação. Cada movimentação guarda o saldo anterior e o posterior, e o histórico não pode ser editado nem excluído pelas telas.

## Privacidade

- Os dados são usados somente para fins acadêmicos.
- O sistema registra o nome do usuário, as telas abertas e a data de cada acesso, para comprovar o uso no relatório do trabalho. O endereço IP não faz parte desse registro.
- As sugestões publicadas no GitHub não levam nome nem e-mail.
- Cada pessoa pode excluir a própria conta e os seus dados em **Meu perfil**. As sugestões já publicadas no GitHub permanecem lá.

## Autoria

Desenvolvido por **Cecilia Turcatto**

[![LinkedIn](https://img.shields.io/badge/LinkedIn-cecilia--turcatto-0A66C2)](https://www.linkedin.com/in/cecilia-turcatto)
[![GitHub](https://img.shields.io/badge/GitHub-cehh01-181717?logo=github&logoColor=white)](https://github.com/cehh01)
