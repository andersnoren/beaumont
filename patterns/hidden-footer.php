<?php
/**
 * Title: Footer
 * Slug: beaumont/hidden-footer
 * Description: The footer, with the copyright year and the theme credit.
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80"},"margin":{"top":"0px"}}},"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0px;padding-top:var(--wp--preset--spacing--80)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"1em","margin":{"top":"0px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide" style="margin-top:0px"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"beaumont/copyright-year"}}}} -->
<p>© 2026</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"primary","className":"theme-credit"} -->
<p class="theme-credit has-primary-color has-text-color"><?php printf( esc_html_x( 'Theme by %s', 'Footer credit. %s: the theme author’s name, linked to their website.', 'beaumont' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
