<?php
get_header();

while(have_posts()) {
  the_post();
  pageBanner(array(
    'title' => get_the_title(),
    'subtitle' => get_field('page_banner_subtitle'),
    'image' => get_field('page_banner_background_image')
  )); 
  ?>  
    <div class="container container--narrow page-section">
        <div class="metabox metabox--position-up metabox--with-home-link">
        <p>
          <a class="metabox__blog-home-link" href="<?php echo get_post_type_archive_link('techstack'); ?>"
          ><i class="fa fa-home" aria-hidden="true"></i>TechStack Component</a> <span class=
          "metabox__main"><?php the_title(); ?></span>
        </p>
      </div>
     

      <div class="generic-content">
        <div class ="row group">
          <div class="one-third">
            <?php the_post_thumbnail('medium'); ?>
          </div>
          <div class="two-thirds">
            <?php the_content(); ?>
          </div>
      </div>

      <?php 
      $relatedProjects = get_field('related_projects');

      if ($relatedProjects) {
        echo '<hr class="section-break">';
        echo'  <h2 class="headline headline--medium">Projects using ' . get_the_title() . ' in Tech Stack</h2>';
        echo '<ul class="link-list min-list">';
        foreach($relatedProjects as $project) { ?>
        
           <li><a href="
              <?php echo get_the_permalink($project); ?>
              ">
              <?php echo get_the_title($project); ?>

            </a>
            </li>

        <?php }

        echo '</ul>';
      }
      ?>
    </div>
    <?php
}
get_footer();   
?>