<?php include '_header.php'; ?>

        <section class="hero">
            <div class="container hero__container">
                <div class="hero__content">
                    <h1 class="hero__title">Descargar Excel<br>Deuda Sector Mao</h1>
                    <a href="assets/files/deuda_mao.xlsm" download="deuda_mao.xlsm" class="btn btn--primary hero__btn">Descargar</a>
                </div>
            </div>
        </section>

        <section class="modules">
            <div class="container">
                <div class="grid-4">
                    <div class="card">
                        <div class="card__icon-wrapper">
                            <img src="assets/img/icono.png" alt="Foto de perfil" class="card__profile-img">
                        </div>
                        <div class="card__content">
                            <h3 class="card__title">Gestión Comercial</h3>
                            <p class="card__placeholder">Jefe de Departamento</p>
                        </div>
                        <a href="mailto:gestion.comercial@example.com" class="btn btn--pill">Contactar</a>
                    </div>
                    <div class="card">
                        <div class="card__icon-wrapper">
                            <img src="assets/img/icono.png" alt="Foto de perfil" class="card__profile-img">
                        </div>
                        <div class="card__content">
                            <h3 class="card__title">Gestión Cobranza</h3>
                            <p class="card__placeholder">Jefe de Departamento</p>
                        </div>
                        <a href="mailto:gestion.cobranza@example.com" class="btn btn--pill">Contactar</a>
                    </div>
                    <div class="card">
                        <div class="card__icon-wrapper">
                           <img src="assets/img/icono.png" alt="Foto de perfil" class="card__profile-img">
                        </div>
                        <div class="card__content">
                            <h3 class="card__title">Lectura y Distr</h3>
                            <p class="card__placeholder">Jefe de Departamento</p>
                        </div>
                        <a href="mailto:lectura.distr@example.com" class="btn btn--pill">Contactar</a>
                    </div>
                    <div class="card">
                         <div class="card__icon-wrapper">
                            <img src="assets/img/icono.png" alt="Foto de perfil" class="card__profile-img">
                        </div>
                        <div class="card__content">
                            <h3 class="card__title">Centro Técnico</h3>
                            <p class="card__placeholder">Jefe de Departamento</p>
                        </div>
                        <a href="mailto:centro.tecnico@example.com" class="btn btn--pill">Contactar</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="slider-section">
            <div class="container">
                <div class="slider" id="slider">
                    <div class="slider__wrapper">
                        <div class="slider__slide active">
                            <img src="assets/img/cobro.jpg" alt="Personas en una reunión de cobros" class="slider__img">
                            <div class="slider__caption">
                                <h3 class="slider__caption-title">Cobros Provicionales</h3>
                                <div class="slider__caption-btns">
                                    <a href="assets/img/cobro.jpg" download="cobro.jpg" class="btn btn--secondary">Descargar Ranking</a>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="slider__slide">
                            <img src="assets/img/noticia.png" alt="Tendido eléctrico en una zona rural" class="slider__img">
                            <div class="slider__caption">
                                <h3 class="slider__caption-title">  </h3>
                            </div>
                        </div>
                    </div>
                    <button class="slider__btn slider__btn--prev" id="slider-prev" aria-label="Anterior">&lt;</button>
                    <button class="slider__btn slider__btn--next" id="slider-next" aria-label="Siguiente">&gt;</button>
                </div>
            </div>
        </section>

        <section class="news">
            <div class="container">
                <h2 class="section-title">Noticias</h2>
                <div class="grid-3 news__grid">
                    <?php
                        // Cargar el array de noticias
                        require 'news.php';

                        // Verificar si el array $news existe y no está vacío
                        if (isset($news) && !empty($news)) {
                            foreach ($news as $item) {
                                echo '<div class="news-card">';
                                echo '<p class="news-card__date">' . htmlspecialchars($item['fecha']) . '</p>';
                                echo '<h4 class="news-card__title">' . htmlspecialchars($item['titulo']) . '</h4>';
                                echo '<p class="news-card__summary">' . htmlspecialchars($item['resumen']) . '</p>';
                                if (!empty($item['link'])) {
                                    echo '<a href="' . htmlspecialchars($item['link']) . '" class="news-card__link">Leer más...</a>';
                                }
                                echo '</div>';
                            }
                        } else {
                            echo '<p>No hay noticias disponibles en este momento.</p>';
                        }
                    ?>
                </div>
            </div>
        </section>

<?php include '_footer.php'; ?>
