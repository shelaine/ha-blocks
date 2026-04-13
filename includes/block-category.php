<?php


add_filter( 'block_categories_all', 'example_block_category', 10, 2);

function example_block_category( $categories, $post ) {
	
	array_unshift( $categories, array(
				'slug'  => 'ha-blocks',
				'title' => 'Heal Again Blocks',
				'icon'  => '',
	) );

	return $categories;
};