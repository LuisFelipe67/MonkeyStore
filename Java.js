document.addEventListener('DOMContentLoaded', () => {

    const slides = document.querySelectorAll('.hero-slide');

    if (slides.length === 0) {
        console.error('Não foram encontradas imagens no carrossel.');
        return;
    }

    let atual = 0;

    // Exibe somente a primeira imagem
    slides.forEach((slide, index) => {
        slide.classList.toggle('active', index === 0);
    });

    // Troca automaticamente a cada segundo
    setInterval(() => {

        slides[atual].classList.remove('active');

        atual = (atual + 1) % slides.length;

        slides[atual].classList.add('active');

    }, 2500);


    // CARRINHO
    const cartButtons = document.querySelectorAll('.add-cart');
    const cartCount = document.getElementById('cartCount');

    let cartItems = 0;

    cartButtons.forEach(button => {

        button.addEventListener('click', () => {

            cartItems++;

            if (cartCount) {
                cartCount.textContent = cartItems;
            }

            button.textContent = '✓';

            setTimeout(() => {
                button.textContent = '🛒';
            }, 800);

        });

    });

});