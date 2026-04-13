<?php

function ha_products_render_cb($atts) {

    //$arrowBg = isset($atts['arrowBg']) ? esc_attr($atts['arrowBg']) : "#134269";

    $blockProps = get_block_wrapper_attributes();

    $args = [
    'post_type'       => 'product',
    'post_status'     => 'publish',
    'posts_per_page'  => -1,
    'orderby'         => 'title',
    'order'           => 'asc',
    'tax_query' => array(
        array(
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'exclude-from-catalog',
            'operator' => 'NOT IN',
        ),
    ),
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'name',
            'terms'    => 'uncategorized',
            'operator' => 'NOT IN',
        ),
    ),
    ];

    // Check if we are on a taxonomy page
    if (is_tax()) {
        // Get the current queried object (taxonomy term)
        $queried_object = get_queried_object();
        // Check if it's a valid term object and it belongs to one of our custom taxonomies
        if ($queried_object && isset($queried_object->taxonomy)) {
            $taxonomy = $queried_object->taxonomy;
            if ($taxonomy === 'product_cat' || $taxonomy === 'ingredient' || $taxonomy === 'benefit') {
                // If so, add taxonomy query to retrieve only products in this category
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => $taxonomy,
                        'field'    => 'id',
                        'terms'    => $queried_object->term_id,
                    ),
                );
            }
        }
    }

    $query = new WP_Query($args);

    ob_start();

    ?>

    <div <?php echo $blockProps; ?>>

        <div class="product-page-inner">

            <div class="product-page-sort">

                <?php

                $benefits = get_terms( array(
                    'taxonomy'   => 'benefit',
                    'orderby'    => 'name',
                    'order'      => 'ASC',
                    'hide_empty' => true,
                ) );

                $categories = get_categories( array(
                    'taxonomy'   => 'product_cat',
                    'orderby'    => 'name',
                    'order'      => 'ASC',
                    'hide_empty' => true,
                ) );

                $ingredients = get_terms( array(
                    'taxonomy'   => 'ingredient',
                    'orderby'    => 'name',
                    'order'      => 'ASC',
                    'hide_empty' => true,
                ) );

                if ( ! function_exists( 'generate_links' ) ) {
                    function generate_links( $terms, $taxonomy ) {
                        $links = '';
                        // Get the current queried object (taxonomy term)
                        $queried_object = get_queried_object();
                        foreach ( $terms as $term ) {
                            $link = get_term_link( $term, $taxonomy );
                            if ( ! is_wp_error( $link ) ) {
                                $active_class = ( $queried_object && $queried_object->term_id == $term->term_id ) ? 'active' : '';
                
                                if ( $active_class ) {
                
                                    $links .= '<li class="' . $active_class . '"><a href="' . site_url() . '/products/">' . esc_html( $term->name ) . '</a></li>';
                
                                } else {
                
                                    $links .= '<li><a href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a></li>';
                
                                }
                            }
                        }
                        return rtrim( $links, ', ' );
                    }
                }
                

                ?>

                <ul class="product-page-sort-tax" aria-label="Benefits:">
                    <?php
                    if ($benefits) {
                        echo generate_links($benefits, 'benefit');
                    } else {
                        echo 'No categories found.';
                    }
                    ?>
                </ul>

                <ul class="product-page-sort-tax" aria-label="Categories:">
                    <?php
                    if ($categories) {
                        echo generate_links($categories, 'product_cat');
                    } else {
                        echo 'No categories found.';
                    }
                    ?>
                </ul>
              
                <ul class="product-page-sort-tax" aria-label="Active Ingredients:">
                    <?php
                    if ($ingredients) {
                        echo generate_links($ingredients, 'ingredient');
                    } else {
                        echo 'No tags found.';
                    }
                    ?>
                </ul>
        
            </div>

            <div class="product-page-products">

                <?php

                if ( $query->have_posts() ) {
                    while ( $query->have_posts() ) {
                        $query->the_post();
                        $product = wc_get_product( get_the_ID() );

                        ?>

                        <div class="product-page-product">

                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('full'); ?>
                                <h3><?php the_title(); ?></h3>
                                <p class="product-sort-price">Starting at <span class="product-sort-price-value">$<?php echo $product->get_price(); ?></span></p>
                            
                                <button class="select-options">
                                    <a href="<?php the_permalink(); ?>">
                                        Select Options
                                    </a>
                                </button>
                                
                            </a>

                        </div>

                        <?php

                        /*
                        $post_type = 'products';
                        $taxonomies = get_object_taxonomies($post_type);

                        if (!empty($taxonomies)) {
                            foreach ($taxonomies as $taxonomy) {
                                $post_terms = get_the_terms(get_the_ID(), $taxonomy);
                                if ($post_terms && !is_wp_error($post_terms)) {
                                    foreach ($post_terms as $term) {
                                        $term_link = get_term_link($term);
                                        if (!is_wp_error($term_link)) {
                                            echo '<a href="' . esc_url($term_link) . '" class="wp-block-button__link wp-element-button">' . esc_html($term->name) . '</a>';
                                        }
                                    }
                                }
                            }
                        }
                        */
                    
                    }
                } 
                ?>

            </div>

        </div>

    </div>

    <?php

    wp_reset_postdata();

    $output = ob_get_contents();
    ob_end_clean();

    return $output;
}