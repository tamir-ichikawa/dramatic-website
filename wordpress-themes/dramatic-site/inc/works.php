<?php
/**
 * Editable work records and listing shortcode.
 *
 * @package DramaticSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dramatic_site_register_works() {
	register_post_type(
		'dramatic_work',
		array(
			'labels' => array(
				'name'          => '制作実績',
				'singular_name' => '制作実績',
				'add_new_item'  => '制作実績を追加',
				'edit_item'     => '制作実績を編集',
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-format-video',
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'case-study' ),
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}
add_action( 'init', 'dramatic_site_register_works' );

function dramatic_site_works_shortcode() {
	$query = new WP_Query(
		array(
			'post_type'      => 'dramatic_work',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
		)
	);

	ob_start();
	echo '<div class="dramatic-works-shortcode dramatic-reveal">';
	if ( $query->have_posts() ) {
		echo '<div class="dramatic-work-grid">';
		while ( $query->have_posts() ) {
			$query->the_post();
			$image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
			if ( ! $image ) {
				$image = get_stylesheet_directory_uri() . '/assets/images/works-set.jpg';
			}
			?>
			<a class="dramatic-work-card" href="<?php the_permalink(); ?>">
				<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
				<div class="dramatic-work-card-content">
					<span class="dramatic-eyebrow">CASE STUDY</span>
					<h2><?php the_title(); ?></h2>
					<?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
				</div>
			</a>
			<?php
		}
		echo '</div>';
	} else {
		$image = get_stylesheet_directory_uri() . '/assets/images/works-set.jpg';
		?>
		<div class="dramatic-coming-soon">
			<img src="<?php echo esc_url( $image ); ?>" alt="公開準備中の撮影スタジオ">
			<div><span class="dramatic-eyebrow">CASE STUDIES</span><h2>COMING SOON</h2><p>現在、公開準備を進めています。</p></div>
		</div>
		<?php
	}
	echo '</div>';
	wp_reset_postdata();

	return ob_get_clean();
}
add_shortcode( 'dramatic_works', 'dramatic_site_works_shortcode' );

