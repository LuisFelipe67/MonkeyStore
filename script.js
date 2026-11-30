<script>
    const form = document.getElementById("form-contato");
    const sucesso = document.getElementById("sucesso");
    let timer;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        sucesso.classList.add("visivel");
        this.reset();

        // some sozinha depois de 6 segundos
        clearTimeout(timer);
        timer = setTimeout(() => sucesso.classList.remove("visivel"), 6000);
    });

    // esconde a mensagem assim que o usuário voltar a digitar
    form.addEventListener("input", () => {
        sucesso.classList.remove("visivel");
    });
</script>