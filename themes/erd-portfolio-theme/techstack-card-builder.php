<?php
/**
 * Techstack carousel and card rendering helper.
 * This file builds the Techstack carousel cards from the custom techstack post type. WN
 */

if ( ! function_exists( 'erdportfolio_print_techstack_card' ) ) {
  /**
   * Output a single techstack card slide. WN
   *
   * @return void
   */
  function erdportfolio_print_techstack_card() {
    $thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
    $raw_excerpt = get_the_excerpt();
    if ( ! $raw_excerpt ) {
      $raw_excerpt = wp_strip_all_tags( get_the_content() );
    }
    // Trim to 12 words for the card teaser. WN
    $teaser = wp_trim_words( $raw_excerpt, 12, '' );
    ?>
    <div class="glide__slide techstack-card-slide">
      <article class="techstack-card">
        <a class="techstack-card__link" href="<?php echo esc_url( get_permalink() ); ?>">
          <?php if ( $thumbnail_url ) : ?>
            <div class="techstack-card__image" style="background-image: url('<?php echo esc_url( $thumbnail_url ); ?>');"></div>
          <?php else: ?>
            <div class="techstack-card__image techstack-card__image--placeholder"></div>
          <?php endif; ?>

          <div class="techstack-card__body">
            <h3 class="techstack-card__title"><?php the_title(); ?></h3>
            <p class="techstack-card__description"><?php echo esc_html( $teaser ); ?> <a class="techstack-card__readmore" href="<?php echo esc_url( get_permalink() ); ?>">...read more</a></p>
          </div>
        </a>
      </article>
    </div>
    <?php
  }
}

if ( ! function_exists( 'erdportfolio_render_techstack_carousel' ) ) {
  /**
   * Query techstack posts and render the carousel wrapper. WN
   *
   * @param array $args Optional custom query args to modify the carousel output. WN
   * @return void
   */
  function erdportfolio_render_techstack_carousel( $args = array() ) {
    $default_args = array(
      'post_type'      => 'techstack',
      'posts_per_page' => -1,
      'orderby'        => 'title',
      'order'          => 'ASC',
    );

    $query_args = array_merge( $default_args, $args );
    $techstack_query = new WP_Query( $query_args );

    if ( ! $techstack_query->have_posts() ) {
      return;
    }
    ?>
    <section class="techstack-carousel">
      <div class="glide">
        <div class="glide__track" data-glide-el="track">
          <div class="glide__slides">
            <?php while ( $techstack_query->have_posts() ) : $techstack_query->the_post(); ?>
              <?php erdportfolio_print_techstack_card(); ?>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="slider__bullets glide__bullets" data-glide-el="controls[nav]"></div>
      </div>
    </section>
    <?php
  }
}
if ( ! function_exists( 'erdportfolio_render_techstack_carousel' ) ) {
  /**
    * Query techstack posts and render the carousel wrapper. WN
    *
    * @param array $args Optional custom query args to modify the carousel output. WN
    * @return void
    */
  function erdportfolio_render_techstack_carousel( $args = array() ) {
    $default_args = array(
      'post_type'      => 'techstack',
      'posts_per_page' => -1,
      'orderby'        => 'title',
      'order'          => 'ASC',
    );

    $query_args = array_merge( $default_args, $args );
    $techstack_query = new WP_Query( $query_args );

    if ( ! $techstack_query->have_posts() ) {
      return;
    }
    ?>
    <section class="techstack-carousel">
      <div class="glide">
        <div class="glide__track" data-glide-el="track">
          <div class="glide__slides">
            <?php while ( $techstack_query->have_posts() ) : $techstack_query->the_post(); ?>
              <?php erdportfolio_print_techstack_card(); ?>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="slider__bullets glide__bullets" data-glide-el="controls[nav]"></div>
      </div>
    </section>
    <?php

    wp_reset_postdata();
  }
}

if ( ! function_exists( 'erdportfolio_print_project_card' ) ) {
  /**
    * Output a single project card slide.
    *
    * @return void
    */
  function erdportfolio_print_project_card() {
    $thumbnail_url = get_the_post_thumbnail_url( get_the_ID(), 'large' );
    $raw_excerpt = get_the_excerpt();
    if ( ! $raw_excerpt ) {
      $raw_excerpt = wp_strip_all_tags( get_the_content() );
    }
    $teaser = wp_trim_words( $raw_excerpt, 15, '' );
    ?>
    <div class="glide__slide project-card-slide">
      <article class="project-card">
        <a class="project-card__link" href="<?php echo esc_url( get_permalink() ); ?>">
          <?php if ( $thumbnail_url ) : ?>
            <div class="project-card__image" style="background-image: url('<?php echo esc_url( $thumbnail_url ); ?>');"></div>
          <?php else: ?>
            <div class="project-card__image project-card__image--placeholder"></div>
          <?php endif; ?>

          <div class="project-card__body">
            <h3 class="project-card__title"><?php the_title(); ?></h3>
            <p class="project-card__description"><?php echo esc_html( $teaser ); ?> <a class="project-card__readmore" href="<?php echo esc_url( get_permalink() ); ?>">...read more</a></p>
          </div>
        </a>
      </article>
    </div>
    <?php
  }
}

if ( ! function_exists( 'erdportfolio_render_projects_carousel' ) ) {
  /**
    * Query project posts and render the carousel wrapper.
    *
    * @param array $args Optional custom query args to modify the carousel output.
    * @return void
    */
  function erdportfolio_render_projects_carousel( $args = array() ) {
    $default_args = array(
      'post_type'      => 'project',
      'posts_per_page' => -1,
      'orderby'        => 'date',
      'order'          => 'DESC',
    );

    $query_args = array_merge( $default_args, $args );
    $projects_query = new WP_Query( $query_args );

    if ( ! $projects_query->have_posts() ) {
      return;
    }
    ?>
    <section class="projects-carousel">
      <div class="glide">
        <div class="glide__track" data-glide-el="track">
          <div class="glide__slides">
            <?php while ( $projects_query->have_posts() ) : $projects_query->the_post(); ?>
              <?php erdportfolio_print_project_card(); ?>
            <?php endwhile; ?>
          </div>
        </div>
        <div class="slider__bullets glide__bullets" data-glide-el="controls[nav]"></div>
      </div>
    </section>
    <?php

    wp_reset_postdata();
  }
}
