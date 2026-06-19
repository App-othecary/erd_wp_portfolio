
<?php
get_header();
pageBanner(array(
  'title' => 'All Projects',
  'subtitle' => 'Here we post portfolio pieces, case studies and more. Check back often for updates!',
  'image' => get_field('page_banner_background_image')
));
?>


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