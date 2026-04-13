<?php

function remove_product_tags() {
    unregister_taxonomy_for_object_type('product_tag', 'product');
}

add_action('init', 'remove_product_tags');
