<?php
/**
 * Title: Short author bio
 * Slug: beaumont/author-bio-short
 * Description: An author portrait next to a short bio and a button, framed by a thin border.
 * Categories: beaumont
 */
?>
<!-- wp:media-text {"mediaType":"image","borderColor":"secondary","style":{"border":{"width":"1px"}}} -->
<div class="wp-block-media-text alignwide is-stacked-on-mobile has-border-color has-secondary-border-color" style="border-width:1px">
	<figure class="wp-block-media-text__media"><img
			src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/illustrations/author.png"
			alt="" /></figure>
	<div class="wp-block-media-text__content">
		<!-- wp:heading {"textAlign":"center","fontSize":"heading-5"} -->
		<h2 class="has-text-align-center has-heading-5-font-size"><?php echo esc_html_x( 'About the Author', 'Author bio heading', 'beaumont' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center"} -->
		<p class="has-text-align-center"><?php echo esc_html_x( 'Shirley Beaumont is an American author of horror, thriller and crime novels from the coast of Maine.', 'Short author bio pattern', 'beaumont' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"is-style-fill"} -->
			<div class="wp-block-button is-style-fill"><a class="wp-block-button__link" href="#"><?php echo esc_html_x( 'Read more', 'Short author bio button', 'beaumont' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
		<!-- wp:spacer {"height":"32px"} -->
		<div style="height:32px" aria-hidden="true" class="wp-block-spacer"></div>
		<!-- /wp:spacer -->
	</div>
</div>
<!-- /wp:media-text -->