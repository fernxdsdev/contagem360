# Contagem 360

Portal que reúne eventos, notícias, turismo e comércio da cidade de Contagem (MG). Projeto acadêmico desenvolvido em equipe no curso de Análise e Desenvolvimento de Sistemas (ADS).

> Projeto de estudo, sem vínculo com a prefeitura. Os dados de contato exibidos nas páginas são fictícios.

## Tecnologias

- HTML5, CSS3 e JavaScript
- Bootstrap 5 e Bootstrap Icons
- PHP
- jQuery, jQuery Validation e jQuery Mask

## O que o projeto tem

- Landing page com apresentação do portal
- Formulário de cadastro de eventos com validação dos campos
- Painel com cadastros de produtos, clientes e funcionários
- Rotas em PHP e página 404 personalizada
- Controllers em PHP que validam os dados e respondem em JSON
- Classe `Validator` e funções auxiliares reutilizáveis

## Estrutura

```text
assets/        CSS, JavaScript e imagens das páginas
config/        Constantes do sistema
controllers/   Recebem e validam os dados dos formulários
layout/        Cabeçalho e rodapé das páginas internas
libs/          Funções auxiliares e classe Validator
views/         Páginas exibidas ao usuário
index.php      Entrada da aplicação
routes.php     Mapa de páginas
```

A organização é inspirada no padrão MVC. Os detalhes estão em [documentacao_resumida.md](documentacao_resumida.md).

## Como executar

Com o PHP instalado, rode na pasta do projeto:

```bash
php -S localhost:8000
```

Depois acesse `http://localhost:8000/index.php`. Para ver a versão estática, abra o `index.html` no navegador.

## Situação atual

Projeto em desenvolvimento. Próximos passos:

- [ ] Autenticação e sessão (o login atual é apenas demonstrativo)
- [ ] Banco de dados e models
- [ ] Conteúdo da página de notícias

## Equipe

- **Bryan Fernandes** ([@fernxdsdev](https://github.com/fernxdsdev)): estrutura inicial do projeto e primeira versão da página principal (HTML e CSS)
- [@samambaiabr](https://github.com/samambaiabr): cadastro de eventos e login
- **Gladson Viana**: estrutura em PHP e integração das páginas
