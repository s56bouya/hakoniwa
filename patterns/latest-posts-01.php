<?php
/**
 * Title: Latest Posts 01
 * Slug: hakoniwa/latest-posts-01
 * Categories: query, posts, Hakoniwa
 *
 * @package Hakoniwa
 * @since 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"right":"2rem","left":"2rem","top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--80);padding-right:2rem;padding-bottom:var(--wp--preset--spacing--80);padding-left:2rem"><!-- wp:heading {"textAlign":"center","className":"is-style-default","fontSize":"2xl"} -->
	<h2 class="wp-block-heading has-text-align-center is-style-default has-2-xl-font-size">News</h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":0,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false},"tagName":"section","align":"wide","layout":{"type":"constrained"}} -->
	<section class="wp-block-query alignwide"><!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)"><!-- wp:post-template {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|80"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"280px","autoFit":false}} -->
	<!-- wp:group {"className":"content-start h-full","style":{"spacing":{"blockGap":"0.5em"}},"fontSize":"card","layout":{"type":"grid","autoFit":true,"columnCount":1,"minimumColumnWidth":"280px"}} -->
	<div class="wp-block-group content-start h-full has-card-font-size"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"overflow-hidden is-style-hakoniwa-featured-image-effect-zoom","style":{"border":{"radius":{"topLeft":"6px","topRight":"6px","bottomLeft":"6px","bottomRight":"6px"}}}} /-->

	<!-- wp:group {"className":"detail","style":{"spacing":{"blockGap":"0.25em"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group detail"><!-- wp:post-title {"isLink":true,"fontSize":"card-title"} /-->

	<!-- wp:post-excerpt {"style":{"typography":{"fontSize":"0.8em"}}} /-->

	<!-- wp:post-date {"isLink":true,"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"typography":{"fontSize":"0.8em"}}} /--></div>
	<!-- /wp:group --></div>
	<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill"} -->
	<div class="wp-block-button is-style-fill"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Read more', 'Pattern:Latest Posts 01', 'hakoniwa' ); ?></a></div>
	<!-- /wp:button --></div>
	<!-- /wp:buttons --></div>
	<!-- /wp:group --></section>
	<!-- /wp:query --></div>
	<!-- /wp:group -->
