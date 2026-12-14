<?php
/**
 * Title: 404 content
 * Slug: beaumont/hidden-404
 * Description: The heading, text and search form on the 404 page.
 * Inserter: no
 */
?>
<!-- wp:heading {"textAlign":"center","level":1,"style":{"spacing":{"margin":{"top":"0px","right":"0px","bottom":"0px","left":"0px"}}}} -->
<h1 class="has-text-align-center" style="margin-top:0px;margin-right:0px;margin-bottom:0px;margin-left:0px"><?php echo esc_html_x( 'Error 404', '404 page heading', 'beaumont' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo esc_html_x( 'The page you were looking for is nowhere to be found. Maybe give the search form below a try?', '404 page text', 'beaumont' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'beaumont' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search for...', 'Search form placeholder', 'beaumont' ); ?>","width":272,"widthUnit":"px","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'beaumont' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true,"align":"center","style":{"border":{"radius":"999px"}}} /--></div>
<!-- /wp:group -->
