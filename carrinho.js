
const produtos = document.querySelectorAll(".item-carrinho");

const subtotalElemento = document.querySelector("#subtotal");
const descontoElemento = document.querySelector("#desconto");
const totalElemento = document.querySelector("#total");
const quantidadeTotal = document.querySelector("#quantidade-total");

let cupomAplicado = false;

function atualizarCarrinho() {
    let subtotal = 0;
    let desconto = 0;
    let quantidade = 0;

    produtos.forEach((produto) => {
        if (!produto.isConnected) return;

        const preco = Number(produto.dataset.preco);
        const quantidadeProduto = Number(
            produto.querySelector(".numero").textContent
        );

        const precoAntigoTexto = produto.querySelector("del").textContent;
        const precoAntigo = Number(
            precoAntigoTexto.replace("R$", "").replace(/\./g, "").replace(",", ".").trim()
        );

        subtotal += preco * quantidadeProduto;
        desconto += (precoAntigo - preco) * quantidadeProduto;
        quantidade += quantidadeProduto;
    });

    const descontoCupom = cupomAplicado ? subtotal * 0.10 : 0;
    const total = subtotal - descontoCupom;

    subtotalElemento.textContent = subtotal.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

    descontoElemento.textContent = "-" + (desconto + descontoCupom).toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

    totalElemento.textContent = total.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

    quantidadeTotal.textContent = quantidade;
}

produtos.forEach((produto) => {
    const botaoMenos = produto.querySelector(".menos");
    const botaoMais = produto.querySelector(".mais");
    const numero = produto.querySelector(".numero");
    const botaoRemover = produto.querySelector(".remover");

    botaoMais.addEventListener("click", () => {
        numero.textContent = Number(numero.textContent) + 1;
        atualizarCarrinho();
    });

    botaoMenos.addEventListener("click", () => {
        const quantidade = Number(numero.textContent);

        if (quantidade > 1) {
            numero.textContent = quantidade - 1;
            atualizarCarrinho();
        }
    });

    botaoRemover.addEventListener("click", () => {
        produto.remove();
        atualizarCarrinho();
    });
});

/* CUPOM DE DESCONTO */

document.querySelector("#form-cupom").addEventListener("submit", (evento) => {
    evento.preventDefault();

    const cupom = document.querySelector("#cupom").value.trim().toUpperCase();
    const mensagem = document.querySelector("#mensagem-cupom");

    if (cupom === "MONKEYSTORE10") {
        cupomAplicado = true;
        mensagem.textContent = "Cupom aplicado! Você ganhou 10% de desconto.";
        mensagem.style.color = "#67d98b";
    } else {
        mensagem.textContent = "Cupom inválido. Verifique o código.";
        mensagem.style.color = "#ff6b6b";
    }

    atualizarCarrinho();
});

/* CÁLCULO DE FRETE */

document.querySelector("#form-frete").addEventListener("submit", (evento) => {
    evento.preventDefault();

    const cep = document.querySelector("#cep").value.replace(/\D/g, "");
    const mensagem = document.querySelector("#mensagem-frete");

    if (cep.length !== 8) {
        mensagem.textContent = "Informe um CEP válido.";
        mensagem.style.color = "#ff6b6b";
        return;
    }

    mensagem.textContent = "CEP informado! Consulte o prazo de entrega no checkout.";
    mensagem.style.color = "#67d98b";
});

/* INICIAR VALORES */

atualizarCarrinho();
