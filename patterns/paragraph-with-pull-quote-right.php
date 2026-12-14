<?php
/**
 * Title: Paragraph with pull quote on the right
 * Slug: beaumont/paragraph-with-pull-quote-right
 * Description: A paragraph with a pull quote floated to the right of it.
 * Categories: beaumont
 */
?>
<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
	<!-- wp:pullquote {"textAlign":"left","align":"right","style":{"typography":{"letterSpacing":"-0.01em"}},"fontSize":"extra-large"} -->
	<figure class="wp-block-pullquote alignright has-text-align-left has-extra-large-font-size"
		style="letter-spacing:-0.01em">
		<blockquote>
			<p><em><?php echo esc_html_x( '“Every house has a story it would rather not tell.”', 'Pull quote pattern', 'beaumont' ); ?></em></p>
		</blockquote>
	</figure>
	<!-- /wp:pullquote -->

	<!-- wp:group {"layout":{"inherit":true}} -->
	<div class="wp-block-group">
		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'Margaret had answered the advertisement on a whim, the way she did most things that autumn: a month in an old house by the sea, room and board included, in exchange for help cataloging a library no one had opened in decades. Only when she arrived, with the fog already settling over the drive, did she wonder why the owner had needed to place the advertisement three times.', 'Paragraph with pull quote pattern', 'beaumont' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->