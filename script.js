document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form-contato");
    const sucesso = document.getElementById("sucesso");

    if (form && sucesso) {
        let timer;

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            sucesso.classList.add("visivel");
            form.reset();

            clearTimeout(timer);
            timer = setTimeout(() => sucesso.classList.remove("visivel"), 6000);
        });

        form.addEventListener("input", () => {
            sucesso.classList.remove("visivel");
        });
    }

    const cards = document.querySelectorAll(".carrossel .card");

    if (cards.length === 0) {
        return;
    }

    if (cards.length !== 3) {
        console.error("O carrossel precisa ter 3 cards.");
        return;
    }

    let atual = 0;

    function atualizarCarrossel() {
        cards.forEach((card, index) => {
            card.classList.remove("centro", "esquerda", "direita");

            if (index === atual) {
                card.classList.add("centro");
            } else if (index === (atual + 1) % 3) {
                card.classList.add("direita");
            } else {
                card.classList.add("esquerda");
            }
        });
    }

    atualizarCarrossel();
    setInterval(function () {
        atual = (atual + 1) % 3;
        atualizarCarrossel();
    }, 2000);
});
