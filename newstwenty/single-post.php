<?php
/**
 * Single post template using the Vitrinum editorial identity.
 *
 * @package NewsTwenty
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'vitrinum-editorial-post' ); ?>>
<?php wp_body_open(); ?>
<a class="v-skip-link" href="#vitrinum-content">Pular para o conteúdo</a>
<main class="v-page v-post-page">
  <?php get_template_part( 'template-parts/vitrinum', 'header' ); ?>

  <article id="vitrinum-content" <?php post_class( 'v-article' ); ?>>
    <header class="v-article-header">
      <a class="v-back-link" href="<?php echo esc_url( home_url( '/#leituras' ) ); ?>">← leituras</a>
      <?php $categories = get_the_category(); ?>
      <?php if ( ! empty( $categories ) ) : ?>
        <div class="v-label v-article-category">
          <?php foreach ( $categories as $index => $category ) : ?>
            <?php if ( $index > 0 ) : ?><span aria-hidden="true"> · </span><?php endif; ?>
            <a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h1 class="v-article-title"><?php the_title(); ?></h1>
      <?php if ( has_excerpt() ) : ?>
        <p class="v-article-excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
      <?php endif; ?>
      <div class="v-article-meta">
        <span>por <?php the_author_posts_link(); ?></span>
        <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
        <?php if ( get_the_date( 'U' ) !== get_the_modified_date( 'U' ) ) : ?>
          <span>atualizado em <?php echo esc_html( get_the_modified_date( 'd M Y' ) ); ?></span>
        <?php endif; ?>
      </div>
    </header>

    <?php if ( has_post_thumbnail() ) : ?>
      <figure class="v-article-cover">
        <?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
        <?php if ( $caption = get_the_post_thumbnail_caption() ) : ?>
          <figcaption><?php echo esc_html( $caption ); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endif; ?>

    <div class="v-article-content">
      <?php while ( have_posts() ) : the_post(); ?>
        <?php the_content(); ?>
        <?php wp_link_pages( array( 'before' => '<nav class="v-page-links" aria-label="Páginas do artigo">' . esc_html__( 'Páginas:', 'newstwenty' ), 'after' => '</nav>' ) ); ?>
      <?php endwhile; ?>
    </div>

    <?php $tags = get_the_tag_list( '<div class="v-article-tags">', '', '</div>' ); ?>
    <?php if ( $tags ) : ?><?php echo wp_kses_post( $tags ); ?><?php endif; ?>

    <nav class="v-post-navigation" aria-label="Navegação entre artigos">
      <div><?php previous_post_link( '%link', '← %title' ); ?></div>
      <div><?php next_post_link( '%link', '%title →' ); ?></div>
    </nav>
  </article>

  <?php
  $related = new WP_Query( array(
    'posts_per_page'      => 3,
    'post_status'         => 'publish',
    'post__not_in'        => array( get_the_ID() ),
    'ignore_sticky_posts' => true,
    'category__in'        => wp_get_post_categories( get_the_ID() ),
  ) );
  if ( ! $related->have_posts() ) {
    wp_reset_postdata();
    $related = new WP_Query( array(
      'posts_per_page'      => 3,
      'post_status'         => 'publish',
      'post__not_in'        => array( get_the_ID() ),
      'ignore_sticky_posts' => true,
    ) );
  }
  ?>
  <?php if ( $related->have_posts() ) : ?>
    <section class="v-related" aria-labelledby="v-related-title">
      <div class="v-small">continue a leitura</div>
      <h2 id="v-related-title">Mais perguntas, outras análises.</h2>
      <div class="v-related-list">
        <?php while ( $related->have_posts() ) : $related->the_post(); ?>
          <a class="v-related-item" href="<?php the_permalink(); ?>">
            <span><?php the_title(); ?></span>
            <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
          </a>
        <?php endwhile; ?>
      </div>
    </section>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <?php if ( comments_open() || get_comments_number() ) : ?>
    <section class="v-comments" aria-label="Comentários">
      <?php comments_template(); ?>
    </section>
  <?php endif; ?>

  <?php get_template_part( 'template-parts/vitrinum', 'footer' ); ?>
</main>
<?php wp_footer(); ?>
</body>
</html>
