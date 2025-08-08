<main class="devwebcamp">
    <h2 class="devwebcamp__heading"><?php echo $titulo; ?></h2>
    <p class="devwebcamp__descripcion">Conoce la conferencia más importante de Latinoamérica</p>
    <div class="devwebcamp__grid">
        <div <?php echo aos_animacion();?> class="devwebcamp__imagen">
            <picture>
                <source srcset="build/img/sobre_devwebcamp.webp" type="image/webp">
                <source srcset="build/img/sobre_devwebcamp.avif" type="image/avif">
                <img loading="lazy" width="200" src="build/img/sobre_devwebcamp.jpg" alt="Imagen DevWebCamp" >
            </picture>
        </div>
        <div  class="devwebcamp__contenido">
            <p <?php echo aos_animacion();?> class="devwebcamp__texto">
                DevWebCamp es el evento tecnológico más destacado de Latinoamérica, diseñado para reunir a apasionados del desarrollo web, la programación y la innovación digital. Esta plataforma ofrece un espacio único donde conferencistas de talla internacional, profesionales del sector y nuevos talentos comparten conocimientos, experiencias y las últimas tendencias en tecnología.
                Ya seas desarrollador, diseñador, emprendedor o estudiante, en DevWebCamp encontrarás talleres especializados, charlas inspiradoras y oportunidades de networking que potenciarán tu crecimiento profesional. Además, gracias a su infraestructura tecnológica, podrás registrarte fácilmente, acceder a conferencias en línea o presenciales, y adquirir tus entradas de forma segura mediante pagos con PayPal.
                Con un panel de administración inteligente, estadísticas en tiempo real y una experiencia de usuario fluida, DevWebCamp no es solo un evento, sino una comunidad tecnológica en expansión. ¡Sé parte del futuro digital y vive la conferencia más influyente de la región!
            </p>
        </div>
    </div>
</main>