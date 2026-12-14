<?php
/**
 * Title: Large pull quote
 * Slug: beaumont/pullquote-large
 * Description: A large pull quote on a full-width background in the foreground color.
 * Categories: beaumont
 */
?>
<!-- wp:cover {"overlayColor":"foreground","minHeight":50,"minHeightUnit":"vh","align":"full"} -->
<div class="wp-block-cover alignfull" style="min-height:50vh"><span aria-hidden="true"
		class="wp-block-cover__background has-foreground-background-color has-background-dim-100 has-background-dim"></span>
	<div class="wp-block-cover__inner-container">
		<!-- wp:group {"style":{"spacing":{"blockGap":"0px","margin":{"top":"0px","bottom":"0px"}}}} -->
		<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px">
			<!-- wp:pullquote {"style":{"typography":{"letterSpacing":"-0.01em","fontStyle":"normal","fontWeight":"400"}},"fontSize":"huge"} -->
			<figure class="wp-block-pullquote has-huge-font-size"
				style="font-style:normal;font-weight:400;letter-spacing:-0.01em">
				<blockquote>
					<p><em><?php echo esc_html_x( '“I read it in one sitting, with every light in the house turned on.”', 'Large pull quote pattern', 'beaumont' ); ?></em></p>
				</blockquote>
			</figure>
			<!-- /wp:pullquote -->
		</div>
		<!-- /wp:group -->
	</div>
</div>
<!-- /wp:cover -->