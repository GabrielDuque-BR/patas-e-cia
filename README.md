# Patas & Cia — Cuidado animal

Projeto acadêmico de Programação Web II. Pet shop fictício feito com PHP, HTML, CSS e JavaScript, sem frameworks.

## Como executar no GitHub
1. Abra o repositório em Code > Codespaces e crie um codespace na branch main.
2. O servidor PHP inicia automaticamente na porta 8000.
3. Abra a aba Ports (Portas) e clique no endereço da porta 8000.
4. Para compartilhar com o professor, altere a visibilidade dessa porta para Public e copie seu endereço.

Se o servidor não iniciar automaticamente, execute no terminal:
```bash
php -S 0.0.0.0:8000 router.php
```

Se já tiver um codespace antigo, atualize a branch main e use a opção Codespaces: Rebuild Container.

## Login de teste
- E-mail: admin@patasecia.com
- Senha: senha123

## Funcionalidades
Catálogo com busca, agendamentos, contato, painel administrativo, consulta de CEP, temperatura e atendimento virtual.

## Observações
- Use apenas dados fictícios: o painel tem credenciais de demonstração.
- O GitHub Pages não executa PHP.
- O endereço público do Codespaces só funciona enquanto o ambiente estiver ativo. A utilização está sujeita à cota e às configurações da conta.
- As APIs dependem de internet. O verificador automático do professor ainda precisa ser executado.
- Informe ao professor o auxílio recebido no desenvolvimento.

## Versão para o GitHub Pages (experimental)
Os arquivos na pasta `docs` executam o PHP no navegador via WebAssembly. Consulte `docs/LEIA-ME.md` para publicação e testes. Os registros e a sessão são locais; use dados fictícios. Não substitui um servidor PHP para produção.
