# Versão de avaliação no GitHub Pages

A aplicação original permanece em PHP na raiz do repositório. Esta pasta carrega os mesmos arquivos PHP em um interpretador WebAssembly no navegador, abordagem também utilizada pela IDE da disciplina. A biblioteca php-wasm 0.2.0 é carregada via jsDelivr; o site e seu código são hospedados pelo GitHub Pages.

Os agendamentos e mensagens são gravados em JSON pelo PHP e conservados no localStorage deste navegador. A sessão é conservada no sessionStorage. Nenhum registro é compartilhado entre visitantes. O login é apenas demonstrativo: não existe isolamento de segurança de um servidor remoto. Use dados fictícios. As APIs são consultadas pelo navegador e dependem de CORS e conectividade.

## Publicação
Em Settings > Pages, escolha Deploy from a branch, main, /docs. No GitHub Free, o repositório deve ser público para utilizar Pages. Não exponha informações pessoais. A URL esperada é https://gabrielduque-br.github.io/patas-e-cia/.

## Validação
Teste a busca por VACINAÇÃO/vacinacao, domingo e horários passados, agendamento futuro, repetição, contato, login/logout, chatbot e APIs. A versão WebAssembly é experimental até passar nos testes em um navegador real. O PHP nativo continua disponível no Codespaces.

## Atualização
Ao modificar o PHP original, atualize também o arquivo arquivos.json nesta pasta com o conteúdo dos arquivos correspondentes.