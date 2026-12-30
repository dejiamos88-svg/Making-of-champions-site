<?php
/**
 * Editorial categories and Latest News carousel Query Loop integration.
 *
 * @package MakingOfChampions
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ensure Making of Champions editorial categories exist in WordPress.
 */
function moc_register_editorial_categories(): void {
	$categories = array(
		'news-media'          => array(
			'name'        => __( 'News & Media', 'making-of-champions' ),
			'description' => __( 'Official Making of Champions press releases, media coverage and news updates.', 'making-of-champions' ),
		),
		'athletics-news'      => array(
			'name'        => __( 'Athletics News', 'making-of-champions' ),
			'description' => __( 'International athletics developments, championship coverage, records and major sporting updates.', 'making-of-champions' ),
		),
		'moc-stories'         => array(
			'name'        => __( 'MoC Stories', 'making-of-champions' ),
			'description' => __( 'Organisational updates, behind-the-scenes stories, milestones and programme developments.', 'making-of-champions' ),
		),
		'athlete-spotlights'  => array(
			'name'        => __( 'Athlete Spotlights', 'making-of-champions' ),
			'description' => __( 'Athlete interviews, profiles, achievements and personal journeys.', 'making-of-champions' ),
		),
		'competitions-events' => array(
			'name'        => __( 'Competitions & Events', 'making-of-champions' ),
			'description' => __( 'Competition announcements, previews, race reports and results.', 'making-of-champions' ),
		),
	);

	foreach ( $categories as $slug => $data ) {
		if ( ! term_exists( $slug, 'category' ) ) {
			wp_insert_term(
				$data['name'],
				'category',
				array(
					'slug'        => $slug,
					'description' => $data['description'],
				)
			);
		}
	}
}
add_action( 'init', 'moc_register_editorial_categories' );

/**
 * Return IDs of default WordPress sample posts (such as "Hello world!") to exclude.
 *
 * @return int[]
 */
function moc_get_excluded_sample_post_ids(): array {
	$excluded = array();
	$sample   = get_page_by_path( 'hello-world', OBJECT, 'post' );

	if ( $sample instanceof WP_Post ) {
		$excluded[] = (int) $sample->ID;
	}

	return $excluded;
}

/**
 * Build an ordered list of up to 8 published post IDs for the Latest News carousel:
 * - Excludes default WordPress sample posts ("Hello world!").
 * - Prioritises posts in News & Media and Athletics categories first.
 * - Fills remaining slots with other recent published posts automatically.
 *
 * @param int $limit Maximum number of posts to return.
 * @return int[]
 */
function moc_get_latest_news_post_ids( int $limit = 8 ): array {
	$excluded        = moc_get_excluded_sample_post_ids();
	$priority_slugs  = array( 'news-media', 'athletics-news', 'moc-stories', 'athlete-spotlights', 'competitions-events' );
	$priority_cat_ids = array();

	foreach ( $priority_slugs as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( $term && ! is_wp_error( $term ) ) {
			$priority_cat_ids[] = (int) $term->term_id;
		}
	}

	$ordered_ids = array();

	if ( ! empty( $priority_cat_ids ) ) {
		$priority_posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $limit,
				'category__in'        => $priority_cat_ids,
				'post__not_in'        => $excluded,
				'ignore_sticky_posts' => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'fields'              => 'ids',
			)
		);

		$ordered_ids = array_map( 'intval', $priority_posts );
	}

	$remaining = $limit - count( $ordered_ids );

	if ( $remaining > 0 ) {
		$fallback_posts = get_posts(
			array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $remaining,
				'post__not_in'        => array_values( array_unique( array_merge( $excluded, $ordered_ids ) ) ),
				'ignore_sticky_posts' => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'fields'              => 'ids',
			)
		);

		$ordered_ids = array_merge( $ordered_ids, array_map( 'intval', $fallback_posts ) );
	}

	return $ordered_ids;
}

/**
 * Filter the Latest News carousel and Related Stories Query Loops so they exclude
 * "Hello world!" (and the current article on single posts) and prioritise relevant categories.
 *
 * @param array    $query Query arguments for WP_Query.
 * @param WP_Block $block Parsed Query Loop inner block.
 * @return array
 */
function moc_filter_latest_news_query_vars( array $query, WP_Block $block ): array {
	$class_name = isset( $block->attributes['className'] ) ? (string) $block->attributes['className'] : '';

	if ( str_contains( $class_name, 'moc-news-carousel__track' ) ) {
		$limit    = isset( $query['posts_per_page'] ) && (int) $query['posts_per_page'] > 0 ? (int) $query['posts_per_page'] : 8;
		$post_ids = moc_get_latest_news_post_ids( $limit );

		if ( empty( $post_ids ) ) {
			$query['post__in'] = array( 0 );
			return $query;
		}

		$query['post__in']            = $post_ids;
		$query['orderby']             = 'post__in';
		$query['posts_per_page']      = count( $post_ids );
		$query['ignore_sticky_posts'] = true;

		return $query;
	}

	if ( str_contains( $class_name, 'moc-related-stories-template' ) ) {
		$current_id = get_queried_object_id();
		$excluded   = moc_get_excluded_sample_post_ids();
		if ( $current_id > 0 ) {
			$excluded[] = $current_id;
		}

		$limit       = 3;
		$related_ids = array();

		if ( $current_id > 0 ) {
			$cat_ids = wp_get_post_categories( $current_id );
			if ( ! empty( $cat_ids ) && ! is_wp_error( $cat_ids ) ) {
				$same_cat = get_posts(
					array(
						'post_type'           => 'post',
						'post_status'         => 'publish',
						'posts_per_page'      => $limit,
						'category__in'        => $cat_ids,
						'post__not_in'        => $excluded,
						'ignore_sticky_posts' => true,
						'fields'              => 'ids',
					)
				);
				$related_ids = array_map( 'intval', $same_cat );
			}
		}

		$remaining = $limit - count( $related_ids );
		if ( $remaining > 0 ) {
			$more = get_posts(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $remaining,
					'post__not_in'        => array_values( array_unique( array_merge( $excluded, $related_ids ) ) ),
					'ignore_sticky_posts' => true,
					'fields'              => 'ids',
				)
			);
			$related_ids = array_merge( $related_ids, array_map( 'intval', $more ) );
		}

		if ( empty( $related_ids ) ) {
			$query['post__in'] = array( 0 );
			return $query;
		}

		$query['post__in']            = $related_ids;
		$query['orderby']             = 'post__in';
		$query['posts_per_page']      = count( $related_ids );
		$query['ignore_sticky_posts'] = true;
	}

	return $query;
}
add_filter( 'query_loop_block_query_vars', 'moc_filter_latest_news_query_vars', 10, 2 );
