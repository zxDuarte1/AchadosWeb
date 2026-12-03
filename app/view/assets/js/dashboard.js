const porId = (id) => document.getElementById(id);
const formulario = porId("cadastro-objeto");
const dialogo = porId("analise-solicitacao");
const listaSolicitacoes = porId("lista-solicitacoes");
const chaveSessao = "achadosweb-painel-demo-v1";
const estado = JSON.parse(sessionStorage.getItem(chaveSessao) || '{"objetos":[],"decisoes":{}}');

const pedidos = [
    { id: "mochila", objeto: "Mochila azul", nome: "Maria Souza", vinculo: "Estudante", contato: "maria@example.com", motivo: "Tem uma fita azul na alça e um caderno de matemática no bolso da frente." },
    { id: "fone", objeto: "Fone de ouvido", nome: "João Silva", vinculo: "Estudante", contato: "joao@example.com", motivo: "Tem uma pequena marca na haste esquerda. Esqueci o fone no Bloco B." },
    { id: "chaves", objeto: "Chave com chaveiro", nome: "Ana Costa", vinculo: "Servidora", contato: "ana@example.com", motivo: "O molho tem cinco chaves, duas douradas e um aro de metal." }
];
const situacoes = { aprovada: "Aprovada · Objeto reservado", rejeitada: "Recusada" };
let pedidoSelecionado;

function elemento(tag, texto, classe) {
    const item = document.createElement(tag);
    item.textContent = texto;
    if (classe) item.className = classe;
    return item;
}

function salvarEstado() {
    sessionStorage.setItem(chaveSessao, JSON.stringify(estado));
}

function renderizarPedidos() {
    listaSolicitacoes.replaceChildren();
    let pendentes = 0;
    let reservados = 0;
    let recusados = 0;
    for (const pedido of pedidos) {
        const decisao = estado.decisoes[pedido.id];
        if (!decisao) pendentes++;
        if (decisao === "aprovada") reservados++;
        if (decisao === "rejeitada") recusados++;

        const linha = elemento("article", "", "solicitacao-item");
        const resumo = elemento("div", "");
        resumo.append(elemento("h3", pedido.objeto), elemento("p", pedido.nome + " · " + (situacoes[decisao] || "Pendente")));
        const botao = elemento("button", decisao ? "Ver análise" : "Analisar", "botao-pequeno botao-verde");
        botao.type = "button";
        botao.dataset.pedido = pedido.id;
        botao.addEventListener("click", () => abrirPedido(pedido));
        linha.append(resumo, botao);
        listaSolicitacoes.append(linha);
    }
    porId("total-pendentes").textContent = pendentes;
    porId("total-reservados").textContent = 2 + reservados;
    porId("total-disponiveis").textContent = 12 + estado.objetos.length + recusados;
}

function abrirPedido(pedido) {
    pedidoSelecionado = pedido;
    const decisao = estado.decisoes[pedido.id];
    porId("analise-objeto").textContent = pedido.objeto;
    porId("analise-solicitante").textContent = pedido.nome;
    porId("analise-contato").textContent = pedido.contato;
    porId("analise-vinculo").textContent = pedido.vinculo;
    porId("analise-status").textContent = situacoes[decisao] || "Pendente";
    porId("analise-justificativa").textContent = pedido.motivo;
    porId("aprovar-solicitacao").hidden = Boolean(decisao);
    porId("recusar-solicitacao").hidden = Boolean(decisao);
    dialogo.returnValue = "";
    dialogo.showModal();
}

dialogo.addEventListener("close", () => {
    const decisao = dialogo.returnValue;
    const pedido = pedidoSelecionado;
    if (!Object.hasOwn(situacoes, decisao) || estado.decisoes[pedido.id]) return;

    estado.decisoes[pedido.id] = decisao;
    const mensagem = porId("mensagem-analise");
    try {
        salvarEstado();
    } catch {
        delete estado.decisoes[pedido.id];
        mensagem.textContent = "Não foi possível salvar a decisão nesta aba.";
        return;
    }
    mensagem.textContent = pedido.objeto + " · " + situacoes[decisao];
    renderizarPainel();
    listaSolicitacoes.querySelector('[data-pedido="' + pedido.id + '"]').focus();
});

function renderizarPainel() {
    renderizarPedidos();
    const lista = porId("lista-objetos");
    lista.replaceChildren();
    porId("objetos-cadastrados").hidden = estado.objetos.length === 0;
    for (const objeto of estado.objetos) {
        const item = elemento("li", "");
        if (objeto.foto) {
            const imagem = document.createElement("img");
            imagem.src = objeto.foto;
            imagem.alt = objeto.nome;
            item.append(imagem);
        }
        const dados = elemento("div", "");
        const data = objeto.data.split("-").reverse().join("/");
        dados.append(elemento("strong", objeto.nome), elemento("p", [objeto.categoria, objeto.local, data].join(" · ")), elemento("p", objeto.descricao));
        item.append(dados);
        lista.append(item);
    }

    const historico = porId("historico-demo");
    historico.replaceChildren();
    for (const [id, decisao] of Object.entries(estado.decisoes).reverse()) {
        const pedido = pedidos.find((item) => item.id === id);
        historico.append(elemento("p", pedido.objeto + " · " + situacoes[decisao], "linha-historico"));
    }
    for (const objeto of estado.objetos) {
        historico.append(elemento("p", "Objeto cadastrado · " + objeto.nome, "linha-historico"));
    }
}

const hoje = new Date();
hoje.setMinutes(hoje.getMinutes() - hoje.getTimezoneOffset());
porId("objeto-data").max = hoje.toISOString().slice(0, 10);
porId("objeto-data").value = porId("objeto-data").max;

function lerFoto(foto) {
    return new Promise((resolve, reject) => {
        const leitor = new FileReader();
        leitor.onload = () => resolve(leitor.result);
        leitor.onerror = reject;
        leitor.readAsDataURL(foto);
    });
}

formulario.addEventListener("submit", async (evento) => {
    evento.preventDefault();
    const campos = new FormData(formulario);
    const mensagem = porId("mensagem-cadastro");
    const objeto = {};
    for (const campo of ["nome", "categoria", "local", "data", "descricao"]) {
        objeto[campo] = campos.get(campo).trim();
    }
    if (Object.values(objeto).some((valor) => !valor)) {
        mensagem.textContent = "Preencha todos os campos obrigatórios.";
        return;
    }
    const foto = campos.get("foto");
    if (foto.size && (!["image/jpeg", "image/png", "image/webp"].includes(foto.type) || foto.size > 1024 * 1024)) {
        mensagem.textContent = "Escolha uma foto JPG, PNG ou WebP de até 1 MB.";
        return;
    }

    const botao = formulario.querySelector('button[type="submit"]');
    botao.disabled = true;
    try {
        objeto.foto = foto.size ? await lerFoto(foto) : "";
        estado.objetos.unshift(objeto);
        try {
            salvarEstado();
        } catch (erro) {
            estado.objetos.shift();
            throw erro;
        }
        formulario.reset();
        porId("objeto-data").value = porId("objeto-data").max;
        mensagem.textContent = objeto.nome + " foi cadastrado nesta demonstração.";
        renderizarPainel();
    } catch {
        mensagem.textContent = "Não foi possível salvar. Tente novamente com uma foto menor ou sem foto.";
    } finally {
        botao.disabled = false;
    }
});

renderizarPainel();
