<?php

function db_navigation_render_cb($atts, $content, $blocks) {
    $bgColor = esc_attr($atts['bgColor']);
    $textColor = esc_attr($atts['textColor']);
    $styleAttr = "background:{$bgColor};color:{$textColor};";
    $blockProps = get_block_wrapper_attributes( array( 'class' => $class ) );

    ob_start(); // Turn on output buffering

    ?>
            <div id="nav-block" <?php echo $blockProps; ?>>
                <div id="hamburger"></div>
                <ul class="nav-menu" id="nav-menu" aria-expanded="false" style="<?php echo $styleAttr; ?>">
                    <?php echo do_blocks($content) ?>
                </ul>
            </div>
    <?php

  $output = ob_get_contents(); // collect output
  ob_end_clean(); // Turn off ouput buffer

  return $output; // Print output
}