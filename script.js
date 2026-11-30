
document.addEventListener("DOMContentLoaded", function () {

    const cards = document.querySelectorAll(".carrossel .card");

    if (cards.length !== 3) {
        console.error("O carrossel precisa ter 3 cards.");
        return;
    }

    let atual = 0;

    function atualizarCarrossel() {

        cards.forEach((card, index) => {

            card.classList.remove(
                "centro",
                "esquerda",
                "direita"
            );

            if (index === atual) {
                card.classList.add("centro");
            }

            else if (index === (atual + 1) % 3) {
                card.classList.add("direita");
            }

            else {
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
