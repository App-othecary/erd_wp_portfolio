<?php   
function pageBanner ($args = NULL) {
    if (!isset($args['title'])) {
        $args['title'] = get_the_title();
    }
    if (!isset($args['subtitle'])) {
        $args['subtitle'] = get_field('page_banner_subtitle');
    }
    if (!isset($args['image'])) {
        if (get_field('page_banner_background_image')) {
            $args['image'] = get_field('page_banner_background_image')['sizes']['pageBanner'];
        } else {
            $args['image'] = get_theme_file_uri('/images/erd-hero.png');
        }
    }
?>  
    <div class="page-banner">
      <div class="page-banner__bg-image" style="background-image: url(<?php 
        echo $args['image'];
        ?>)
      "></div>
      <div class="page-banner__content container container--narrow">
        <h1 class="page-banner__title"><?php echo $args['title']; ?></h1>
        <div class="page-banner__intro">
          <p><?php echo $args['subtitle']; ?></p>
        </div>
      </div>
    </div>
<?php
}

function erdportfolio_files() {
    wp_enqueue_script('glidejs', get_theme_file_uri('/build/index.js'), array('jquery'), '1.0', true);
    wp_enqueue_style('erdportfolio_main_styles', get_theme_file_uri('/build/style-index.css'));
    wp_enqueue_style('erdportfolio_extra_styles', get_theme_file_uri('/build/index.css'));
    wp_enqueue_style('font-awesome', '//maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css');   
    wp_enqueue_style('custom-google-fonts', '//fonts.googleapis.com/css?family=Ysabeau+Infant:100,300,400,400i,700,700i|Ysabeau:300,300i,400,400i,700,700i');
    wp_enqueue_style('theme-colors', get_theme_file_uri('/css/constants/colors.css'));
    // Debug script for carousel (only for admins)
    if (current_user_can('manage_options')) {
        wp_enqueue_script('carousel-debug', get_theme_file_uri('/build/carousel-debug.js'), array(), '1.0', true);
    }
}
add_action('wp_enqueue_scripts', 'erdportfolio_files');

function erdportfolio_features() {
    register_nav_menus(array(
        'headerMenuLocation' => 'Header Menu Location'
    ));
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_image_size('techStackLandscape', 400, 260, true);
    add_image_size('techStackPortrait', 480, 650, true);
    add_image_size('pageBanner', 1500, 350, true);
}
add_action('after_setup_theme', 'erdportfolio_features');

function be_menu_item_classes( $classes, $item, $args ) {
 
  if( 'headerMenuLocation' !== $args->theme_location )
    return $classes;
 
  if( ( get_post_type() == 'post' && 'blog' == $item->title))
    $classes[] = 'current-menu-item';
     
  return array_unique( $classes );
}
add_filter( 'nav_menu_css_class', 'be_menu_item_classes', 10, 3 );

function erdportfolio_adjust_queries($query) {
    if (!is_admin() AND is_post_type_archive('project') AND $query->is_main_query()) {
        $query->set('posts_per_page', -1);
        $query->set('orderby', 'title');
        $query->set('order', 'ASC');
    }

    if (!is_admin() AND is_post_type_archive('event') AND $query->is_main_query()) {
        $today = date('Ymd');
        $query->set('meta_key', 'event_date');
        $query->set('orderby', 'meta_value_num');
        $query->set('order', 'ASC');
        $query->set('meta_query', array(
            array(
                'key' => 'event_date',
                'compare' => '>=',
                'value' => $today,
            )
        ));
    }
}

add_action('pre_get_posts', 'erdportfolio_adjust_queries');

?>