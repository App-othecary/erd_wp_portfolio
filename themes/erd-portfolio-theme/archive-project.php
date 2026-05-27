
<?php
get_header();
?>
<div class="page-banner">
      <div class="page-banner__bg-image" style="background-image: url(<?php echo get_theme_file_uri
      ('/images/erd-hero.png') ?>"></div>
      <div class="page-banner__content container container--narrow">
        <h1 class="page-banner__title">All Projects</h1>
        <div class="page-banner__intro">
          <p>Here we post portfolio pieces, case studies and more. Check back often for updates!</p>
        </div>
      </div>
    </div>
<div class="container container--narrow page-section">
<ul class="link-list min-list">
  <?php while(have_posts()) {
    the_post();?>
    <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
    <?php
      }
    echo paginate_links();
    
    ?>  
</ul>
    <hr class="section-break" >
    <p> <a href="<?php echo site_url('/events'); ?>" class="btn btn--blue">View past events archive</a></p>
</div>
<?php
get_footer();

?> 