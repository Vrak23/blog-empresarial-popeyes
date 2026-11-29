<?php
/**
 * Plantilla de Archivos / Categorías / Etiquetas
 */
get_header();
?>

<div class="page-banner">
  <h1 class="page-banner-title"><?php the_archive_title(); ?></h1>
</div>

<main class="main-container">
  <div class="posts-column">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class('post-article'); ?>>
        <?php if (has_post_thumbnail()) : ?>
          <div class="post-thumb">
            <?php the_post_thumbnail('large'); ?>
          </div>
        <?php endif; ?>
        <h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="post-excerpt"><?php the_excerpt(); ?></div>
        <div class="post-meta">
          <span><?php echo get_the_date(); ?></span>
          <span>Por <span class="meta-accent"><?php the_author(); ?></span></span>
          <span class="meta-accent"><?php the_category(', '); ?></span>
          <?php if (has_tag()) : ?>
            <span class="meta-accent"><?php the_tags('Etiquetas: ', ', '); ?></span>
          <?php endif; ?>
        </div>
      </article>
    <?php endwhile; else : ?>
      <p class="post-excerpt">No hay publicaciones registradas en esta categoría todavía.</p>
    <?php endif; ?>
  </div>

  <aside class="sidebar-column">
    <div class="widget">
      <h3 class="widget-title">Buscar</h3>
      <form role="search" method="get" class="search-box" action="<?php echo esc_url(home_url('/')); ?>">
        <input type="search" name="s" class="search-input" placeholder="Buscar especialidades..." value="<?php echo get_search_query(); ?>">
        <button type="submit" class="search-btn">Buscar</button>
      </form>
    </div>
    <div class="widget">
      <h3 class="widget-title">Categorías</h3>
      <ul class="widget-list">
        <?php wp_list_categories(array('title_li' => '', 'show_empty' => true)); ?>
      </ul>
    </div>
  </aside>
</main>

<?php get_footer(); ?>
