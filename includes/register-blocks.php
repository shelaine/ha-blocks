<?php

function db_register_blocks() {
    $blocks = [
        [ 'name' => 'ha-nav', 'options' => [ 'render_callback' => 'ha_nav_render_cb' ]],
        [ 'name' => 'ha-search', 'options' => [ 'render_callback' => 'ha_search_render_cb' ]],
        [ 'name' => 'ha-products', 'options' => [ 'render_callback' => 'ha_products_render_cb' ]],
        [ 'name' => 'hero-section' ],
    ];

    foreach($blocks as $block) {
        register_block_type(
            DB_PLUGIN_DIR . 'build/blocks/' . $block['name'],
            isset($block['options']) ? $block['options'] : []
        );
    }


}