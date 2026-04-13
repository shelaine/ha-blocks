<?php

function ha_search_render_cb($atts, $content, $blocks) {
    //$placeholder = get_template_directory_uri() . '/template-parts/logo.png';
    //$logoImageUrl = isset($atts['logoImageUrl']) ? $atts['logoImageUrl'] : $placeholder;
    $blockProps = get_block_wrapper_attributes();

    ob_start(); // Turn on output buffering
?>

    <div <?php echo $blockProps; ?>>

        <form id="search-form-page" class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">

            <label class="wp-block-search__label screen-reader-text" for="wp-block-search__input-1">
                <?php _e( 'Search for:', 'healagain' ); ?>
            </label>
        
            <input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search Our Products', 'healagain' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
            <button type="submit" aria-label="submit search" class="search-submit">
                <svg id="search-icon" viewBox="0 0 24 24" width="24" height="24">
                    <path d="M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z"></path>
                </svg>
            </button>
        
        </form>

    </div>

<?php

$output = ob_get_contents(); // collect output
ob_end_clean(); // Turn off ouput buffer

return $output; // Print output
}