<?php
/**
 * Header compartido - Popeyes Louisiana Kitchen (Envo Royal Empresarial)
 */
?><!DOCTYPE html>
<html <?php if (function_exists('language_attributes')) language_attributes(); else echo 'lang="es"'; ?>>
<head>
  <meta charset="<?php if (function_exists('bloginfo')) bloginfo('charset'); else echo 'UTF-8'; ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php if (function_exists('wp_title')) { wp_title('|', true, 'right'); bloginfo('name'); } else { echo 'Popeyes Louisiana Kitchen | Portal Empresarial'; } ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #ffffff;
      --text-main: #1a1a1a;
      --text-muted: #4a4a4a;
      --text-light: #777777;
      --popeyes-orange: #ff6b00;
      --popeyes-orange-hover: #e05d00;
      --popeyes-banner: #f2542d;
      --popeyes-teal: #004851;
      --footer-bg: #191919;
      --border-color: #e5e5e5;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
      background-color: #ffffff !important;
      color: #1a1a1a !important;
      line-height: 1.7;
      overflow-x: hidden;
    }
    .top-navbar {
      background-color: #ffffff !important;
      border-bottom: 1px solid #eeeeee !important;
      padding: 1rem 2rem;
      position: relative;
      z-index: 100;
    }
    .nav-container {
      max-width: 1170px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1.5rem;
    }
    .site-brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      text-decoration: none;
      flex-shrink: 0;
    }
    .site-brand img { height: 36px; width: auto; display: block; }
    .site-brand-title {
      font-size: 1.35rem;
      font-weight: 800;
      color: #1a1a1a !important;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .nav-menu {
      display: flex;
      list-style: none;
      gap: 1.6rem;
      align-items: center;
      flex-wrap: wrap;
    }
    .nav-menu li { list-style: none; margin: 0; padding: 0; }
    .nav-menu a {
      text-decoration: none;
      color: #333333 !important;
      font-size: 0.88rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      transition: color 0.2s;
    }
    .nav-menu a:hover,
    .nav-menu .current-menu-item > a { color: var(--popeyes-orange) !important; }
    .hero-banner {
      position: relative;
      width: 100%;
      height: 460px;
      background-size: cover;
      background-position: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: #ffffff !important;
    }
    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, rgba(25, 10, 0, 0.72) 100%);
      z-index: 1;
    }
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 820px;
      padding: 0 1.5rem;
    }
    .hero-title {
      font-size: 3rem !important;
      font-weight: 800 !important;
      color: #ffffff !important;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 0.8rem;
      text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
      opacity: 1 !important;
    }
    .hero-subtitle {
      font-size: 1.15rem !important;
      font-weight: 500;
      color: #f8f9fa !important;
      margin-bottom: 2.2rem;
      text-shadow: 0 1px 6px rgba(0, 0, 0, 0.45);
      opacity: 1 !important;
    }
    .hero-scroll-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 48px;
      height: 48px;
      border-radius: 50%;
      background-color: rgba(255, 107, 0, 0.85);
      border: 2px solid #ffffff;
      color: #ffffff !important;
      text-decoration: none;
      font-size: 1.3rem;
      font-weight: 700;
      transition: background-color 0.2s;
    }
    .hero-scroll-btn:hover { background-color: var(--popeyes-orange); }
    .page-banner {
      background-color: var(--popeyes-banner) !important;
      padding: 2.2rem 1.5rem;
      text-align: center;
    }
    .page-banner-title {
      font-size: 2rem !important;
      font-weight: 700 !important;
      color: #ffffff !important;
      margin: 0;
      opacity: 1 !important;
    }
    .main-container {
      max-width: 1170px;
      margin: 3.5rem auto;
      padding: 0 1.5rem;
      display: grid;
      grid-template-columns: 2.3fr 1fr;
      gap: 3rem;
      align-items: start;
    }
    .section-block-title {
      font-size: 1.75rem !important;
      font-weight: 800 !important;
      color: #1a1a1a !important;
      padding-bottom: 0.6rem;
      border-bottom: 3px solid var(--popeyes-orange);
      margin-bottom: 1.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      opacity: 1 !important;
    }
    .opinions-section {
      max-width: 1170px;
      margin: 2rem auto 4rem auto;
      padding: 0 1.5rem;
    }
    .opinions-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.8rem;
    }
    .opinion-card {
      background-color: #fff9f2 !important;
      border: 1.5px solid #ffd8bf !important;
      border-radius: 8px;
      padding: 1.6rem;
      display: flex;
      flex-direction: column;
      cursor: default !important;
    }
    .opinion-tag {
      align-self: flex-start;
      background-color: var(--popeyes-orange);
      color: #ffffff !important;
      font-size: 0.74rem;
      font-weight: 700;
      padding: 0.22rem 0.65rem;
      border-radius: 4px;
      text-transform: uppercase;
      margin-bottom: 0.9rem;
    }
    .opinion-card h3 {
      font-size: 1.12rem !important;
      font-weight: 700 !important;
      color: #1a1a1a !important;
      margin-bottom: 0.6rem;
      opacity: 1 !important;
    }
    .opinion-card p {
      font-size: 0.92rem !important;
      color: #4a4a4a !important;
      line-height: 1.65;
      margin-bottom: 1rem;
      flex-grow: 1;
      opacity: 1 !important;
    }
    .opinion-author {
      border-top: 1px solid #f1dcc9;
      padding-top: 0.75rem;
      font-size: 0.82rem;
      color: #666666 !important;
      font-weight: 600;
    }
    .page-container {
      max-width: 820px;
      margin: 3rem auto 4.5rem auto;
      padding: 0 1.5rem;
      min-height: 45vh;
    }
    .page-entry-content { font-size: 1rem; color: #2b2b2b; line-height: 1.75; }
    .page-entry-content p { margin-bottom: 1.2rem; }
    .contact-form-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 8px;
      padding: 2rem;
      margin-top: 1.5rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }
    .cf-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.2rem;
    }
    .cf-group { margin-bottom: 1.2rem; }
    .cf-label {
      display: block;
      font-size: 0.92rem;
      font-weight: 700;
      color: #1a1a1a;
      margin-bottom: 0.4rem;
    }
    .cf-label span { color: #dc2626; }
    .cf-sublabel {
      display: block;
      font-size: 0.78rem;
      color: #64748b;
      margin-top: 0.25rem;
    }
    .cf-input, .cf-textarea {
      width: 100%;
      padding: 0.65rem 0.85rem;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-family: inherit;
      font-size: 0.95rem;
      color: #1a1a1a;
      background: #ffffff;
    }
    .cf-textarea { min-height: 130px; resize: vertical; }
    .cf-submit {
      background-color: #1d6fa5 !important;
      color: #ffffff !important;
      border: none;
      padding: 0.75rem 1.8rem;
      border-radius: 4px;
      font-family: inherit;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
    }
    .cf-submit:hover { background-color: var(--popeyes-orange) !important; }
    .cf-alert {
      background-color: #ecfdf5;
      border: 1px solid #10b981;
      color: #065f46;
      padding: 1rem 1.2rem;
      border-radius: 6px;
      margin-bottom: 1.2rem;
      font-weight: 600;
    }
    .wpforms-container .wpforms-submit,
    .wpforms-container button[type=submit] {
      background-color: var(--popeyes-orange) !important;
      border-color: var(--popeyes-orange) !important;
      color: #ffffff !important;
      font-family: inherit !important;
      font-weight: 700 !important;
      border-radius: 4px !important;
      padding: 0.7rem 1.8rem !important;
      cursor: pointer;
    }
    .posts-column { display: flex; flex-direction: column; gap: 3rem; }
    .post-article {
      background-color: #ffffff !important;
      border-bottom: 1px solid #eeeeee;
      padding-bottom: 2.5rem;
      cursor: default !important;
    }
    .post-article:last-child { border-bottom: none; }
    .post-thumb {
      width: 100%;
      height: 320px;
      overflow: hidden;
      border-radius: 6px;
      margin-bottom: 1.5rem;
      border: 1px solid #eeeeee;
    }
    .post-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .post-title {
      font-size: 1.9rem !important;
      font-weight: 700 !important;
      color: #1a1a1a !important;
      margin-bottom: 0.9rem;
      line-height: 1.25;
      opacity: 1 !important;
      text-shadow: none !important;
    }
    .post-title a { color: inherit !important; text-decoration: none; }
    .post-excerpt {
      font-size: 0.98rem !important;
      color: #4a4a4a !important;
      line-height: 1.75;
      margin-bottom: 1.2rem;
      opacity: 1 !important;
    }
    .post-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 1.2rem;
      font-size: 0.85rem;
      color: #666666 !important;
      font-style: italic;
    }
    .post-meta span { display: inline-flex; align-items: center; gap: 0.4rem; }
    .meta-accent, .meta-accent a {
      color: var(--popeyes-orange) !important;
      font-weight: 600;
      font-style: normal;
      text-decoration: none;
    }
    .sidebar-column { display: flex; flex-direction: column; gap: 2.2rem; }
    .widget { width: 100%; }
    .widget-title {
      font-size: 1.25rem !important;
      font-weight: 700 !important;
      color: #1a1a1a !important;
      margin-bottom: 1rem;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--popeyes-orange);
      opacity: 1 !important;
    }
    .search-box { display: flex; gap: 0.5rem; }
    .search-input {
      flex: 1;
      padding: 0.65rem 0.9rem;
      border: 1px solid #cccccc;
      border-radius: 3px;
      font-family: inherit;
      font-size: 0.9rem;
      color: #333333;
      background: #ffffff;
    }
    .search-btn {
      background-color: var(--popeyes-orange) !important;
      color: #ffffff !important;
      border: none;
      padding: 0.65rem 1.2rem;
      border-radius: 3px;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
    }
    .widget-list { list-style: none; }
    .widget-list li {
      padding: 0.55rem 0;
      border-bottom: 1px solid #f2f2f2;
      font-size: 0.92rem;
    }
    .widget-list li:last-child { border-bottom: none; }
    .widget-link, .widget-list a {
      color: var(--popeyes-orange) !important;
      text-decoration: none;
      font-weight: 500;
    }
    .widget-text-static { color: var(--popeyes-orange) !important; font-weight: 500; }
    .site-footer {
      background-color: var(--footer-bg) !important;
      color: #cccccc !important;
      padding: 2.2rem 1.5rem;
      text-align: center;
      margin-top: 4rem;
    }
    .footer-links {
      display: flex;
      justify-content: center;
      gap: 2rem;
      list-style: none;
      margin-bottom: 1rem;
      flex-wrap: wrap;
    }
    .footer-links a {
      color: var(--popeyes-orange) !important;
      text-decoration: none;
      font-size: 0.95rem;
      font-weight: 600;
    }
    .footer-developer {
      font-size: 0.98rem;
      font-weight: 700;
      color: #ffffff !important;
      margin-bottom: 0.5rem;
    }
    .footer-credits {
      font-size: 0.82rem;
      color: #aaaaaa !important;
      line-height: 1.6;
    }
    .hero-subnav-wrap {
      background-color: #ffffff !important;
      border-bottom: 1.5px solid #eeeeee !important;
      position: sticky;
      top: 0;
      z-index: 90;
    }
    .hero-subnav {
      max-width: 1170px;
      margin: 0 auto;
      padding: 0 1.5rem;
      display: flex;
      justify-content: center;
      gap: 0.5rem;
      flex-wrap: wrap;
    }
    .subnav-btn {
      background: transparent;
      border: none;
      border-bottom: 3px solid transparent;
      padding: 1rem 1.5rem;
      font-family: inherit;
      font-size: 0.9rem;
      font-weight: 700;
      color: #4a4a4a;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      cursor: pointer;
      transition: color 0.2s, border-color 0.2s;
      text-decoration: none;
      display: inline-block;
    }
    .subnav-btn:hover { color: var(--popeyes-orange); }
    .subnav-btn.active {
      color: var(--popeyes-orange);
      border-bottom-color: var(--popeyes-orange);
    }
    .explore-panel { display: none; }
    .explore-panel.active { display: block; }
    @media (max-width: 900px) {
      .main-container, .opinions-grid, .cf-row { grid-template-columns: 1fr; }
      .hero-title { font-size: 2.1rem !important; }
      .nav-menu { gap: 1rem; font-size: 0.8rem; }
    }
  </style>
  <?php if (function_exists('wp_head')) wp_head(); ?>
</head>
<body <?php if (function_exists('body_class')) body_class(); ?>>
  <?php if (function_exists('wp_body_open')) wp_body_open(); ?>

  <?php
    $assets_url = function_exists('get_template_directory_uri') ? get_template_directory_uri() . '/assets/' : 'assets/';
    $home_link = function_exists('home_url') ? esc_url(home_url('/')) : './';
    $contacto_link = function_exists('home_url') ? esc_url(home_url('/contacto/')) : '#contacto';
  ?>

  <header class="top-navbar">
    <div class="nav-container">
      <a href="<?php echo $home_link; ?>" class="site-brand">
        <img src="<?php echo $assets_url; ?>popeyes-logo.svg" alt="Popeyes Louisiana Kitchen">
        <span class="site-brand-title">Popeyes</span>
      </a>
      <?php if (function_exists('has_nav_menu') && has_nav_menu('primary')) : ?>
        <?php
          wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'nav-menu',
            'depth'          => 1,
          ));
        ?>
      <?php else : ?>
        <ul class="nav-menu">
          <li><a href="<?php echo $home_link; ?>">Inicio</a></li>
          <li><a href="<?php echo $home_link; ?>#especialidades">Menú</a></li>
          <li><a href="<?php echo $home_link; ?>#especialidades">Promociones</a></li>
          <li><a href="<?php echo $contacto_link; ?>">Contacto</a></li>
        </ul>
      <?php endif; ?>
    </div>
  </header>
