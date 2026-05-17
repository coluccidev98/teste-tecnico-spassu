# Teste Técnico Spassu - Cadastro de Livros

## Contexto

Teste técnico feito para a vaga de Desenvolvedor Fullstack Sr/Especialista Twig da Spassu.
A aplicação desenvolvida foi um CRUD de cadastro de livros com uma página de relatório,
foi feito o desenvolvimento mobile-first da aplicação e toda a arquitetura Back + Front-End.
Foi utilizada toda a stack do framework Symfony (https://symfony.com/) como base para a aplicação. 

## Tecnologias utilizadas

#### Back-End

- Banco de dados: mariadb:11.8  
- PHP 8.4 (https://www.php.net/)
- Symfony (https://symfony.com/)
- Doctrine/ORM (https://www.doctrine-project.org/)

#### Front-End

- Twig (https://twig.symfony.com/)
- SASS/SCSS (Pre-processador de CSS) (https://sass-lang.com/)
- Bootstrap (https://getbootstrap.com/)
- Symfony Stimulus Bundle (https://ux.symfony.com/stimulus)
- Font-Awesome (https://fontawesome.com/)

#### Auxiliares

- DDEV (https://ddev.com/)
- Composer (https://getcomposer.org/)
- NPM (https://www.npmjs.com/)
- Symfony Webpack Encore (https://symfony.com/doc/current/frontend/encore/index.html)

## Instalação

- Clone o repositório: https://github.com/coluccidev98/teste-tecnico-spassu
- Entre na pasta `cadastro-de-livros`
- Inicie os containêres com ddev: `ddev start`
- Instale as dependências do Back-End: `ddev composer install`
- Instale as dependências do Front-End e compile: `ddev npm install` e `ddev npm run dev`
- Caso necessário, rode `ddev php bin/console doctrine:database:create` para criar um banco de dados do zero.
- Rode as migrações necessárias: `ddev php bin/console doctrine:migrations:migrate`
- Crie a view dos relatórios no banco: `ddev mysql < database/views/vw_report_books_by_author.sql` ou `./scripts/setup-db.sh`
- Inicie a aplicação no seu navegador com `ddev launch` ou acesse `https://cadastro-de-livros.ddev.site/`

#### Reinstalando o banco

Caso tenha problemas com o banco de dados, rode esses quatro comando no ddev:

- 1: `ddev php bin/console doctrine:database:drop --force --if-exists`
- 2: `ddev php bin/console doctrine:database:create`
- 3: `ddev php bin/console doctrine:migrations:migrate -n`
- 4: `ddev mysql < database/views/vw_report_books_by_author.sql`

## Processo de desenvolvimento (Resumo)

Foi feito o desenvolvimento alternando entre o Back-End e o Front-End, conforme as necessidades mais prioritárias para a criação da aplicação. A seguir um resumo dos passos:

1. **Estruturação do projeto**: Foi feita toda a estruturação inicial do projeto (criação de repositório, setup dos arquivos, gerenciadores de pacotes, decisão sobre tecnologias a utilizar, design do front, etc.). Nesta etapa foi decidido o escopo do teste para cumprir os requisitos no prazo disponível, o foco do desenvolvimento e a estrutura geral.

2. **Criação dos componentes básicos do Front-End**: Em seguida foi feita a criação dos componentes básicos do Front, como Header, Footer, Menu e toda a estrutura de arquivos, cores, layout, que daria andamento ao resto do projeto.

3. **Criação do CRUD, Relatórios e Ajustes finos de organização**: O próximo passo foi o trabalho pesado no Back-End para a criação do CRUD. Entities para cada tipo de conteúdo, Forms, modelo de gerenciar conteúdo inspirado no Drupal (https://new.drupal.org/home), integração com templates no Front, reestruturação dos arquivos e refinamento da organização dos mesmos, etc. O foco integral foi manter a aplicação estruturada, organizada e funcional seguindo os requisitos do teste, ao mesmo tempo que se mantinha simples no que precisava e assim ficaria pronta dentro do prazo estipulado.

4. **Documentação e testes**: Por último foi feita a documentação e testes manuais simples de fluxo, erros e instalação do projeto, para garantir a funcionalidade do mesmo.