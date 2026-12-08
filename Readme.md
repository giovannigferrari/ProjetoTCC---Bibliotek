**MANUAL DO DESENVOLVEDOR**

**Bibliotek --- Sistema de Gerenciamento de Biblioteca Escolar**

Projeto: Bibliotek

Instituição: Etec Profª Ermelinda Giannini Teixeira

Curso: Técnico em Desenvolvimento de Sistemas Integrado ao Ensino Médio

Versão do documento: 1.0

# 1. Visão Geral e Arquitetura {#visão-geral-e-arquitetura}

## 1.1 Objetivo do sistema {#objetivo-do-sistema}

O Bibliotek é um sistema web desenvolvido para auxiliar no gerenciamento de bibliotecas escolares, oferecendo recursos para organização do acervo, controle de empréstimos e devoluções de livros e armazenamento digital de Trabalhos de Conclusão de Curso (TCCs). O sistema busca solucionar problemas relacionados à falta de organização dos processos bibliotecários, à dificuldade de acesso às informações e à sobrecarga dos responsáveis pela biblioteca. Por meio de uma interface para alunos e administradores, permite consultar livros, acompanhar empréstimos e disponibilizar trabalhos acadêmicos para futuras turmas.

## 1.2 Stack tecnológica {#stack-tecnológica}

| Tecnologia | Utilização |
|----|----|
| PHP | Linguagem do back-end. |
| Laravel | Framework para rotas, controllers, models e acesso a dados. |
| Bootstrap | Framework de interface e estilização. |
| Blade | Sistema de templates do Laravel. |
| MySQL | Banco de dados relacional. |
| HTML, CSS e JavaScript | Estrutura, apresentação e interações da interface. |

Versões identificadas no ambiente anteriormente utilizado: Laravel 13.23.0 e PHP 8.3 ou superior. As versões de MySQL, Bootstrap e eventuais dependências Node.js devem ser confirmadas nos arquivos de configuração do projeto.

## 1.3 Arquitetura {#arquitetura}

O sistema segue a arquitetura MVC do Laravel. O navegador envia requisições HTTP; as rotas encaminham para controllers, que aplicam as regras de negócio e utilizam models/Eloquent para consultar ou atualizar o MySQL. Os dados são apresentados por views Blade com componentes Bootstrap.

> Usuário (aluno/administrador) → Navegador/Blade + Bootstrap → Rotas e Controllers Laravel → Models/Eloquent → MySQL

Não há integração com APIs externas confirmada nas informações disponíveis. Se houver, registrar aqui o serviço, sua finalidade e credenciais/configuração (sem expor segredos).

# 2. Configuração do Ambiente (Setup) {#configuração-do-ambiente-setup}

## 2.1 Pré-requisitos {#pré-requisitos}

- PHP 8.3 ou versão compatível com o projeto, com extensões exigidas pelo Laravel (incluindo PDO MySQL, OpenSSL, Mbstring e XML).

- Composer para dependências PHP.

- MySQL para o banco de dados.

- Git para controle de versão.

- Node.js e NPM, caso o projeto utilize Vite ou dependências front-end.

- Navegador atualizado.

## 2.2 Instalação {#instalação}

Os comandos abaixo são um roteiro padrão. Substitua a URL pelo endereço real do repositório e confirme o nome da pasta.

> git clone URL_DO_REPOSITORIO
>
> cd ProjetoTCC
>
> composer install
>
> cp .env.example .env
>
> php artisan key:generate
>
> php artisan migrate
>
> npm install (se aplicável)
>
> npm run build (se aplicável)
>
> php artisan serve

Por padrão, o servidor local fica disponível em http://127.0.0.1:8000.

## 2.3 Variáveis de ambiente {#variáveis-de-ambiente}

O arquivo .env concentra configurações locais. Exemplo mínimo a ajustar conforme .env.example:

> APP_NAME=Bibliotek\
> APP_ENV=local\
> APP_KEY=\
> APP_DEBUG=true\
> APP_URL=http://127.0.0.1:8000\
> \
> DB_CONNECTION=mysql\
> DB_HOST=127.0.0.1\
> DB_PORT=3306\
> DB_DATABASE=bibliotek\
> DB_USERNAME=root\
> DB_PASSWORD=\
> \
> SESSION_DRIVER=file\
> CACHE_STORE=file

| Chave | Finalidade |
|----|----|
| APP_NAME | Nome da aplicação. |
| APP_ENV | Ambiente, por exemplo local ou production. |
| APP_KEY | Chave de segurança gerada por artisan key:generate. |
| APP_DEBUG | Exibe detalhes de erro; deve ser false em produção. |
| APP_URL | URL base da aplicação. |
| DB_CONNECTION / DB_HOST / DB_PORT | Driver e endereço do banco. |
| DB_DATABASE / DB_USERNAME / DB_PASSWORD | Banco e credenciais MySQL. |
| SESSION_DRIVER / CACHE_STORE | Mecanismos de sessão e cache. |

Para testes locais, use um banco de desenvolvimento e credenciais próprias da máquina. Não versionar .env nem compartilhar senhas. Valores reais devem ser conferidos no .env.example.

## 2.4 Execução e testes {#execução-e-testes}

> php artisan serve
>
> php artisan test
>
> php artisan optimize:clear
>
> php artisan migrate:status

O comando de testes executa os testes automatizados existentes. Caso ainda não existam, será necessário criá-los.

# 3. Estrutura de Pastas {#estrutura-de-pastas}

> ProjetoTCC/\
> ├── app/Http/Controllers/ \# Controllers (ex.: UsuarioHistoricoController, AdminEmprestimoController)\
> ├── app/Models/ \# Models (ex.: Livro, Reserva)\
> ├── database/migrations/ \# Estrutura e alterações do banco\
> ├── database/seeders/ \# Dados iniciais/de teste, se existentes\
> ├── resources/views/ \# Templates Blade\
> │ ├── layouts/ \# Layout compartilhado\
> │ ├── usuario/ \# Área do usuário (historico, navbar, sidebar)\
> │ └── admin/ \# Área administrativa (emprestimos)\
> ├── routes/web.php \# Rotas web\
> ├── public/ \# Arquivos públicos\
> ├── storage/ \# Logs e arquivos gerados\
> ├── tests/ \# Testes automatizados\
> ├── .env.example \# Modelo de configuração\
> ├── composer.json \# Dependências PHP\
> ├── package.json \# Dependências JS, se utilizado\
> └── artisan \# CLI do Laravel

A listagem é representativa, baseada nos arquivos conhecidos; conferir a árvore completa no repositório.

# 4. Regras de Negócio e Fluxos Críticos {#regras-de-negócio-e-fluxos-críticos}

## 4.1 Gerenciamento do acervo {#gerenciamento-do-acervo}

O cadastro de livros contempla informações como título, autor, categoria/gênero e quantidade. A disponibilidade deve ser considerada nas operações de reserva e empréstimo.

## 4.2 Reservas e empréstimos {#reservas-e-empréstimos}

| Campo em reservas | Descrição                                               |
|-------------------|---------------------------------------------------------|
| id_reserva        | Identificador da reserva.                               |
| id_livro          | Livro associado.                                        |
| id_usuario        | Usuário associado.                                      |
| data_reserva      | Data de registro.                                       |
| data_devolucao    | Data prevista ou registrada para devolução.             |
| status_reserva    | Estado da reserva; valor padrão identificado: Pendente. |

Estados identificados incluem Pendente e Cancelada. Os demais estados e as regras exatas de empréstimo/devolução devem ser confirmados no código.

## 4.3 Concorrência {#concorrência}

A implementação de reservas utiliza transações e lockForUpdate. Esse bloqueio ajuda a evitar que operações simultâneas alterem o mesmo registro de forma inconsistente. Em caso de erro, a transação deve ser revertida.

> Iniciar transação → consultar registro com lockForUpdate → validar → alterar → confirmar; em erro, rollback.

## 4.4 Histórico e permissões {#histórico-e-permissões}

A página de histórico do usuário utiliza UsuarioHistoricoController e a view usuario.historico. As consultas devem limitar os registros ao usuário autenticado. O sistema possui áreas de usuário e administrador; as permissões efetivas devem ser verificadas nas rotas, middlewares e mecanismos de autenticação.

## 4.5 Banco de dados e migrations {#banco-de-dados-e-migrations}

| Tabela identificada | Finalidade geral                                     |
|---------------------|------------------------------------------------------|
| users               | Autenticação padrão do Laravel.                      |
| administradors      | Dados administrativos.                               |
| usuarios            | Dados dos usuários da biblioteca.                    |
| livros              | Acervo.                                              |
| tccs                | Trabalhos acadêmicos.                                |
| favoritos           | Livros favoritos.                                    |
| reservas            | Reservas e operações relacionadas.                   |
| cache / jobs        | Recursos internos do Laravel, conforme configuração. |

Relacionamento principal simplificado: usuarios (1) --- (N) reservas (N) --- (1) livros. As tabelas tccs e favoritos também fazem parte do sistema; suas chaves e relações precisam ser confirmadas nas migrations.

> php artisan migrate
>
> php artisan migrate:status
>
> php artisan migrate:rollback

Atenção: php artisan migrate:fresh apaga e recria as tabelas. Usar somente em ambiente descartável de desenvolvimento/teste.

# 5. Padrões de Código e Contribuição {#padrões-de-código-e-contribuição}

## 5.1 Organização {#organização}

- Manter a separação MVC: controllers para requisições, models para dados e views para apresentação.

- Usar nomes claros e consistentes; evitar duplicação.

- Validar dados antes de persistir.

- Reutilizar layouts e componentes Blade.

- Conferir composer.json para identificar ferramentas de lint/formatação realmente instaladas.

## 5.2 Git {#git}

Sugestão de nomes de branches:

> feature/nome-da-funcionalidade\
> fix/nome-da-correcao\
> docs/nome-da-documentacao

Sugestão de commits no padrão Conventional Commits:

> feat: adiciona histórico de empréstimos\
> fix: corrige validação de reservas\
> docs: atualiza manual do desenvolvedor\
> refactor: reorganiza controller de livros\
> test: adiciona testes para reservas

Antes de integrar uma alteração: testar localmente, executar os testes disponíveis, descrever a mudança no Pull Request, solicitar revisão e resolver conflitos.

# 6. Deploy e Monitoramento {#deploy-e-monitoramento}

## 6.1 Pipeline de CI/CD {#pipeline-de-cicd}

> Desenvolvimento → Commit Git → Revisão → Testes → Homologação → Validação → Produção

Este fluxo é uma proposta. A ferramenta de CI/CD, hospedagem e processo de publicação utilizados pelo Bibliotek ainda precisam ser confirmados.

## 6.2 Preparação para produção {#preparação-para-produção}

- Configurar variáveis de ambiente e credenciais de produção.

- Definir APP_DEBUG=false.

- Executar migrations autorizadas e verificar arquivos/permissões.

- Testar autenticação, autorização e operações principais.

- Configurar backups e testar restauração.

> php artisan config:cache
>
> php artisan route:cache
>
> php artisan view:cache

## 6.3 Logs e erros {#logs-e-erros}

O Laravel registra logs, por padrão, em storage/logs/laravel.log. Eles auxiliam na investigação de erros de execução, conexão com banco, autenticação e operações de reserva. Monitoramento externo não foi confirmado.

## 6.4 Backup {#backup}

Definir periodicidade de backup do banco e dos arquivos necessários à aplicação, além de um procedimento documentado de recuperação.

# 7. Considerações Finais {#considerações-finais}

Este manual descreve a arquitetura, instalação, organização e regras conhecidas do Bibliotek. Informações como versões definitivas de dependências, estrutura completa do banco, permissões, hospedagem e CI/CD devem ser revisadas diretamente no repositório e atualizadas conforme a versão final do sistema.
