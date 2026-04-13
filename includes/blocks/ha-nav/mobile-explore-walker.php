<?php

class HA_Explore_Mobile_Nav extends Walker_Nav_Menu {
 
    function start_lvl( &$output, $depth = 0, $args = array() ) {
        // Only proceed if depth is 0 (top-level) or 1 (first child)
        if ($depth <= 1) {
            if ($depth > 0) {
                // Add an additional closing </li> before the submenu starts
                $output .= '</li><li class="submenu-close">';
                $output .= '<span class="menu-back-arrow">';
                $output .= '<svg data-name="back arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 11.63">';
                $output .= '<path id="Path_161" data-name="Path 161" class="cls-1" d="M5.82,11.63l1.33-1.33-3.52-3.51h12.36v-1.94H3.64l3.52-3.51-1.33-1.33L0,5.81l5.82,5.82Z"/>';
                $output .= '</svg>';
                $output .= 'Back';
                $output .= '</span>';
                $output .= '</li>';
            }
        }
    }

    function end_lvl( &$output, $depth = 0, $args = array() ) {
        // Only close the submenu container if depth is 0 (top-level) or 1 (first child)
        if ($depth <= 1) {
            if ($depth > 0) {
                $output .= "</ul>\n";
            }
        }
    }

    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        // Only proceed if depth is 0 (top-level) or 1 (first child)
        if ($depth <= 1) {
            // Output the menu item with its attributes
            $output .= '<li class="' . esc_attr( implode( ' ', $item->classes ) ) . '">';
            $output .= '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
        }
    }

    function end_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        // Only proceed if depth is 0 (top-level) or 1 (first child)
        if ($depth <= 1) {
            // Close the menu item
            $output .= "</li>\n";
        }
    }
}




