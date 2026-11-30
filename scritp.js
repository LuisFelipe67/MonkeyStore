
const grade = document.querySelector("#lista-produtos");

produtos.forEach((produto) => {

    const card = document.createElement("article");
    card.className = "produto";

    // IMAGEM
    const areaImagem = document.createElement("div");
    areaImagem.className = "imagem-produto";

    const imagem = document.createElement("img");
    imagem.src = produto.imagem;
    imagem.alt = produto.nome;
    imagem.loading = "lazy";

    imagem.onerror = () => {
        areaImagem.innerHTML = "Imagem indisponível";
    };

    areaImagem.appendChild(imagem);

    // INFORMAÇÕES
    const informacoes = document.createElement("div");
    informacoes.className = "informacoes";

    const titulo = document.createElement("h3");
    titulo.textContent = produto.nome;

    const descricao = document.createElement("p");
    descricao.textContent = produto.descricao;

    const preco = document.createElement("div");
    preco.className = "preco";
    preco.textContent = produto.preco || "Consulte o preço";

    informacoes.append(titulo, descricao, preco);

    // BOTÃO
    const botao = document.createElement("a");
    botao.className = "botao-produto";
    botao.href = produto.link || "#";
    botao.textContent = "Adicionar ao carrinho";

    card.append(areaImagem, informacoes, botao);

    grade.appendChild(card);

});
