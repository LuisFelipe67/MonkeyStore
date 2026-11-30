
const clientes = [
    {
        id: "001",
        nome: "Vinicius Mendes",
        email: "vinicius@gmail.com",
        data: "2026-11-09",
        hora: "14:32",
        ativo: true,
        foto: ""
    },
    {
        id: "002",
        nome: "Lucas Ferreira",
        email: "lucasferreira@email.com",
        data: "2026-11-08",
        hora: "19:21",
        ativo: true,
        foto: ""
    },
    {
        id: "003",
        nome: "Maria",
        email: "maria@email.com",
        data: "2026-11-07",
        hora: "16:45",
        ativo: true,
        foto: ""
    },
    {
        id: "004",
        nome: "Rafael Santos",
        email: "rafasantos@email.com",
        data: "2026-11-06",
        hora: "12:18",
        ativo: true,
        foto: ""
    },
    {
        id: "005",
        nome: "Ana",
        email: "ana@email.com",
        data: "2026-11-09",
        hora: "14:32",
        ativo: true,
        foto: ""
    }
];

const modal = document.getElementById("modal");
const lista = document.getElementById("lista-clientes");
const statusCliente = document.getElementById("status");
const textoStatus = document.getElementById("texto-status");

let clienteSelecionado = null;
let fotoSelecionada = "";

// MOSTRAR CLIENTES

function mostrarClientes() {

    lista.innerHTML = "";

    const pesquisa = document
        .getElementById("pesquisar")
        .value.toLowerCase();

    const filtro = document
        .getElementById("filtro-status").value;

    const filtrados = clientes.filter(cliente => {

        const correspondePesquisa =
            cliente.nome.toLowerCase().includes(pesquisa) ||
            cliente.email.toLowerCase().includes(pesquisa) ||
            ("#" + cliente.id).includes(pesquisa);

        const status = cliente.ativo ? "Ativo" : "Inativo";

        return correspondePesquisa &&
            (filtro === "todos" || filtro === status);

    });

    filtrados.forEach(cliente => {

        const linha = document.createElement("tr");

        const data = cliente.data
            .split("-")
            .reverse()
            .join("/");

        linha.innerHTML = `
            <td></td>

            <td>
                <div class="nome-cliente">
                    <div class="avatar-cliente"></div>
                    <span class="nome"></span>
                </div>
            </td>

            <td></td>
            <td></td>

            <td>
                <span class="status ${cliente.ativo ? "" : "inativo"}">
                    ● ${cliente.ativo ? "Ativo" : "Inativo"}
                </span>
            </td>

            <td>
                <div class="acoes">

                    <button class="editar" title="Editar cliente">
                        <i class="fa-solid fa-pencil"></i>
                    </button>

                    <button class="excluir" title="Excluir cliente">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>

                </div>
            </td>
        `;

        linha.cells[0].textContent = "#" + cliente.id;

        linha.querySelector(".nome").textContent =
            cliente.nome.split(" ")[0];

        linha.cells[2].textContent = cliente.email;

        linha.cells[3].textContent =
            data + " às " + cliente.hora;

        const avatar = linha.querySelector(".avatar-cliente");

        if (cliente.foto) {

            const img = document.createElement("img");
            img.src = cliente.foto;
            img.alt = "Foto do cliente";
            avatar.appendChild(img);

        } else {

            avatar.textContent = cliente.nome.charAt(0);

        }

        linha.querySelector(".editar").onclick = function () {
            abrirModal(cliente.id);
        };

        linha.querySelector(".excluir").onclick = function () {
            excluirCliente(cliente.id);
        };

        lista.appendChild(linha);

    });

    document.getElementById("quantidade").textContent =
        `Mostrando ${filtrados.length} de ${clientes.length} clientes`;

}

// ABRIR MODAL

function abrirModal(id) {

    clienteSelecionado = clientes.find(
        cliente => cliente.id === id
    );

    if (!clienteSelecionado) return;

    document.getElementById("nome").value =
        clienteSelecionado.nome;

    document.getElementById("email").value =
        clienteSelecionado.email;

    document.getElementById("data").value =
        clienteSelecionado.data;

    statusCliente.checked = clienteSelecionado.ativo;

    fotoSelecionada = clienteSelecionado.foto;

    document.getElementById("foto").value = "";

    atualizarFoto();
    atualizarStatus();

    modal.classList.add("aberto");

    document.body.style.overflow = "hidden";

}

// FECHAR MODAL

function fecharModal() {

    modal.classList.remove("aberto");

    document.body.style.overflow = "";

}

// FECHAR AO CLICAR FORA

modal.addEventListener("click", function(evento) {

    if (evento.target === modal) {
        fecharModal();
    }

});

// FECHAR COM ESC

document.addEventListener("keydown", function(evento) {

    if (evento.key === "Escape") {
        fecharModal();
    }

});

// ATUALIZAR STATUS

function atualizarStatus() {

    if (statusCliente.checked) {

        textoStatus.textContent = "Ativo";
        textoStatus.style.color = "#00df20";

    } else {

        textoStatus.textContent = "Inativo";
        textoStatus.style.color = "#ff3030";

    }

}

statusCliente.addEventListener("change", atualizarStatus);

// ATUALIZAR FOTO

function atualizarFoto() {

    const imagem = document.getElementById("foto-preview");
    const icone = document.getElementById("icone-perfil");

    if (fotoSelecionada) {

        imagem.src = fotoSelecionada;
        imagem.hidden = false;
        icone.style.display = "none";

    } else {

        imagem.removeAttribute("src");
        imagem.hidden = true;
        icone.style.display = "";

    }

}

// ALTERAR FOTO

document.getElementById("foto").addEventListener(
    "change",
    function() {

        const arquivo = this.files[0];

        if (!arquivo) return;

        const leitor = new FileReader();

        leitor.onload = function(evento) {

            fotoSelecionada = evento.target.result;

            atualizarFoto();

        };

        leitor.readAsDataURL(arquivo);

    }
);

// SALVAR ALTERAÇÕES

document.getElementById("form-editar").addEventListener(
    "submit",
    function(evento) {

        evento.preventDefault();

        if (!clienteSelecionado) return;

        clienteSelecionado.nome =
            document.getElementById("nome").value;

        clienteSelecionado.email =
            document.getElementById("email").value;

        clienteSelecionado.data =
            document.getElementById("data").value;

        clienteSelecionado.ativo = statusCliente.checked;

        clienteSelecionado.foto = fotoSelecionada;

        mostrarClientes();

        fecharModal();

    }
);

// EXCLUIR CLIENTE

function excluirCliente(id) {

    if (confirm("Deseja excluir este cliente?")) {

        const indice = clientes.findIndex(
            cliente => cliente.id === id
        );

        if (indice !== -1) {
            clientes.splice(indice, 1);
        }

        mostrarClientes();

    }

}

// PESQUISA

document.getElementById("pesquisar")
    .addEventListener("input", mostrarClientes);

// FILTRO

document.getElementById("filtro-status")
    .addEventListener("change", mostrarClientes);

// INICIAR TABELA

mostrarClientes();
