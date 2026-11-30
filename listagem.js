
const $ = (s) => document.querySelector(s);

const FAIXAS = [[0, 1000], [1000, 2000], [2000, 4000], [4000, Infinity]];

const GERACOES = ["12ª geração", "13ª geração", "14ª geração", "Ryzen 5000", "Ryzen 7000", "Ryzen 9000"];

const busca = (new URLSearchParams(location.search).get("q") || "").toLowerCase();

const IMAGENS = [
  "imagens/produtos/1.png",
  "imagens/produtos/2.png",
  "imagens/produtos/3.png",
  "imagens/produtos/4.png",
  "imagens/produtos/5.png",
  "imagens/produtos/6.png",
  "imagens/produtos/7.png",
  "imagens/produtos/8.png",
  "imagens/produtos/9.png",
  "imagens/produtos/10.png",
  "imagens/produtos/11.png",
  "imagens/produtos/12.png",
  "imagens/produtos/13.png",
  "imagens/produtos/14.png",
  "imagens/produtos/15.png",
  "imagens/produtos/16.png",
  "imagens/produtos/17.png",
  "imagens/produtos/18.png",
  "imagens/produtos/19.png",
  "imagens/produtos/20.png",
  "imagens/produtos/21.png",
  "imagens/produtos/22.png",
  "imagens/produtos/23.png",
  "imagens/produtos/24.png",
  "imagens/produtos/25.png",
  "imagens/produtos/26.png",
  "imagens/produtos/27.png",
  "imagens/produtos/28.png",
  "imagens/produtos/29.png",
  "imagens/produtos/30.png",
  "imagens/produtos/31.png",
  "imagens/produtos/32.png",
  "imagens/produtos/33.png",
  "imagens/produtos/34.png",
  "imagens/produtos/35.png"
];

$("#ico-filtro").insertAdjacentHTML("afterbegin", ICONES.filtro);

const conta = (campo, valor) => PRODUTOS.filter((p) => p[campo] === valor).length;

const marcas = [...new Set(PRODUTOS.map((p) => p.marca))];

$("#f-marca").insertAdjacentHTML("beforeend", marcas.map((m) =>
  `<label><input type="checkbox" name="marca" value="${m}"> ${m} <small>(${conta("marca", m)})</small></label>`
).join(""));

$("#f-geracao").insertAdjacentHTML("beforeend", GERACOES.map((g) =>
  `<label><input type="checkbox" name="geracao" value="${g}"> ${g}</label>`
).join(""));

const marcados = (nome) => [...document.querySelectorAll(`input[name="${nome}"]:checked`)].map((i) => i.value);

function filtrar() {
  const faixas = marcados("faixa").map((i) => FAIXAS[i]);
  const ms = marcados("marca");
  const gs = marcados("geracao");

  const min = parseFloat($("#min").value) || 0;
  const max = parseFloat($("#max").value) || Infinity;

  const lista = PRODUTOS.filter((p) =>
    (!busca || p.nome.toLowerCase().includes(busca)) &&
    p.preco >= min &&
    p.preco <= max &&
    (!faixas.length || faixas.some(([a, b]) => p.preco >= a && p.preco < b)) &&
    (!ms.length || ms.includes(p.marca)) &&
    (!gs.length || gs.includes(p.geracao))
  );

  const ordem = $("#ordem").value;

  lista.sort((a, b) =>
    ordem === "menor" ? a.preco - b.preco :
    ordem === "maior" ? b.preco - a.preco :
    ordem === "nome" ? a.nome.localeCompare(b.nome) :
    b.pop - a.pop
  );

  $("#contagem").textContent = `Mostrando ${lista.length} de ${PRODUTOS.length}`;

  $("#grade").innerHTML = lista.length ? lista.map((p) => {
    const indice = PRODUTOS.indexOf(p);
    const imagem = IMAGENS[indice];

    return `
      <a class="pcard" href="produto.html?id=${p.id}">
        <img src="${imagem}" alt="${p.nome}" loading="lazy">
        <h3>${p.nome}</h3>
        <p>Potência e performance<br>para o seu setup.</p>
        <span class="btn btn--mini">Ver produto ${ICONES.seta}</span>
      </a>
    `;
  }).join("") : `<p class="vazio">Nenhum produto encontrado com esses filtros.</p>`;
}

$("#filtros").addEventListener("input", filtrar);

$("#filtros").addEventListener("reset", () => setTimeout(filtrar));

$("#ordem").addEventListener("change", filtrar);

filtrar();
