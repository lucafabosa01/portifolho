// ===== Integração front-end <-> API Flask =====
const API_URL = "http://localhost:5000/mensagens";

const formulario = document.getElementById("formContato");
const listaMensagens = document.getElementById("listaMensagens");
const resultado = document.getElementById("resultado");

// GET: busca as mensagens reais do banco de dados
async function listarMensagens() {
    const resposta = await fetch(API_URL);

    if (!resposta.ok) {
        throw new Error("Erro ao listar mensagens (status " + resposta.status + ")");
    }

    return await resposta.json();
}

// POST: envia uma nova mensagem em JSON
async function cadastrarMensagem(dados) {
    const resposta = await fetch(API_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(dados),
    });

    const corpo = await resposta.json();

    if (!resposta.ok) {
        throw new Error(corpo.erro || "Erro ao cadastrar (status " + resposta.status + ")");
    }

    return corpo;
}

// Gera os elementos HTML da lista (textContent evita injeção de HTML)
function exibirMensagens(mensagens) {
    listaMensagens.replaceChildren();

    if (mensagens.length === 0) {
        const vazio = document.createElement("p");
        vazio.textContent = "Ainda não existem mensagens cadastradas.";
        listaMensagens.appendChild(vazio);
        return;
    }

    mensagens.forEach((m) => {
        const card = document.createElement("div");
        card.className = "sobre-texto";

        const titulo = document.createElement("h2");
        titulo.textContent = m.nome;
        card.appendChild(titulo);

        [
            ["E-mail", m.email],
            ["Mensagem", m.mensagem],
            ["Data", m.data_envio],
        ].forEach(([rotulo, valor]) => {
            const p = document.createElement("p");
            const forte = document.createElement("strong");
            forte.textContent = rotulo + ": ";
            p.appendChild(forte);
            p.appendChild(document.createTextNode(valor));
            card.appendChild(p);
        });

        listaMensagens.appendChild(card);
        listaMensagens.appendChild(document.createElement("br"));
    });
}

async function carregarMensagens() {
    try {
        const mensagens = await listarMensagens();
        exibirMensagens(mensagens);
    } catch (erro) {
        listaMensagens.textContent =
            "Não foi possível carregar as mensagens. Verifique se a API Flask está rodando.";
        console.error(erro);
    }
}

function mostrarResultado(texto, sucesso) {
    resultado.textContent = texto;
    resultado.style.color = sucesso ? "#16a34a" : "#dc2626";
}

if (formulario) {
    formulario.addEventListener("submit", async (evento) => {
        evento.preventDefault(); // não recarrega a página

        const dados = {
            nome: document.getElementById("nome").value.trim(),
            email: document.getElementById("email").value.trim(),
            mensagem: document.getElementById("mensagem").value.trim(),
        };

        const botao = formulario.querySelector('button[type="submit"]');

        try {
            botao.disabled = true;
            await cadastrarMensagem(dados);

            mostrarResultado("Mensagem enviada com sucesso!", true);
            formulario.reset();
            if (typeof limparEndereco === "function") limparEndereco();

            await carregarMensagens(); // atualiza a lista sem recarregar
        } catch (erro) {
            mostrarResultado("Erro: " + erro.message, false);
            console.error(erro);
        } finally {
            botao.disabled = false;
        }
    });
}

if (listaMensagens) {
    carregarMensagens();
}
