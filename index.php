<?php
/**
 * Tema Empresarial Envo Royal Adaptado - Popeyes Louisiana Kitchen (SENATI)
 * Landing normal + Simple Navbar debajo del Hero para explorar Inicio, Artículos, Opiniones y Contacto
 */
if (function_exists('get_header')) {
    get_header();
} else {
    include __DIR__ . '/header.php';
}

$assets_url = function_exists('get_template_directory_uri') ? get_template_directory_uri() . '/assets/' : 'assets/';
$search_action = function_exists('home_url') ? esc_url(home_url('/')) : '#';

$cf_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['popeyes_cf_home_submit'])) {
    $nombre   = isset($_POST['cf_first']) ? (function_exists('sanitize_text_field') ? sanitize_text_field($_POST['cf_first']) : trim($_POST['cf_first'])) : '';
    $apellido = isset($_POST['cf_last']) ? (function_exists('sanitize_text_field') ? sanitize_text_field($_POST['cf_last']) : trim($_POST['cf_last'])) : '';
    $correo   = isset($_POST['cf_email']) ? (function_exists('sanitize_email') ? sanitize_email($_POST['cf_email']) : trim($_POST['cf_email'])) : '';
    $mensaje  = isset($_POST['cf_message']) ? (function_exists('sanitize_textarea_field') ? sanitize_textarea_field($_POST['cf_message']) : trim($_POST['cf_message'])) : '';
    if (!empty($nombre) && !empty($correo)) {
        if (function_exists('wp_mail')) {
            @wp_mail(get_option('admin_email'), 'Contacto Web Popeyes - ' . $nombre . ' ' . $apellido, "De: {$nombre} {$apellido} ({$correo})\n\n{$mensaje}");
        }
        $cf_sent = true;
    }
}
?>

  <!-- Full-Width Hero Banner (Landing Normal) -->
  <section id="inicio" class="hero-banner" style="background-image: url('<?php echo $assets_url; ?>popeyes-hero-img.png');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1 class="hero-title">Popeyes Louisiana Kitchen</h1>
      <p class="hero-subtitle">El Auténtico Pollo Frito de Louisiana • Crujiente y Jugoso</p>
      <a href="#subnav-explorar" class="hero-scroll-btn" aria-label="Explorar secciones">↓</a>
    </div>
  </section>

  <!-- Simple Navbar debajo del Hero (en la parte blanca) -->
  <nav id="subnav-explorar" class="hero-subnav-wrap" aria-label="Explorar secciones">
    <div class="hero-subnav">
      <button type="button" class="subnav-btn <?php echo $cf_sent ? '' : 'active'; ?>" data-panel="panel-inicio">Inicio</button>
      <button type="button" class="subnav-btn" data-panel="panel-articulos">Artículos</button>
      <button type="button" class="subnav-btn" data-panel="panel-opiniones">Opiniones</button>
      <button type="button" class="subnav-btn <?php echo $cf_sent ? 'active' : ''; ?>" data-panel="panel-contacto">Contacto</button>
    </div>
  </nav>

  <!-- PANEL 1: Landing Normal (Por defecto) -->
  <div id="panel-inicio" class="explore-panel <?php echo $cf_sent ? '' : 'active'; ?>">
    <main id="especialidades" class="main-container">
      <div class="posts-column">
        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>card-sandwich.jpg" alt="The Chicken Sandwich Popeyes">
          </div>
          <h2 class="post-title">The Chicken Sandwich: El Sabor que Conquistó el Mundo</h2>
          <p class="post-excerpt">
            Descubre el legendario sándwich de pechuga de pollo crujiente marinada durante 12 horas en auténticas especias cajún de Nueva Orleans, acompañado de pepinillos encurtidos y mayonesa clásica o picante en pan brioche tostado con mantequilla.
          </p>
          <div class="post-meta">
            <span>20 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Popeyes Perú</span></span>
            <span class="meta-accent">Sándwiches Cajún</span>
          </div>
        </article>

        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>card-chicken.jpg" alt="Piezas de Pollo Signature">
          </div>
          <h2 class="post-title">Piezas de Pollo Signature: Marinado de 12 Horas</h2>
          <p class="post-excerpt">
            Nuestras tradicionales piezas de pollo empanizadas a mano todos los días, logrando la textura crujiente perfecta por fuera y jugosa por dentro. Disponibles en nuestras recetas Clásica y Picante para compartir en familia.
          </p>
          <div class="post-meta">
            <span>15 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Popeyes Perú</span></span>
            <span class="meta-accent">Receta Original</span>
          </div>
        </article>

        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>card-sides.jpg" alt="Cajun Fries y Tenders">
          </div>
          <h2 class="post-title">Cajun Fries, Hand-Crafted Tenders y Biscuits</h2>
          <p class="post-excerpt">
            Acompaña tus combos favoritos con nuestras papas fritas sazonadas con el auténtico condimento cajún de la casa, tenders 100% de lomo de pechuga y nuestros famosos Biscuits calientitos recién horneados.
          </p>
          <div class="post-meta">
            <span>10 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Popeyes Perú</span></span>
            <span class="meta-accent">Acompañamientos</span>
          </div>
        </article>
      </div>

      <aside class="sidebar-column">
        <div class="widget">
          <h3 class="widget-title">Buscar</h3>
          <form class="search-box" action="<?php echo $search_action; ?>" method="get">
            <input type="search" name="s" class="search-input" placeholder="Buscar especialidades...">
            <button type="submit" class="search-btn">Buscar</button>
          </form>
        </div>

        <div class="widget">
          <h3 class="widget-title">Publicaciones Recientes</h3>
          <ul class="widget-list">
            <li><span class="widget-text-static">The Chicken Sandwich: El Sabor que Conquistó el Mundo</span></li>
            <li><span class="widget-text-static">Piezas de Pollo Signature: Marinado de 12 Horas</span></li>
            <li><span class="widget-text-static">Cajun Fries, Hand-Crafted Tenders y Biscuits</span></li>
          </ul>
        </div>

        <div class="widget">
          <h3 class="widget-title">Categorías del Menú</h3>
          <ul class="widget-list">
            <li><span class="widget-text-static">Sándwiches Cajún</span></li>
            <li><span class="widget-text-static">Pollo Signature</span></li>
            <li><span class="widget-text-static">Tenders y Acompañamientos</span></li>
            <li><span class="widget-text-static">Combos Familiares</span></li>
          </ul>
        </div>

        <div class="widget">
          <h3 class="widget-title">Archivo</h3>
          <ul class="widget-list">
            <li><span class="widget-text-static">Noviembre 2026</span></li>
          </ul>
        </div>
      </aside>
    </main>
  </div>

  <!-- PANEL 2: Sección Artículos (Dinámica desde WordPress Posts con Categorías y Etiquetas) -->
  <div id="panel-articulos" class="explore-panel">
    <section id="articulos" class="main-container">
      <div class="posts-column">
        <h2 class="section-block-title">Artículos</h2>

        <?php
        $rendered_wp_posts = false;
        $fallback_imgs = [
            'coherencia-empresa-comunica-opera'             => 'art-coherencia.jpg',
            'mas-alla-metricas-vanidosas-crecimiento-marca' => 'art-metricas.jpg',
            'contenido-rapido-pierde-valor-autoridad-real'  => 'art-autoridad.jpg',
        ];
        if (class_exists('WP_Query')) {
            $resena_term = function_exists('get_term_by') ? get_term_by('slug', 'resena', 'post_tag') : false;
            $article_args = [
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'posts_per_page' => 10,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ];
            if ($resena_term && !is_wp_error($resena_term)) {
                $article_args['tag__not_in'] = [(int) $resena_term->term_id];
            }
            $wp_articles = new WP_Query($article_args);
            if ($wp_articles->have_posts()) :
                while ($wp_articles->have_posts()) : $wp_articles->the_post();
                    $slug = get_post_field('post_name', get_the_ID());
                    if ($slug === 'hello-world' || strpos($slug, 'opinion-') === 0) {
                        continue;
                    }
                    $rendered_wp_posts = true;
        ?>
                    <article class="post-article">
                      <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumb"><?php the_post_thumbnail('large'); ?></div>
                      <?php elseif (isset($fallback_imgs[$slug])) : ?>
                        <div class="post-thumb"><img src="<?php echo $assets_url . $fallback_imgs[$slug]; ?>" alt="<?php the_title_attribute(); ?>"></div>
                      <?php else : ?>
                        <div class="post-thumb"><img src="<?php echo $assets_url; ?>art-coherencia.jpg" alt="<?php the_title_attribute(); ?>"></div>
                      <?php endif; ?>
                      <h3 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                      <div class="post-excerpt"><?php the_content(); ?></div>
                      <div class="post-meta">
                        <span><?php echo get_the_date(); ?></span>
                        <span>Por <span class="meta-accent"><?php the_author(); ?></span></span>
                        <span>Categoría: <span class="meta-accent"><?php the_category(', '); ?></span></span>
                        <?php if (has_tag()) : ?>
                          <span>Etiquetas: <span class="meta-accent"><?php the_tags('', ', '); ?></span></span>
                        <?php endif; ?>
                      </div>
                    </article>
        <?php
                endwhile;
                wp_reset_postdata();
            endif;
        }
        if (!$rendered_wp_posts) :
        ?>
        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>art-coherencia.jpg" alt="La coherencia entre lo que una empresa comunica y cómo opera">
          </div>
          <h3 class="post-title">La coherencia entre lo que una empresa comunica y cómo opera</h3>
          <p class="post-excerpt">
            Cuando una marca gastronómica promete calidad artesanal en sus campañas digitales, esa misma exigencia debe reflejarse en cada detalle de la operación diaria. En Popeyes Louisiana Kitchen, el marinado de 12 horas en especias cajún y el empanizado manual no son solo un discurso publicitario, sino estándares verificables en cocina.
          </p>
          <p class="post-excerpt">
            Los consumidores actuales comparan rápidamente lo que ven en redes sociales y sitios web con su experiencia real en tienda o por delivery. Alinear la comunicación externa con procesos internos consistentes fortalece la reputación corporativa, reduce reclamos y convierte a cada cliente satisfecho en un embajador orgánico de la marca.
          </p>
          <div class="post-meta">
            <span>20 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Rodrigo Ormeño</span></span>
            <span>Categoría: <span class="meta-accent">Consejos</span></span>
            <span>Etiquetas: <span class="meta-accent">Comunica, Consejos, Empresa</span></span>
          </div>
        </article>

        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>art-metricas.jpg" alt="Más allá de las métricas vanidosas">
          </div>
          <h3 class="post-title">Más allá de las métricas vanidosas: qué mide realmente el crecimiento de una marca</h3>
          <p class="post-excerpt">
            Acumular miles de impresiones o reacciones en redes sociales puede resultar atractivo a primera vista, pero rara vez garantiza la sostenibilidad financiera de un negocio. Las empresas sólidas evalúan indicadores reales como la tasa de recompra, el ticket promedio, los tiempos de despacho y el nivel de recomendación neta.
          </p>
          <p class="post-excerpt">
            En un entorno competitivo, orientar la estrategia digital hacia la conversión real y la fidelización permite tomar decisiones basadas en datos concretos. Medir cuántas personas regresan por el auténtico sabor cajún y completan un pedido en línea ofrece una radiografía mucho más precisa del éxito comercial.
          </p>
          <div class="post-meta">
            <span>15 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Rodrigo Ormeño</span></span>
            <span>Categoría: <span class="meta-accent">Opinión</span></span>
            <span>Etiquetas: <span class="meta-accent">Opinión, Marca, Crecimiento</span></span>
          </div>
        </article>

        <article class="post-article">
          <div class="post-thumb">
            <img src="<?php echo $assets_url; ?>art-autoridad.jpg" alt="Autoridad real frente al contenido rápido">
          </div>
          <h3 class="post-title">Por qué el contenido rápido está perdiendo valor frente a la autoridad real</h3>
          <p class="post-excerpt">
            El exceso de publicaciones efímeras y genéricas ha generado fatiga en la audiencia digital. Hoy, los usuarios valoran los contenidos que aportan transparencia, explican el origen de los ingredientes, detallan procesos culinarios auténticos y responden dudas concretas antes de realizar una compra.
          </p>
          <p class="post-excerpt">
            Construir autoridad real en Internet exige constancia, identidad visual definida y contenido de valor bien estructurado en plataformas propias como un portal WordPress optimizado. De esta manera, la marca deja de depender exclusivamente de algoritmos cambiantes y consolida una comunidad fiel.
          </p>
          <div class="post-meta">
            <span>10 de Noviembre, 2026</span>
            <span>Por <span class="meta-accent">Rodrigo Ormeño</span></span>
            <span>Categoría: <span class="meta-accent">Moda</span></span>
            <span>Etiquetas: <span class="meta-accent">Moda, Contenido, Calidad</span></span>
          </div>
        </article>
        <?php endif; ?>
      </div>

      <aside class="sidebar-column">
        <div class="widget">
          <h3 class="widget-title">Categorías</h3>
          <ul class="widget-list">
            <?php if (function_exists('wp_list_categories')) : ?>
              <?php wp_list_categories(['title_li' => '', 'show_empty' => true]); ?>
            <?php else : ?>
              <li><span class="widget-text-static">Consejos</span></li>
              <li><span class="widget-text-static">Moda</span></li>
              <li><span class="widget-text-static">Opinión</span></li>
            <?php endif; ?>
          </ul>
        </div>
        <div class="widget">
          <h3 class="widget-title">Etiquetas</h3>
          <ul class="widget-list">
            <?php
            if (function_exists('get_tags')) {
                $wp_tags = get_tags(['hide_empty' => false]);
                if (!empty($wp_tags)) {
                    foreach ($wp_tags as $tag) {
                        echo '<li><a href="' . esc_url(get_tag_link($tag->term_id)) . '" class="widget-link">' . esc_html($tag->name) . '</a></li>';
                    }
                }
            } else {
            ?>
              <li><span class="widget-text-static">Comunica • Consejos • Empresa</span></li>
              <li><span class="widget-text-static">Opinión • Marca • Crecimiento</span></li>
              <li><span class="widget-text-static">Moda • Contenido • Calidad</span></li>
            <?php } ?>
          </ul>
        </div>
      </aside>
    </section>
  </div>

  <!-- PANEL 3: Sección Opiniones (Dinámica desde WordPress Posts) -->
  <div id="panel-opiniones" class="explore-panel">
    <section id="opiniones" class="opinions-section" style="margin-top: 3.5rem;">
      <h2 class="section-block-title">Opiniones</h2>
      <div class="opinions-grid">
        <?php
        $rendered_wp_opinions = false;
        if (class_exists('WP_Query')) {
            $wp_opinions = new WP_Query([
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'tag'            => 'resena',
                'posts_per_page' => 6,
                'orderby'        => 'date',
                'order'          => 'DESC',
            ]);
            if ($wp_opinions->have_posts()) :
                while ($wp_opinions->have_posts()) : $wp_opinions->the_post();
                    $rendered_wp_opinions = true;
        ?>
                    <article class="opinion-card">
                      <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumb" style="height: 165px; margin-bottom: 1rem;"><?php the_post_thumbnail('medium'); ?></div>
                      <?php endif; ?>
                      <span class="opinion-tag">Opinión</span>
                      <h3><a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;"><?php the_title(); ?></a></h3>
                      <div style="font-size: 0.92rem; color: #4a4a4a; line-height: 1.65; margin-bottom: 1rem; flex-grow: 1;">
                        <?php the_content(); ?>
                      </div>
                      <div class="opinion-author">
                        <?php echo get_the_date(); ?> • <?php the_tags('Etiquetas: ', ', '); ?>
                      </div>
                    </article>
        <?php
                endwhile;
                wp_reset_postdata();
            endif;
        }
        if (!$rendered_wp_opinions) :
        ?>
        <article class="opinion-card">
          <div class="post-thumb" style="height: 165px; margin-bottom: 1rem;">
            <img src="<?php echo $assets_url; ?>card-sandwich.jpg" alt="La mejor crocancia en sándwiches de pollo">
          </div>
          <span class="opinion-tag">Opinión</span>
          <h3>La mejor crocancia en sándwiches de pollo</h3>
          <p>
            "El Chicken Sandwich picante tiene un equilibrio perfecto entre el pan brioche suave, los pepinillos y el pollo crujiente. Definitivamente mi favorito de la carta."
          </p>
          <div class="opinion-author">Carlos Mendoza • 22 de Noviembre, 2026</div>
        </article>

        <article class="opinion-card">
          <div class="post-thumb" style="height: 165px; margin-bottom: 1rem;">
            <img src="<?php echo $assets_url; ?>card-chicken.jpg" alt="Sabor auténtico en cada pieza Signature">
          </div>
          <span class="opinion-tag">Opinión</span>
          <h3>Sabor auténtico en cada pieza Signature</h3>
          <p>
            "Se nota el marinado de especias cajún desde el primer bocado. El combo familiar llegó caliente, bien empaquetado y con biscuits recién horneados."
          </p>
          <div class="opinion-author">Valeria Torres • 18 de Noviembre, 2026</div>
        </article>

        <article class="opinion-card">
          <div class="post-thumb" style="height: 165px; margin-bottom: 1rem;">
            <img src="<?php echo $assets_url; ?>card-sides.jpg" alt="Papas cajún insuperables">
          </div>
          <span class="opinion-tag">Opinión</span>
          <h3>Papas cajún insuperables y atención rápida</h3>
          <p>
            "Los tenders acompañados de las Cajun Fries y salsa Blackened Ranch hacen la combinación ideal. Excelente servicio tanto en local como por delivery."
          </p>
          <div class="opinion-author">Andrés Paredes • 14 de Noviembre, 2026</div>
        </article>
        <?php endif; ?>
      </div>
    </section>
  </div>

  <!-- PANEL 4: Formulario de Contacto -->
  <div id="panel-contacto" class="explore-panel <?php echo $cf_sent ? 'active' : ''; ?>">
    <section id="contacto-seccion" class="page-container">
      <h2 class="section-block-title">Contacto</h2>
      <div class="contact-form-card">
        <?php if ($cf_sent) : ?>
          <div class="cf-alert">
            ¡Gracias por contactarnos! Tu mensaje fue enviado correctamente al equipo de Popeyes.
          </div>
        <?php endif; ?>
        <form method="post" action="#subnav-explorar">
          <div class="cf-group">
            <label class="cf-label">Nombre <span>*</span></label>
            <div class="cf-row">
              <div>
                <input type="text" name="cf_first" class="cf-input" required>
                <span class="cf-sublabel">Nombres</span>
              </div>
              <div>
                <input type="text" name="cf_last" class="cf-input" required>
                <span class="cf-sublabel">Apellidos</span>
              </div>
            </div>
          </div>

          <div class="cf-group">
            <label class="cf-label" for="cf_email_home">Correo Electrónico <span>*</span></label>
            <input type="email" id="cf_email_home" name="cf_email" class="cf-input" required>
          </div>

          <div class="cf-group">
            <label class="cf-label" for="cf_message_home">Comentario o Mensaje</label>
            <textarea id="cf_message_home" name="cf_message" class="cf-textarea" required></textarea>
          </div>

          <button type="submit" name="popeyes_cf_home_submit" value="1" class="cf-submit">Enviar Mensaje</button>
        </form>
      </div>
    </section>
  </div>

  <script>
    (function () {
      var btns = document.querySelectorAll('.subnav-btn[data-panel]');
      var panels = document.querySelectorAll('.explore-panel');

      function activatePanel(panelId) {
        btns.forEach(function (b) {
          b.classList.toggle('active', b.getAttribute('data-panel') === panelId);
        });
        panels.forEach(function (p) {
          p.classList.toggle('active', p.id === panelId);
        });
      }

      btns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          activatePanel(btn.getAttribute('data-panel'));
        });
      });

      var hash = window.location.hash;
      if (hash === '#articulos') activatePanel('panel-articulos');
      else if (hash === '#opiniones') activatePanel('panel-opiniones');
      else if (hash === '#contacto-seccion') activatePanel('panel-contacto');
    })();
  </script>

<?php
if (function_exists('get_footer')) {
    get_footer();
} else {
    include __DIR__ . '/footer.php';
}
?>
