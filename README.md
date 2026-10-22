# Meu Mundo — Integração Front-end + API Flask

Site pessoal (HTML/CSS/JS) integrado a uma API Flask que usa o banco MySQL `meu_mundo`.

## Planejamento da integração

| O que decidir | Minha escolha | Trecho de código relacionado |
|---|---|---|
| Rota da API (GET) | `/mensagens` | `fetch('http://localhost:5000/mensagens')` |
| Rota da API (POST) | `/mensagens` | `fetch(API_URL, { method: 'POST', headers, body: JSON.stringify(dados) })` |
| Campos do formulário de cadastro | nome, e-mail, mensagem | `pages/contato.html` |
| Mensagem exibida após o cadastro | "Mensagem enviada com sucesso!" | `mostrarResultado(...)` em `js/script.js` |

## Como rodar

1. Crie o banco: execute `banco/banco.sql` no MySQL (tabela `mensagens`).
2. Ajuste usuário/senha do MySQL em `api/app.py` (`DB_CONFIG`) se necessário.
3. Instale e rode a API:
   ```
   cd api
   pip install -r requirements.txt
   python app.py
   ```
   A API sobe em `http://localhost:5000`.
4. Abra `pages/contato.html` no navegador (ou com Live Server). Envie uma mensagem: ela aparece na lista abaixo do formulário sem recarregar a página.

## Requisitos atendidos

- CORS ativado: `CORS(app)` em `api/app.py`
- GET `/mensagens` exibindo os dados reais do banco (`listarMensagens`)
- Formulário → POST `/mensagens` com `Content-Type: application/json` e `JSON.stringify`
- Lista atualizada após o cadastro (`carregarMensagens()`), sem recarregar
- Erros tratados com `try/catch` (front) e respostas 400/500 (API)
