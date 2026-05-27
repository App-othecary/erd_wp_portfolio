<?php
function erdportfolio_custom_post_types() {
//Events Post Type
    register_post_type('event', array(
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', ),
        'rewrite' => array('slug' => 'events'),
        'has_archive' => true,
        'public' => true,
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'Events',
            'add_new_item' => 'Add New Event',
            'edit_item' => 'Edit Event',
            'all_items' => 'All Events',
            'singular_name' => 'Event'
        ),
        'menu_icon' => 'dashicons-calendar',
        'supports' => array('title', 'editor', 'thumbnail')
    ));

//Projects Post Type
    register_post_type('project', array(
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', ),
        'rewrite' => array('slug' => 'projects'),
        'has_archive' => true,
        'public' => true,
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'Projects',
            'add_new_item' => 'Add New Project',
            'edit_item' => 'Edit Project',
            'all_items' => 'All Projects',
            'singular_name' => 'Project'
        ),
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'editor', 'thumbnail')
    ));

//Techstack Post Type
    register_post_type('techstack', array(
        'show_in_rest' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', ),
        'rewrite' => array('slug' => 'techstack'),
        'has_archive' => true,
        'public' => true,
        'show_in_rest' => true,
        'labels' => array(
            'name' => 'Techstack',
            'add_new_item' => 'Add New Techstack',
            'edit_item' => 'Edit Techstack',
            'all_items' => 'All Techstack',
            'singular_name' => 'Tech'
        ),
        'menu_icon' => 'dashicons-forms',
    ));
}
add_action('init', 'erdportfolio_custom_post_types');