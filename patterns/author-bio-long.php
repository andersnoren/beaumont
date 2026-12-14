<?php
/**
 * Title: Long author bio
 * Slug: beaumont/author-bio-long
 * Description: An author portrait next to a heading and two paragraphs about the author.
 * Categories: beaumont
 */
?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"width":"33.33%"} -->
	<div class="wp-block-column" style="flex-basis:33.33%">
		<!-- wp:image {"linkDestination":"none"} -->
		<figure class="wp-block-image"><img
				src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/illustrations/author.png"
				alt="" /></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"66.66%"} -->
	<div class="wp-block-column" style="flex-basis:66.66%">
		<!-- wp:heading {"fontSize":"heading-5"} -->
		<h2 class="has-heading-5-font-size"><?php echo esc_html_x( 'About the Author', 'Author bio heading', 'beaumont' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'Shirley Beaumont writes horror and crime fiction from an old farmhouse on the coast of Maine, where the nearest neighbor is a mile down the road and the woods start right behind the woodpile. Her first novel began as a story she told her younger brother on long drives, to keep him awake.', 'Long author bio pattern', 'beaumont' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'She has published six novels and two collections of short stories since then. When she isn’t writing, she restores old typewriters, walks the shoreline in all weathers, and answers every letter a reader sends her, eventually.', 'Long author bio pattern', 'beaumont' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->