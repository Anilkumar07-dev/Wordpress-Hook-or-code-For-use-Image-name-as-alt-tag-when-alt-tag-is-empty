<?php
/**
 * Add image filename as alt text if the alt attribute is missing.
 *
 * @param array        $attr       Attributes for the image markup.
 * @param WP_Post|null $attachment Image attachment post.
 * @return array Modified image attributes.
 */
function my_theme_add_alt_if_missing( $attr, $attachment = null ) {
    // Check if the alt attribute is empty.
    if ( empty( $attr['alt'] ) && $attachment ) {
        // Get the filename without the extension.
        $filename = pathinfo( get_attached_file( $attachment->ID ), PATHINFO_FILENAME );

        // Replace hyphens with spaces for a more readable alt text.
        $alt_text = str_replace( '-', ' ', $filename );
        
        // Sanitize and set the new alt attribute.
        $attr['alt'] = esc_attr( $alt_text );
    }

    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'my_theme_add_alt_if_missing', 10, 2 );
