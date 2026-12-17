# Patas & Cia — Cuidado animal

Projeto de conclusão da disciplina de Programação Web II. O Patas & Cia é um pet shop fictício, criado para praticar os conteúdos de PHP, HTML, CSS e JavaScript vistos nas aulas.

O objetivo é facilitar a consulta dos serviços, o agendamento de atendimentos e o contato com a loja. A equipe pode consultar os agendamentos e as mensagens na área administrativa.

## Site

[Acessar o Patas & Cia](https://gabrielduque-br.github.io/patas-e-cia/?v=3)

## Funcionalidades

- Página inicial com saudação, data, ano de fundação, situação de funcionamento e temperatura atual.
- Catálogo de seis serviços, com busca por nome e filtro por categoria.
- Agendamento com escolha de data, horário e serviço, conferência dos dados e bloqueio de horários indisponíveis.
- Confirmação de agendamento com link para o WhatsApp.
- Formulário de contato e consulta de endereço pelo CEP.
- Área administrativa com login, lista de agendamentos e mensagens.
- Mel, assistente virtual que responde a perguntas sobre horários, preços, endereço e agendamento.

## Tecnologias e conteúdos utilizados

- HTML: estrutura das páginas e formulários.
- CSS: cores, organização e adaptação a telas menores.
- PHP: variáveis, condições, laços, arrays, funções, GET, POST, validação, arquivos JSON e sessões.
- JavaScript: menu para telas pequenas e suporte à demonstração online.
- APIs: ViaCEP para endereços e Open-Meteo para temperatura.

## Principais arquivos

| Arquivo | Função |
| --- | --- |
| `index.php` | Página inicial |
| `dados.php` | Informações da loja, serviços e usuário de teste |
| `funcoes.php` | Funções usadas pelas páginas |
| `cabecalho.php` e `rodape.php` | Partes comuns do site |
| `servicos.php` | Busca e catálogo |
| `agendar.php` | Validação e registro de agendamentos |
| `contato.php` | Mensagens e consulta de CEP |
| `login.php`, `admin.php` e `sair.php` | Acesso e painel da equipe |
| `atendimento.php` | Conversa com a Mel |
| `gerar-hash.php` | Gera o hash da senha de teste |
| `style.css` e `script.js` | Aparência e menu |
| `dados/` | Arquivos JSON de registros |
| `router.php` | Bloqueia acesso direto aos registros no servidor local |
| `docs/` | Versão de demonstração para o GitHub Pages |

## Acesso administrativo de teste

- E-mail: `admin@patasecia.com`
- Senha: `senha123`

## Como executar

A demonstração online está no GitHub Pages. Nela, o PHP é executado no navegador por um motor WebAssembly. Os dados de teste ficam no próprio navegador e podem ser apagados pelo botão **Limpar dados de teste**. Por isso, não são compartilhados entre computadores.

Para executar o PHP normalmente, abra o terminal na pasta do projeto, com PHP 8 instalado, e digite:

```bash
php -S localhost:8000 router.php
```

Depois acesse `http://localhost:8000`. Os registros serão gravados nos arquivos JSON da pasta `dados/`.

O site é uma demonstração acadêmica, com informações fictícias. Use dados de teste nos formulários.
