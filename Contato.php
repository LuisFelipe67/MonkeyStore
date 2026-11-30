<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Atendimento</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="Contato.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="contato-pagina">

        <div class="contato-container">

            <!-- Coluna da esquerda -->
            <section class="contato-info">

                <div class="contato-eyebrow">Central de atendimento</div>

                <h1 class="contato-titulo">
                    Estamos prontos
                    <span class="contato-titulo__destaque">para te atender.</span>
                </h1>

                <p class="contato-descricao">
                    Fale com a nossa equipe e tire suas dúvidas sobre pedidos, produtos,
                    trocas ou qualquer outra questão.
                </p>

                <div class="contato-lista">

                    <a class="contato-item" href="#formulario">

                        <span class="contato-item__icone" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </span>

                        <span class="contato-item__texto">
                            <span class="contato-item__rotulo">E-mail</span>
                            <span class="contato-item__valor">Envie sua dúvida</span>
                        </span>

                    </a>

                    <a class="contato-item" href="tel:+551140028922">

                        <span class="contato-item__icone" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                        </span>

                        <span class="contato-item__texto">
                            <span class="contato-item__rotulo">Telefone</span>
                            <span class="contato-item__valor">(11) 4002-8922</span>
                        </span>

                    </a>

                </div>

                <div class="contato-horario">

                    <svg aria-hidden="true" width="15" height="15"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>

                    <span>Segunda a sexta, das 9h às 18h</span>

                </div>

            </section>

            <!-- Formulário -->
            <section class="contato-form-card" id="formulario">

                <h2 class="contato-form-card__titulo">Envie uma mensagem</h2>

                <p class="contato-form-card__texto">
                    Preencha o formulário abaixo e entraremos em contato o mais breve possível.
                </p>

                <form class="contato-form" id="form-contato">

                    <div class="contato-linha">

                        <label class="contato-campo">

                            <input class="contato-campo__input" type="text" name="nome"
                                placeholder=" "
                                autocomplete="name" required>

                            <span class="contato-campo__rotulo">Nome completo <b class="contato-obrigatorio">*</b></span>

                        </label>

                        <label class="contato-campo">

                            <input class="contato-campo__input" type="email" name="email"
                                placeholder=" "
                                autocomplete="email" required>

                            <span class="contato-campo__rotulo">E-mail <b class="contato-obrigatorio">*</b></span>

                        </label>

                    </div>

                    <label class="contato-campo">

                        <input class="contato-campo__input" type="text" name="assunto"
                            placeholder=" " required>

                        <span class="contato-campo__rotulo">Assunto <b class="contato-obrigatorio">*</b></span>

                    </label>

                    <label class="contato-campo">

                        <textarea class="contato-campo__textarea" name="mensagem"
                            placeholder=" " required></textarea>

                        <span class="contato-campo__rotulo">Mensagem <b class="contato-obrigatorio">*</b></span>

                    </label>

                    <button class="contato-botao" type="submit">

                        <span>Enviar mensagem</span>

                        <svg aria-hidden="true" width="16" height="16"
                            viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">

                            <path d="m22 2-7 20-4-9-9-4Z"></path>
                            <path d="M22 2 11 13"></path>

                        </svg>

                    </button>

                </form>

            </section>

        </div>

    </main>

    <!-- Caixa de mensagem (toast) -->
    <div class="contato-toast" id="toast" role="status" aria-live="polite">
        <span class="contato-toast__icone" aria-hidden="true">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
        </span>

        <span class="contato-toast__texto">
            Mensagem enviada! Nossa equipe responde em breve.
        </span>

        <button class="contato-toast__fechar" id="toast-fechar" type="button" aria-label="Fechar">×</button>
    </div>

    <script>
        const form = document.getElementById("form-contato");
        const toast = document.getElementById("toast");
        const fechar = document.getElementById("toast-fechar");
        let timer;

        function esconderToast() {
            toast.classList.remove("contato-toast--visivel");
        }

        form.addEventListener("submit", function (e) {
            e.preventDefault();

            toast.classList.add("contato-toast--visivel");
            this.reset();

            clearTimeout(timer);
            timer = setTimeout(esconderToast, 5000); // some após 5 segundos
        });

        fechar.addEventListener("click", esconderToast);
    </script>

    <?php include './Footer.php'; ?>

</body>
</html>