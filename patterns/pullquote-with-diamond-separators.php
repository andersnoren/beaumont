<?php
/**
 * Title: Pull quote with diamond separators
 * Slug: beaumont/pullquote-with-diamond-separators
 * Description: A wide pull quote between two diamond separators.
 * Categories: beaumont
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"64px","margin":{"top":"64px","bottom":"64px"}}}} -->
<div class="wp-block-group alignwide" style="margin-top:64px;margin-bottom:64px">
	<!-- wp:separator {"className":"is-style-beaumont-diamond"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-beaumont-diamond" />
	<!-- /wp:separator -->

	<!-- wp:group -->
	<div class="wp-block-group">
		<!-- wp:pullquote {"style":{"typography":{"letterSpacing":"-0.01em"}}} -->
		<figure class="wp-block-pullquote" style="letter-spacing:-0.01em">
			<blockquote>
				<p><em><?php echo esc_html_x( '“Nothing in the house had moved. That was what frightened her.”', 'Pull quote pattern', 'beaumont' ); ?></em></p>
			</blockquote>
		</figure>
		<!-- /wp:pullquote -->
	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"className":"is-style-beaumont-diamond"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-beaumont-diamond" />
	<!-- /wp:separator -->
</div>
<!-- /wp:group -->