<?php

// Add custom taxonomy "benefit" for WooCommerce products
function register_benefits_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Benefits', 'taxonomy general name', 'textdomain' ),
        'singular_name'              => _x( 'Benefit', 'taxonomy singular name', 'textdomain' ),
        'search_items'               => __( 'Search Benefits', 'textdomain' ),
        'popular_items'              => __( 'Popular Benefits', 'textdomain' ),
        'all_items'                  => __( 'All Benefits', 'textdomain' ),
        'parent_item'                => null,
        'parent_item_colon'          => null,
        'edit_item'                  => __( 'Edit Benefit', 'textdomain' ),
        'update_item'                => __( 'Update Benefit', 'textdomain' ),
        'add_new_item'               => __( 'Add New Benefit', 'textdomain' ),
        'new_item_name'              => __( 'New Benefit Name', 'textdomain' ),
        'separate_items_with_commas' => __( 'Separate benefits with commas', 'textdomain' ),
        'add_or_remove_items'        => __( 'Add or remove benefits', 'textdomain' ),
        'choose_from_most_used'      => __( 'Choose from the most used benefits', 'textdomain' ),
        'not_found'                  => __( 'No benefits found.', 'textdomain' ),
        'menu_name'                  => __( 'Benefits', 'textdomain' ),
    );

    $args = array(
        'hierarchical'          => false,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'             => true,
        'rewrite'               => array( 'slug' => 'benefit' ),
    );

    register_taxonomy( 'benefit', 'product', $args );
}

add_action( 'init', 'register_benefits_taxonomy' );
