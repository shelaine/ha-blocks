<?php

// Add custom taxonomy "ingredient" for WooCommerce products
function register_ingredients_taxonomy() {
    $labels = array(
        'name'                       => _x( 'Active Ingredients', 'taxonomy general name', 'textdomain' ),
        'singular_name'              => _x( 'Active Ingredient', 'taxonomy singular name', 'textdomain' ),
        'search_items'               => __( 'Search Active Ingredients', 'textdomain' ),
        'popular_items'              => __( 'Popular Active Ingredients', 'textdomain' ),
        'all_items'                  => __( 'All Active Ingredients', 'textdomain' ),
        'parent_item'                => null,
        'parent_item_colon'          => null,
        'edit_item'                  => __( 'Edit Active Ingredient', 'textdomain' ),
        'update_item'                => __( 'Update Active Ingredient', 'textdomain' ),
        'add_new_item'               => __( 'Add New Active Ingredient', 'textdomain' ),
        'new_item_name'              => __( 'New Active Ingredient Name', 'textdomain' ),
        'separate_items_with_commas' => __( 'Separate Active Ingredients with commas', 'textdomain' ),
        'add_or_remove_items'        => __( 'Add or remove Active Ingredients', 'textdomain' ),
        'choose_from_most_used'      => __( 'Choose from the most used Active Ingredients', 'textdomain' ),
        'not_found'                  => __( 'No Active Ingredients found.', 'textdomain' ),
        'menu_name'                  => __( 'Active Ingredients', 'textdomain' ),
    );

    $args = array(
        'hierarchical'          => false,
        'labels'                => $labels,
        'show_ui'               => true,
        'show_admin_column'     => true,
        'update_count_callback' => '_update_post_term_count',
        'query_var'             => true,
        'rewrite'               => array( 'slug' => 'ingredient' ),
    );

    register_taxonomy( 'ingredient', 'product', $args );
}

add_action( 'init', 'register_ingredients_taxonomy' );
