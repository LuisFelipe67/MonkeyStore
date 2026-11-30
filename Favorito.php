
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Meus Favoritos | Monkey Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap">

    <link rel="stylesheet" href="Favorito.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="page">

        <!-- CABEÇALHO -->
        <header class="topo">

            <div>
                <div class="titulo">

                    <svg class="icone-coracao" aria-hidden="true"
                        width="28" height="28" viewBox="0 0 24 24">
                        <path d="M12 20.5s-7.5-4.6-9.2-9.3C1.7 8 3.6 4.8 6.9 4.8c2 0 3.5 1.1 5.1 3 1.6-1.9 3.1-3 5.1-3 3.3 0 5.2 3.2 4.1 6.4-1.7 4.7-9.2 9.3-9.2 9.3z"/>
                    </svg>

                    <h1>Meus Favoritos</h1>

                </div>

                <p class="subtitulo">
                    Aqui estão os produtos que você salvou para não perder de vista.
                </p>
            </div>

            <!-- ORDENAÇÃO -->
            <div class="ordenar">

                <label for="ordenar">Ordenar por:</label>

                <select id="ordenar">
                    <option>Mais Recentes</option>
                    <option>Menor preço</option>
                    <option>Maior preço</option>
                    <option>Nome (A–Z)</option>
                </select>

            </div>

        </header>


        <!-- CONTEÚDO PRINCIPAL -->
        <div class="conteudo">

            <!-- BANNER LATERAL -->
            <img
                class="banner"
                src="imagens/Banner 50%.png"
                alt="Promoção Monkey Store - 50% de desconto"
            >


            <!-- LISTA DE PRODUTOS -->
            <main>

                <ul class="produtos" id="lista-produtos">

                    <!-- PRODUTO 1 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Ryzen 5 5600GT.png"
                                    alt="Processador Ryzen 5 5600GT"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Ryzen 5 5600GT
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 2 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Ryzen 9800X3D.png"
                                    alt="Processador Ryzen 9800X3D"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Ryzen 9800X3D
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 3 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/intel-i5-12400f.png"
                                    alt="Processador Intel i5-12400F"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Intel i5-12400F
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 4 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Ryzen 7 5700X.png"
                                    alt="Processador Ryzen 7 5700X"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Ryzen 7 5700X
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 5 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/intel-i5-14600kf.png"
                                    alt="Processador Intel i5-14600KF"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Intel i5-14600KF
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 6 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Intel-Ultra-5 245KF.png"
                                    alt="Processador Intel Ultra 5 245KF"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Intel Ultra 5 245KF 3.6 Ghz
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 7 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Ryzen 5 9600X.png"
                                    alt="Processador Ryzen 5 9600X"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Ryzen 5 9600X
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 8 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/Ryzen 9 9950X3D.png"
                                    alt="Processador Ryzen 9 9950X3D"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Ryzen 9 9950X3D
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>


                    <!-- PRODUTO 9 -->
                    <li>
                        <a class="card" href="#">

                            <div class="card-img">
                                <img src="imagens/intel-i9-14900k.png"
                                    alt="Processador Intel i9-14900K"
                                    loading="lazy">
                            </div>

                            <div class="card-info">
                                <span class="card-nome">
                                    Processador Intel i9-14900K
                                </span>

                                <span class="card-desc">
                                    Potência e performance para o seu setup.
                                </span>
                            </div>

                        </a>
                    </li>

                </ul>

            </main>

        </div>


        <!-- AVISO INFERIOR -->
        <section class="aviso" aria-label="Aviso">

            <div class="aviso-icone">

                <svg class="icone-coracao" aria-hidden="true"
                    width="25" height="25" viewBox="0 0 24 24">

                    <path d="M12 20.5s-7.5-4.6-9.2-9.3C1.7 8 3.6 4.8 6.9 4.8c2 0 3.5 1.1 5.1 3 1.6-1.9 3.1-3 5.1-3 3.3 0 5.2 3.2 4.1 6.4-1.7 4.7-9.2 9.3-9.2 9.3z"/>

                </svg>

            </div>


            <div class="aviso-texto">

                <strong>Seus favoritos estão seguros!</strong>

                <span>
                    Aqui você pode acompanhar os produtos que mais gosta e adquiri-los quando quiser.
                </span>

            </div>


            <a class="aviso-link" href="#">

                Continue explorando

                <svg aria-hidden="true" width="18" height="18"
                    viewBox="0 0 24 24">

                    <path d="M5 12h14"/>
                    <path d="M13 6l6 6-6 6"/>

                </svg>

            </a>

        </section>
        <?php include './Footer.php'; ?>

    </div>

</body>
</html>
