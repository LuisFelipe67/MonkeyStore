<?php
$footer_css        = 'footer.css';                 // caminho do CSS
$footer_logo       = 'assets/img/logo-monkey.png'; // caminho da imagem do macaco
$footer_newsletter = 'newsletter.php';             // arquivo que recebe o e-mail
$footer_redes = [
    ['nome' => 'Discord',   'icone' => 'fa-discord',   'url' => '#'],
    ['nome' => 'Instagram', 'icone' => 'fa-instagram', 'url' => '#'],
    ['nome' => 'Facebook',  'icone' => 'fa-facebook-f','url' => '#'],
    ['nome' => 'TikTok',    'icone' => 'fa-tiktok',    'url' => '#'],
    ['nome' => 'YouTube',   'icone' => 'fa-youtube',   'url' => '#'],
];
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Sora:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="<?= htmlspecialchars($footer_css) ?>">
<link rel="stylesheet" href="Footer.css">

<footer class="ms-footer">
  <div class="ms-footer__line"></div>

  <div class="ms-footer__main">

    <!-- Marca -->
    <div class="ms-footer__brand">
     <img src="imagens/Logo.png" alt=""> 
      <div>
        <h2 class="ms-footer__logo-text">Monkey <span>Store</span></h2>
        <p class="ms-footer__slogan">Performance e qualidade<br>em cada peça.</p>

        <ul class="ms-footer__social">
          <?php foreach ($footer_redes as $rede): ?>
            <li>
              <a href="<?= htmlspecialchars($rede['url']) ?>"
                 aria-label="<?= htmlspecialchars($rede['nome']) ?>"
                 target="_blank" rel="noopener">
                <i class="fa-brands <?= htmlspecialchars($rede['icone']) ?>"></i>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Newsletter -->
    <div class="ms-footer__news">
      <h3 class="ms-footer__news-title">Receba nossas novidades</h3>
      <p class="ms-footer__news-text">Fique por dentro das melhores ofertas e lançamentos!</p>

      <form class="ms-footer__form" action="<?= htmlspecialchars($footer_newsletter) ?>" method="post">
        <i class="fa-regular fa-envelope"></i>
        <input class="ms-footer__input" type="email" name="email" placeholder="Seu e-mail aqui..." required>
        <button class="ms-footer__btn" type="submit" aria-label="Inscrever">
          <i class="fa-solid fa-arrow-right"></i>
        </button>
      </form>
    </div>

  </div>

  <div class="ms-footer__line"></div>

  <div class="ms-footer__bottom">
    <p class="ms-footer__copy">
      &copy; <?= date('Y') ?> Monkey <span>Store</span>. Todos os direitos reservados.
    </p>
    <div class="ms-footer__divider"></div>
    <p class="ms-footer__tagline">Monte. Jogue. Evolua.</p>
  </div>
</footer>