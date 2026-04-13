<?php

function ha_core_block_mods() {

        wp_enqueue_script(
          'block-mods',
          plugin_dir_url( __FILE__ ) . 'assets/core-columns-filter.js',
          [ 'wp-blocks', 'wp-element', 'wp-i18n' ]
        );
      
}

add_action( 'enqueue_block_editor_assets', 'ha_core_block_mods' );

function ha_additional_css() {
        wp_enqueue_style( 
          'style-name', 
          plugin_dir_url( __FILE__ ) . 'assets/mods.css' );
    }
    
add_action( 'wp_enqueue_scripts', 'ha_additional_css' );


