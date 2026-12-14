<?php
/**
 * Title: Preamble with separator
 * Slug: beaumont/preamble
 * Description: A large, centered introduction followed by a diamond separator.
 * Categories: beaumont
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"default","contentSize":"746px"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:paragraph {"align":"center","fontSize":"extra-large"} -->
	<p class="has-text-align-center has-extra-large-font-size"><?php echo esc_html_x( 'Some stories are told to keep the dark away. The best ones invite it in, pull up a chair, and ask it to stay a while.', 'Preamble pattern', 'beaumont' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
	<!-- wp:separator {"backgroundColor":"foreground","className":"is-style-beaumont-diamond"} -->
	<hr class="wp-block-separator has-text-color has-foreground-color has-alpha-channel-opacity has-foreground-background-color has-background is-style-beaumont-diamond" />
	<!-- /wp:separator -->
</div>
<!-- /wp:group -->