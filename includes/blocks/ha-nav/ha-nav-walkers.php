<?php

class HA_Explore_Nav_Walker extends Walker_Nav_Menu {
 
    function start_lvl( &$output, $depth = 0, $args = array() ) {

        $indent = str_repeat("\t", $depth);
        $output .= "\n<div class=\"megamenu-submenu-container\">\n";
        $output .= "\n<div class=\"megamenu-submenu-container-inner\">\n";
        $output .= "\n<div class=\"submenu-container-inner\">\n";
        $output .= "\n<div class=\"submenu-col-1-3\">\n";
        $output .= "$indent<img src=\"https://healagain.com/wp-content/uploads/2022/09/explore-menu-man-in-nature.png\" alt=\"\" class=\"explore-menu-image\" style=\"border-radius:200px\">\n";
        $output .= "$indent</div>\n";
        $output .= "\n<div class=\"submenu-col-2-3\">\n";
        $output .= "\n$indent<ul class=\"explore-submenu\">\n";
    }

    function end_lvl( &$output, $depth = 0, $args = array() ) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</div>\n";
        $output .= "$indent</div>\n";
        $output .= "$indent</div>\n";
        $output .= "$indent</div>\n".($depth ? "$indent</ul>\n" : "");
    }

    function end_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        if ($depth === 0) { // Check if it's a top-level menu item
 
            if (is_user_logged_in()) {
                $output .= "<li class='menu-item menu-item-level-one'>";
                $output .= "<a href='" . esc_url( home_url( '/my-account/' ) ) . "'>My Account";
                $output .= "</a></li>\n";
                $output .= "<li class='menu-item menu-item-level-one'><a href=\"" . esc_url(wp_logout_url()) . "\">";
                $output .= "Logout";
                $output .= "</a></li>";
            } else {
                $output .= "<li class='menu-item menu-item-level-one'>";
                $output .= "<a href='" . esc_url( home_url( '/my-account/' ) ) . "'>Login";
                $output .= "</a></li>\n";
            }
            
            $output .= "<li class='menu-item search-toggle'>";
            $output .= "<a href='" . esc_url( home_url( '/search/' ) ) . "'>";
            $output .= "<svg id=\"search-toggle\" viewBox=\"0 0 24 24\" width=\"24\" height=\"24\">\n";
            $output .= "<path d=\"M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z\"></path>\n";
            $output .= "</svg>\n";
            $output .= "</a>";

            $output .= "<div id=\"menu-search\">";
            $output .= "<form role=\"search\" method=\"get\" class=\"search-form\" action=\"" . esc_url( home_url( '/' ) ) . "\">\n";
            $output .= "\t<label class=\"wp-block-search__label screen-reader-text\" for=\"wp-block-search__input-1\">\n";
            $output .= "\t\t" . __( 'Search for:', 'healagain' ) . "\n";
            $output .= "\t</label>\n";
            $output .= "\t<input type=\"search\" class=\"search-field\" placeholder=\"" . esc_attr_x( 'Search', 'healagain' ) . "\" value=\"" . get_search_query() . "\" name=\"s\">\n";
            $output .= "\t<button type=\"submit\" aria-label=\"submit search\" class=\"search-submit\">\n";
            $output .= "\t\t<svg id=\"search-icon\" viewBox=\"0 0 24 24\" width=\"24\" height=\"24\">\n";
            $output .= "\t\t\t<path d=\"M13 5c-3.3 0-6 2.7-6 6 0 1.4.5 2.7 1.3 3.7l-3.8 3.8 1.1 1.1 3.8-3.8c1 .8 2.3 1.3 3.7 1.3 3.3 0 6-2.7 6-6S16.3 5 13 5zm0 10.5c-2.5 0-4.5-2-4.5-4.5s2-4.5 4.5-4.5 4.5 2 4.5 4.5-2 4.5-4.5 4.5z\"></path>\n";
            $output .= "\t\t</svg>\n";
            $output .= "\t</button>\n";
            $output .= "</form>\n";
            $output .= "</div>\n";

            $output .= "</li>\n";

        }

        parent::end_el($output, $item, $depth, $args, $id);
    }
}
