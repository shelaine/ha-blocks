<?php

function ha_nav_render_cb($atts, $content, $blocks) {
    $placeholder = get_template_directory_uri() . '/template-parts/logo.png';
    $logoImageUrl = isset($atts['logoImageUrl']) ? $atts['logoImageUrl'] : $placeholder;
    $blockProps = get_block_wrapper_attributes();

    $siteUrl = get_site_url();

    ob_start(); // Turn on output buffering

    ?>
    <div <?php echo $blockProps; ?>>
        <div class="header-inner">
            <div class="ha-menu-left">
                <nav>
                    <div class="menu-shop-by-container">
                        <ul id="menu-shop-by" class="ha-menu">
                            <?php
                            if (in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {

                                // Get WooCommerce products for the main menu
                                $args = array(
                                    'post_type' => 'product',
                                    'posts_per_page' => -1, // Retrieve all products
                                    'order' => 'ASC',
                                    'meta_query' => array(
                                        array(
                                            'key' => 'product_menu',
                                            'value' => '1',
                                            'compare' => '='
                                        )
                                    )
                                );
                            
                                $products = new WP_Query($args);

                                // Output main product menu
                                if ($products->have_posts()) {

                                ?>

                                <li class="menu-item parent-menu-item"><a href="#">Product</a>
                                    <div class="megamenu-submenu-container">
                                        <div class="megamenu-submenu-container-inner">
                                            <ul class="sub-menu">

                                    <?php
                                        while ($products->have_posts()) {
                                            $products->the_post();
                                            ?>
                                            <li class="menu-item product-menu-item flex-menu-item menu-item-<?php echo get_the_ID(); ?>">

                                                <a href="<?php the_permalink(); ?>">
                                                <?php if (has_post_thumbnail()) { ?>
                                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>" alt="<?php the_title(); ?>">
                                                <?php } else { ?>
                                                    <img src="<?php echo wc_placeholder_img_src(); ?>" alt="Placeholder" width="150" height="150">
                                                <?php } ?>

                                                    <span class="menu-product-title"><?php the_title(); ?></span>
                                                </a>
                                                    
                                                <!-- Displaying post type tags with links to the tag pages -->
                                                <div class="menu-product-tags">
                                                <?php
                                                    $ingredients = wp_get_post_terms(get_the_ID(), 'ingredient');
                                                    if ($ingredients) {
                                                        foreach ($ingredients as $ingredient) {
                                                           
                                                            echo '<a href="' . $siteUrl  . '/ingredient/' . sanitize_title($ingredient->name) . '" class="tag-' . sanitize_title($ingredient->name) . '">' . $ingredient->name . '</a>';
                                                        }
                                                    }
                                                ?>                                                
                                                </div>
                                            </li>
                                            <?php
                                        }
                                    ?>

                                                    <div class="sub-menu-view-all">
                                                        <a href="<?php echo $siteUrl ?>/products/">
                                                            <span>View all Products</span>
                                                            <svg data-name="forward-arrow" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 22.5 16.4">
                                                                <path class="forward-arrow" d="M14.3,0l-1.9,1.9,4.9,4.9H0v2.7h17.4l-4.9,4.9,1.9,1.9,8.2-8.2L14.3,0Z"/>
                                                            </svg>
                                                        </a>
                                                    </div>

                                                </ul>
                                            </div>
                                        </div>
                                    </li>

                                    <?php
                                } else {
                                    echo 'No products found';
                                }

                                wp_reset_postdata(); // Reset post data

                                ?>

                                <li class="menu-item parent-menu-item"><a href="#">Benefit</a>
                                    <div class="megamenu-submenu-container">
                                        <div class="megamenu-submenu-container-inner">
                                            <ul class="sub-menu">

                                                <li class="menu-item menu-item-type-post_type menu-item-object-page flex-menu-item">
                                                    <a href="<?php echo site_url(); ?>/benefit/relief-recovery/">
                                                        <img src="<?php echo site_url(); ?>/wp-content/uploads/2022/09/benefit-menu-relief-relaxation.png" alt="Relief & Recovery">
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-type-post_type menu-item-object-page flex-menu-item">
                                                    <a href="<?php echo site_url(); ?>/benefit/maximize-relaxation/">
                                                        <img src="<?php echo site_url(); ?>/wp-content/uploads/2022/09/benefit-menu-max-relaxation.png" alt="Maximize Relaxation">
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-type-post_type menu-item-object-page flex-menu-item">
                                                    <a href="<?php echo site_url(); ?>/benefit/improve-sleep/">
                                                        <img src="<?php echo site_url(); ?>/wp-content/uploads/2022/09/benefit-menu-improve-sleep.png" alt="Improve Sleep">
                                                    </a>
                                                </li>

                                                <li class="menu-item menu-item-type-post_type menu-item-object-page flex-menu-item">
                                                    <a href="<?php echo site_url(); ?>/benefit/ultimate-relaxation/">
                                                        <img src="<?php echo site_url(); ?>/wp-content/uploads/2022/09/benefit-menu-ultimate-relaxation.png" alt="Ultimate Relaxation">
                                                    </a>
                                                </li>

                                                <div class="sub-menu-view-all">
                                                    <a href="<?php echo $siteUrl ?>/products/">
                                                        <span>View all Products</span>
                                                        <svg data-name="forward-arrow" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 22.5 16.4">
                                                            <path class="forward-arrow" d="M14.3,0l-1.9,1.9,4.9,4.9H0v2.7h17.4l-4.9,4.9,1.9,1.9,8.2-8.2L14.3,0Z"/>
                                                        </svg>
                                                    </a>
                                                </div>

                                            </ul>
                                        </div>
                                    </div>
                                </li>
                                
                                <?php

                                // Get WooCommerce products with tag "D9"
                                $args_d9 = array(
                                    'post_type' => 'product',
                                    'posts_per_page' => -1, 
                                    'tax_query' => array(
                                        array(
                                            'taxonomy' => 'ingredient',
                                            'field'    => 'slug',
                                            'terms'    => 'D9',
                                        ),
                                    ),
                                    'meta_query' => array(
                                        array(
                                            'key' => 'product_menu',
                                            'value' => '1',
                                            'compare' => '='
                                        )
                                    )
                                );

                                $products_d9 = new WP_Query($args_d9);

                                // Output product menu for tag "D9"
                                if ($products_d9->have_posts()) {
                                    ?>

                                    <li class="menu-item parent-menu-item"><a href="#">After Dark D9</a>
                                        <div class="megamenu-submenu-container">
                                            <div class="megamenu-submenu-container-inner">
                                                <ul class="sub-menu">
    
                                                    <?php
                                                    while ($products_d9->have_posts()) {
                                                        $products_d9->the_post();

                                                            ?>
                                                            <li class="menu-item menu-item-type-post_type menu-item-object-page flex-menu-item menu-item-<?php echo get_the_ID(); ?>">
                                                                
                                                                <a href="<?php echo the_permalink(); ?>">
                                                                <?php if (has_post_thumbnail()) { ?>
                                                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium_large'); ?>" alt="<?php the_title(); ?>">
                                                                <?php } else { ?>
                                                                    <img src="<?php echo wc_placeholder_img_src(); ?>" alt="Placeholder" width="150" height="150">
                                                                <?php } ?>
                                                                </a>

                            
                                                            </li>
                                                            <?php

                                                        }
                                                    ?>

                                                    <div class="sub-menu-view-all">
                                                        <a href="<?php echo $siteUrl ?>/products/">
                                                            <span>View all Products</span>
                                                            <svg data-name="forward-arrow" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 22.5 16.4">
                                                                <path class="forward-arrow" d="M14.3,0l-1.9,1.9,4.9,4.9H0v2.7h17.4l-4.9,4.9,1.9,1.9,8.2-8.2L14.3,0Z"/>
                                                            </svg>
                                                        </a>
                                                    </div>

                                                </ul>
                                            </div>
                                        </div>
                                    </li>

                                    <?php
                                } else {
                                    echo 'No products found';
                                }

                                wp_reset_postdata(); // Reset post data

                            } else {
                                echo 'WooCommerce is not active';
                            }
                            ?>

                        </ul>
                    </div>              
            
                    <?php
                
                    wp_reset_postdata();

                    ?>

                </nav>
            </div>

            <div class="ha-menu-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Website logo">
                    <img class="ha-logo" src="<?php echo $logoImageUrl ?>">
                </a>
            </div>

            <div class="ha-menu-right">
                <nav>
                    <?php
                        wp_nav_menu( array(
                            'theme_location' => 'explore-menu',
                            'menu_class' => 'ha-menu explore-menu',
                            'walker' => new HA_Explore_Nav_Walker(),
                        ) );
                    ?>
                </nav>
            </div>

        </div>

        <div class="ha-mobile-menu">

            <div class="ha-menu-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Website logo">
                    <img class="ha-logo" src="<?php echo $logoImageUrl ?>">
                </a>
            </div>
         
            <div class="ha-menu-toggle">
                <input id="toggle-nav" type="checkbox">
                    <span></span>
                    <span></span>
                    <span></span>
            </div>

            <nav id="mobile-nav">
                <ul>
                    <li class="mobile-parent-menu">
                        <a href="#"><span class="shop-by">Shop By: </span>Product</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.583" height="22.01" viewBox="0 0 12.583 22.01">
                            <path d="M15.044,17.2l8.328-8.322a1.573,1.573,0,1,0-2.228-2.221l-9.435,9.429a1.57,1.57,0,0,0-.046,2.169l9.475,9.494a1.573,1.573,0,0,0,2.228-2.221Z" transform="translate(23.834 28.204) rotate(180)" fill="#575757"/>
                        </svg>

                        <div class="mobile-submenu-container">
                            <ul class="mobile-submenu">
                                <li class="submenu-close">
                                    <span class="menu-back-arrow">
                                        <svg  data-name="back arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11.63">
                                            <path id="Path_161" data-name="Path 161" class="cls-1" d="M5.82,11.63l1.33-1.33-3.52-3.51h12.36v-1.94H3.64l3.52-3.51-1.33-1.33L0,5.81l5.82,5.82Z"/>
                                        </svg>
                                        Back
                                    </span>
                                </li>
                                <?php if ($products->have_posts()) { ?>                    

                                    <?php
                                        while ($products->have_posts()) {
                                            $products->the_post();
                                            ?>
                                            <li>
                                                <a href="<?php the_permalink(); ?>">
                                                    <?php the_title(); ?>
                                                </a>
                                            </li>
                                            <?php
                                        }
                                    ?>

                                    <?php
                                    };

                                    wp_reset_postdata(); // Reset post data

                                    ?>
                            </ul>
                        </div>
                            
                    </li>

                    <li class="mobile-parent-menu">
                        <a href="#"><span class="shop-by">Shop By: </span>Benefit</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.583" height="22.01" viewBox="0 0 12.583 22.01">
                            <path d="M15.044,17.2l8.328-8.322a1.573,1.573,0,1,0-2.228-2.221l-9.435,9.429a1.57,1.57,0,0,0-.046,2.169l9.475,9.494a1.573,1.573,0,0,0,2.228-2.221Z" transform="translate(23.834 28.204) rotate(180)" fill="#575757"/>
                        </svg>

                        <div class="mobile-submenu-container">
                            <ul class="mobile-submenu">

                                <li class="submenu-close">
                                    <span class="menu-back-arrow">
                                        <svg  data-name="back arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11.63">
                                            <path id="Path_161" data-name="Path 161" class="cls-1" d="M5.82,11.63l1.33-1.33-3.52-3.51h12.36v-1.94H3.64l3.52-3.51-1.33-1.33L0,5.81l5.82,5.82Z"/>
                                        </svg>
                                        Back
                                    </span>
                                </li>

                                <li>
                                    <a href="<?php echo site_url(); ?>/benefit/relief-recovery/">
                                        Relief & Recovery
                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo site_url(); ?>/benefit/maximize-relaxation/">
                                        Maximize Relaxation
                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo site_url(); ?>/benefit/improve-sleep/">
                                        Improve Sleep
                                    </a>
                                </li>

                                <li>
                                    <a href="<?php echo site_url(); ?>/benefit/ultimate-relaxation/">
                                        Ultimate Relaxation
                                    </a>
                                </li>

                            </ul>
                        </div>

                    </li>

                    <li class="mobile-parent-menu">

                        <a href="#"><span class="shop-by">Shop By: </span>After Dark D9</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.583" height="22.01" viewBox="0 0 12.583 22.01">
                            <path d="M15.044,17.2l8.328-8.322a1.573,1.573,0,1,0-2.228-2.221l-9.435,9.429a1.57,1.57,0,0,0-.046,2.169l9.475,9.494a1.573,1.573,0,0,0,2.228-2.221Z" transform="translate(23.834 28.204) rotate(180)" fill="#575757"/>
                        </svg>

                        <div class="mobile-submenu-container">
                            <ul class="mobile-submenu">

                                <li class="submenu-close">
                                    <span class="menu-back-arrow">
                                        <svg  data-name="back arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11.63">
                                            <path id="Path_161" data-name="Path 161" class="cls-1" d="M5.82,11.63l1.33-1.33-3.52-3.51h12.36v-1.94H3.64l3.52-3.51-1.33-1.33L0,5.81l5.82,5.82Z"/>
                                        </svg>
                                        Back
                                    </span>
                                </li>

                                <?php if ($products_d9->have_posts()) { 
                                    while ($products_d9->have_posts()) {
                                        $products_d9->the_post();

                                        ?>
                                        <li>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_title(); ?>
                                            </a>
                                        </li>
                                        <?php
                                    } 
                                } 

                                wp_reset_postdata();
                                ?>

                            </ul>
                        </div>

                    </li>

                    <li class="mobile-parent-menu">
                        <a href="#">Explore</a>
                        <svg xmlns="http://www.w3.org/2000/svg" width="12.583" height="22.01" viewBox="0 0 12.583 22.01">
                            <path d="M15.044,17.2l8.328-8.322a1.573,1.573,0,1,0-2.228-2.221l-9.435,9.429a1.57,1.57,0,0,0-.046,2.169l9.475,9.494a1.573,1.573,0,0,0,2.228-2.221Z" transform="translate(23.834 28.204) rotate(180)" fill="#575757"/>
                        </svg>

                        <div class="mobile-submenu-container">
                            <ul class="mobile-submenu">

                                <li class="submenu-close">
                                    <span class="menu-back-arrow">
                                        <svg  data-name="back arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11.63">
                                            <path id="Path_161" data-name="Path 161" class="cls-1" d="M5.82,11.63l1.33-1.33-3.52-3.51h12.36v-1.94H3.64l3.52-3.51-1.33-1.33L0,5.81l5.82,5.82Z"/>
                                        </svg>
                                        Back
                                    </span>
                                </li>

                                <li>
                                    <a href="<?php echo site_url(); ?>/our-story/">Our Story</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/become-a-retailer/">Become A Retailer</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/affiliates/">Affiliates Program</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/frequently-asked-questions-faq/">FAQ</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/contact-us/">Contact Us</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/learn-about-our-beneficial-ingredients/">Ingredients</a>
                                </li>
                                <li>
                                    <a href="<?php echo site_url(); ?>/certificates-of-analysis/">Certificates of Analysis</a>
                                </li>

                            </ul>
                        </div>
                      
                    </li>
                </ul>

                <ul>

                    <?php 
                    if (is_user_logged_in()) { 
                        echo "<li><a href='" . get_site_url() . "/my-account/'>My Account</a></li>";
                        echo "<li><a href=" . esc_url(wp_logout_url()) . ">Logout</a></li>";
                    } else {
                        echo "<li><a href='" . get_site_url() . "/my-account/'>Login</a></li>";
                    };

                    ?>
                
                   
                    <li>
                        
                        <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">

                            <label class="wp-block-search__label screen-reader-text" for="wp-block-search__input-1">
                                <?php _e( 'Search for:', 'healagain' ); ?>
                            </label>
                        
                                <input type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search', 'healagain' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
                                <button type="submit" aria-label="submit search" class="search-submit">
                                    <svg id="search-icon" viewBox="0 0 24 24" width="24" height="24">
                                        <path d="M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z"></path>
                                    </svg>
                                </button>
                            
                        </form>

                    </li>
                    
                </ul>
   

            </nav>



        </div>

    </div>
    <?php

  $output = ob_get_contents(); // collect output
  ob_end_clean(); // Turn off ouput buffer

  return $output; // Print output
}