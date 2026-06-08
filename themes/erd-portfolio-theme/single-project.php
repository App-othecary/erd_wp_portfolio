<?php
get_header();
while(have_posts()) {
  the_post(); 
  pageBanner();
  ?>
  
    <div class="container container--narrow page-section">
        <div class="metabox metabox--position-up metabox--with-home-link">
        <p>
          <a class="metabox__blog-home-link" href="<?php echo get_post_type_archive_link('project'); ?>"
          ><i class="fa fa-home" aria-hidden="true"></i>Portfolio Projects</a> <span class=
          "metabox__main"><?php the_title(); ?></span>
        </p>
      </div>
      <div class="generic-content">
        <?php the_content(); ?>
      </div>


<?php 
$relatedTechStack = new WP_Query(array(
      'posts_per_page' => -1,
      'post_type' => 'techstack',
    
      'orderby' => 'title',
      'order' => 'ASC',
      'meta_query' => array(
  
          array(
           'key' => 'related_projects',
           'compare' => 'LIKE',
           'value' => '"' . get_the_ID() . '"'
          )
        )
   )
  );
if ($relatedTechStack->have_posts()) {
  
  echo '<hr class="section-break">';
echo '<h2 class="headline headline--medium">'. get_the_title() . ' Techstack</h2>';

  echo '<ul class="techstack-cards">';
  while($relatedTechStack->have_posts()) {
    $relatedTechStack->the_post();?>
          <li class= "techstack-card__list-item">
            <a class="techstack-card" href="<?php the_permalink();?>">
              <img class="techstack-card__image" src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title(); ?>">
              <span class="techstack-card__name"><?php the_title(); ?></span>
               
            </a>
          </li>
          <?php }
          echo '</ul>';
}
          wp_reset_postdata();
           ?>
      

    </div>
    <?php


  // Related Events
    $today = date('Ymd');
    $homepageEvents = new WP_Query(array(
      'posts_per_page' => 2,
      'post_type' => 'event',
      'meta_key' => 'event_date',
      'orderby' => 'meta_value_num',
      'order' => 'ASC',
      'meta_query' => array(
          array(
            'key' => 'event_date',
            'compare' => '>=',
            'value' => $today,
            'type' => 'numeric'
          ),
          array(
           'key' => 'related_projects',
           'compare' => 'LIKE',
           'value' => '"' . get_the_ID() . '"'
          )
        )
   )
  );
if ($homepageEvents->have_posts()) {
  
  echo '<hr class="section-break">';
echo '<h2 class="headline headline--medium">Upcoming '. get_the_title() . ' events</h2>';

  while($homepageEvents->have_posts()) {
    $homepageEvents->the_post();}}
          get_template_part('template-parts/content-event');
           ?>
          <p class="t-center no-margin"><a href="<?php echo get_post_type_archive_link('event'); ?>" class="btn btn--blue">View All Events</a></p>
    </div>
    <?php
}
get_footer();   
?>