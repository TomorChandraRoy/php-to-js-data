<?php
$id = wp_unique_id( 'unique-id-ripon-' );

// <!-- /**
//  *! render.php file thake  Frontend JS  Data view.js  sent kora
//  */ -->

// PHP data
$name = 'Ripon';
$age = 25;
$colors = ['red', 'green', 'blue'];
?>




  <div
    <?php echo get_block_wrapper_attributes(); ?>
    id='<?php echo esc_attr( $id ); ?>'
    data-attributes='<?php echo esc_attr( wp_json_encode( $attributes ) ); ?>'

    data-name="<?php echo esc_attr($name); ?>"
    data-age="<?php echo esc_attr($age); ?>"
    data-colors="<?php echo esc_attr(json_encode($colors)); ?>"
   >
</div>
