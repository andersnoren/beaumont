<?php
/**
 * Title: Full posts
 * Slug: beaumont/query-full-posts
 * Description: Each post in full, with the title, date, featured image, content, categories and tags.
 * Categories: beaumont, posts
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":1,"query":{"perPage":"10","pages":"100","offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","sticky":"","inherit":true}} -->
<div class="wp-block-query"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:post-template -->
<!-- wp:group {"style":{"spacing":{"padding":{"bottom":"14vh"},"margin":{"top":"0px","bottom":"0px"}}},"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-bottom:14vh"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":".1em"}}} -->
<div class="wp-block-group alignwide"><!-- wp:post-title {"textAlign":"center","level":2,"isLink":true,"fontSize":"heading-1"} /-->

<!-- wp:post-date {"textAlign":"center","isLink":true,"style":{"typography":{"fontStyle":"normal","fontWeight":"700"}},"textColor":"primary","fontSize":"heading-1"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"isLink":true,"align":"wide","style":{"spacing":{"margin":{"top":"14vh","bottom":"0"}}}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"blockGap":"0px"}}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px"><!-- wp:post-content {"layout":{"inherit":true}} /--></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"blockGap":"32px","margin":{"bottom":"0px"}}}} -->
<div class="wp-block-group" style="margin-bottom:0px"><!-- wp:group {"layout":{"inherit":true,"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:pattern {"slug":"beaumont/hidden-post-terms"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"},"padding":{"top":"14vh","bottom":"14vh"}}}} -->
<div class="wp-block-group" style="margin-top:0px;margin-bottom:0px;padding-top:14vh;padding-bottom:14vh"><!-- wp:separator {"backgroundColor":"secondary","className":"is-style-beaumont-diamond"} -->
<hr class="wp-block-separator has-text-color has-secondary-color has-alpha-channel-opacity has-secondary-background-color has-background is-style-beaumont-diamond"/>
<!-- /wp:separator --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:group {"style":{"spacing":{"margin":{"top":"0px","bottom":"0px"}}},"className":"hide-when-empty","layout":{"type":"constrained"}} -->
<div class="wp-block-group hide-when-empty" style="margin-top:0px;margin-bottom:0px"><!-- wp:query-pagination {"paginationArrow":"arrow","className":"is-style-default","layout":{"type":"flex","justifyContent":"space-between","orientation":"horizontal"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:query -->
