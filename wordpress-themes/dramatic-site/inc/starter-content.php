<?php
/**
 * Editable starter pages for the child theme.
 *
 * @package DramaticSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dramatic_site_content_tokens( $content ) {
	$theme = trailingslashit( get_stylesheet_directory_uri() ) . 'assets/images/';
	$home  = trailingslashit( home_url( '/' ) );

	return strtr(
		$content,
		array(
			'{{theme}}' => esc_url( $theme ),
			'{{home}}'  => esc_url( $home ),
		)
	);
}

function dramatic_site_home_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}dramatic-hero.jpg","dimRatio":0,"minHeight":760,"minHeightUnit":"px","align":"full","className":"dramatic-home-hero"} -->
<div class="wp-block-cover alignfull dramatic-home-hero" style="min-height:760px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="{{theme}}dramatic-hero.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
<!-- wp:paragraph {"className":"dramatic-home-kicker"} --><p class="dramatic-home-kicker">SNS CONSULTING / VIDEO PRODUCTION</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"dramatic-display dramatic-home-title"} --><h1 class="wp-block-heading dramatic-display dramatic-home-title"><span>まだ見ぬ物語を、</span><span class="outline">画面の向こうへ。</span></h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"dramatic-home-copy"} --><p class="dramatic-home-copy">戦略と映像で、ブランドの価値を<br>静かに、強く届ける。</p><!-- /wp:paragraph -->
</div></div><!-- /wp:cover -->

<!-- wp:group {"align":"full","className":"dramatic-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull dramatic-section"><!-- wp:paragraph {"className":"dramatic-eyebrow dramatic-reveal"} --><p class="dramatic-eyebrow dramatic-reveal">OUR PHILOSOPHY</p><!-- /wp:paragraph -->
<!-- wp:group {"align":"wide","className":"dramatic-intro-grid dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-intro-grid dramatic-reveal">
<!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">伝えるだけで終わらない。<br>心を動かす<br>クリエイティブを。</h2><!-- /wp:heading -->
<!-- wp:group {"className":"dramatic-intro-copy","layout":{"type":"constrained"}} --><div class="wp-block-group dramatic-intro-copy"><!-- wp:paragraph --><p>誰に、何を、どう届けるか。私たちは戦略から撮影、編集、運用までをひとつにつなぎ、ブランドに眠る物語を引き出します。</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>数字の先にいる人の心へ。派手さではなく、本質で選ばれるコミュニケーションをつくります。</p><!-- /wp:paragraph --></div><!-- /wp:group -->
</div><!-- /wp:group -->

<!-- wp:group {"align":"wide","className":"dramatic-link-grid dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-link-grid dramatic-reveal">
<!-- wp:group {"className":"dramatic-link-card","layout":{"type":"default"}} --><div class="wp-block-group dramatic-link-card"><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}service-strategy-session.jpg" alt="SNS戦略を考える制作チーム"/></figure><!-- /wp:image --><!-- wp:group --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="{{home}}service/">SERVICE</a></h3><!-- /wp:heading --><!-- wp:paragraph --><p>SNS CONSULTING / VIDEO PRODUCTION</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"dramatic-link-card","layout":{"type":"default"}} --><div class="wp-block-group dramatic-link-card"><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}price-film.jpg" alt="フィルムと光"/></figure><!-- /wp:image --><!-- wp:group --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="{{home}}price/">PRICE</a></h3><!-- /wp:heading --><!-- wp:paragraph --><p>CLEAR &amp; FLEXIBLE</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"dramatic-link-card","layout":{"type":"default"}} --><div class="wp-block-group dramatic-link-card"><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}works-set.jpg" alt="撮影スタジオ"/></figure><!-- /wp:image --><!-- wp:group --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="{{home}}works/">WORKS</a></h3><!-- /wp:heading --><!-- wp:paragraph --><p>CASE STUDIES</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"className":"dramatic-link-card","layout":{"type":"default"}} --><div class="wp-block-group dramatic-link-card"><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}about-collaboration.jpg" alt="制作チーム"/></figure><!-- /wp:image --><!-- wp:group --><div class="wp-block-group"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><a href="{{home}}about/">ABOUT</a></h3><!-- /wp:heading --><!-- wp:paragraph --><p>WHO WE ARE</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_service_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}service-strategy-session.jpg","dimRatio":0,"minHeight":640,"minHeightUnit":"px","align":"full","className":"dramatic-page-hero"} -->
<div class="wp-block-cover alignfull dramatic-page-hero" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="SNS戦略会議" src="{{theme}}service-strategy-session.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">OUR SERVICE</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"dramatic-page-title"} --><h1 class="wp-block-heading dramatic-page-title">SERVICE.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"dramatic-page-lead"} --><p class="dramatic-page-lead">戦略、企画、撮影、編集、運用まで。ブランドの発信を分断せず、ひとつの物語として設計します。</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->

<!-- wp:group {"align":"full","className":"dramatic-section dramatic-service-section","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section dramatic-service-section">
<!-- wp:group {"align":"wide","className":"dramatic-service-detail dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-service-detail dramatic-reveal"><p class="dramatic-service-no">01</p><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}service-sns.jpg" alt="SNSコンテンツ企画"/></figure><!-- /wp:image --><!-- wp:group {"className":"dramatic-service-copy"} --><div class="wp-block-group dramatic-service-copy"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">SNS CONSULTING</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">SNS運用代行・コンサル</h2><!-- /wp:heading --><!-- wp:paragraph --><p>発信方針の設計からコンテンツ企画、投稿運用、分析・改善まで。継続的なコミュニケーションで、ブランドの世界観と成果を両立するアカウントへ育てます。</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:group {"align":"wide","className":"dramatic-service-detail dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-service-detail dramatic-reveal"><p class="dramatic-service-no">02</p><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}service-editing-suite.jpg" alt="映像編集室"/></figure><!-- /wp:image --><!-- wp:group {"className":"dramatic-service-copy"} --><div class="wp-block-group dramatic-service-copy"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">VIDEO PRODUCTION</p><!-- /wp:paragraph --><!-- wp:heading {"level":2} --><h2 class="wp-block-heading">動画制作・撮影編集</h2><!-- /wp:heading --><!-- wp:paragraph --><p>YouTube、TikTok、企業紹介など、目的と視聴環境に合わせた動画を制作。企画・撮影・編集を一貫して担当し、最後の一秒まで意味のある映像へ整えます。</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
</div><!-- /wp:group -->

<!-- wp:group {"align":"full","className":"dramatic-section","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">OUR PROCESS</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">考えるところから、<br>届けた先の改善まで。</h2><!-- /wp:heading --><!-- wp:group {"align":"wide","className":"dramatic-process dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-process dramatic-reveal"><div><b>01</b><strong>DISCOVER</strong><p>目的・顧客・ブランドを理解する</p></div><div><b>02</b><strong>DESIGN</strong><p>発信戦略と企画を設計する</p></div><div><b>03</b><strong>CREATE</strong><p>撮影・編集・投稿を形にする</p></div><div><b>04</b><strong>IMPROVE</strong><p>反応を分析し、次へつなげる</p></div></div><!-- /wp:group --></div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_price_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}price-film.jpg","dimRatio":0,"minHeight":640,"minHeightUnit":"px","align":"full","className":"dramatic-page-hero"} --><div class="wp-block-cover alignfull dramatic-page-hero" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="フィルムと編集工程" src="{{theme}}price-film.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">PRICE</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"dramatic-page-title"} --><h1 class="wp-block-heading dramatic-page-title">PRICE.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"dramatic-page-lead"} --><p class="dramatic-page-lead">必要な分だけ、わかりやすく。目的と制作範囲に合わせて選べる基本料金です。</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->
<!-- wp:group {"align":"full","className":"dramatic-section dramatic-price-section","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section dramatic-price-section"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">VIDEO EDITING</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">動画編集のみ</h2><!-- /wp:heading -->
<!-- wp:table {"className":"dramatic-price-table dramatic-reveal"} --><figure class="wp-block-table dramatic-price-table dramatic-reveal"><table><tbody><tr><th>通常動画<br><small>15分以内</small></th><td>¥20,000</td><td>カット編集・テロップ・BGM追加</td></tr><tr><th>ショート動画<br><small>90秒以内</small></th><td>¥4,000</td><td>TikTok・YouTube Shorts向け軽編集</td></tr></tbody></table></figure><!-- /wp:table -->
<!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow" style="margin-top:100px">FULL CONSULTING</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">企画＋撮影＋編集</h2><!-- /wp:heading -->
<!-- wp:table {"className":"dramatic-price-table dramatic-reveal"} --><figure class="wp-block-table dramatic-price-table dramatic-reveal"><table><tbody><tr><th>通常動画<br><small>月4本・15分以内</small></th><td>¥150,000</td><td>企画・撮影・編集込み</td></tr><tr><th>ショート動画<br><small>月8本・90秒以内</small></th><td>¥50,000</td><td>TikTok・YouTube Shorts対応</td></tr></tbody></table></figure><!-- /wp:table -->
<!-- wp:heading {"level":3} --><h3 class="wp-block-heading" style="margin-top:90px">OPTION</h3><!-- /wp:heading --><!-- wp:table {"className":"dramatic-price-table"} --><figure class="wp-block-table dramatic-price-table"><table><tbody><tr><th>修正（3回目以降）</th><td>¥1,000 / 回</td><td>2回まで無料</td></tr><tr><th>サムネイル制作</th><td>¥2,000</td><td>1点</td></tr><tr><th>追尾モザイク</th><td>¥1,000 / 箇所〜</td><td>尺・難易度で変動</td></tr></tbody></table></figure><!-- /wp:table -->
<!-- wp:paragraph {"className":"dramatic-price-note"} --><p class="dramatic-price-note">表示価格は税別です。SNS運用代行・コンサルは内容に応じて個別にお見積りします。撮影交通費は別途。動画編集の納期は内容により応相談（通常動画は目安1週間）です。</p><!-- /wp:paragraph --></div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_works_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}works-set.jpg","dimRatio":0,"minHeight":640,"minHeightUnit":"px","align":"full","className":"dramatic-page-hero"} --><div class="wp-block-cover alignfull dramatic-page-hero" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="撮影スタジオ" src="{{theme}}works-set.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">SELECTED WORKS</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"dramatic-page-title"} --><h1 class="wp-block-heading dramatic-page-title">WORKS.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"dramatic-page-lead"} --><p class="dramatic-page-lead">SNS運用と映像制作の事例をご紹介します。実績は管理画面の「制作実績」から追加・編集できます。</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->
<!-- wp:group {"align":"full","className":"dramatic-section dramatic-works-intro","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section dramatic-works-intro"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">CASE STUDIES</p><!-- /wp:paragraph --><!-- wp:shortcode -->[dramatic_works]<!-- /wp:shortcode --></div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_about_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}about-collaboration.jpg","dimRatio":0,"minHeight":640,"minHeightUnit":"px","align":"full","className":"dramatic-page-hero"} --><div class="wp-block-cover alignfull dramatic-page-hero" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="制作チーム" src="{{theme}}about-collaboration.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">ABOUT US</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"dramatic-page-title"} --><h1 class="wp-block-heading dramatic-page-title">ABOUT.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"dramatic-page-lead"} --><p class="dramatic-page-lead">静かな戦略と、心を動かす映像。小さなチームだからこそ、考えるところから届けるところまで伴走します。</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->
<!-- wp:group {"align":"full","className":"dramatic-section dramatic-about-section","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section dramatic-about-section"><!-- wp:group {"align":"wide","className":"dramatic-about-story dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-about-story dramatic-reveal"><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}about-studio.jpg" alt="創作スタジオ"/></figure><!-- /wp:image --><!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">WHO WE ARE</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">合同会社<br>dramatic</h2><!-- /wp:heading --><!-- wp:paragraph --><p>誰に、何を、どう届けるか。私たちはブランドの背景にある考えや感情を丁寧に読み取り、SNSと映像を通じて伝わる形へ変換します。</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>派手な表現だけを追うのではなく、本質が長く残るコミュニケーションを目指します。</p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group -->
<!-- wp:table {"align":"wide","className":"dramatic-company-table"} --><figure class="wp-block-table alignwide dramatic-company-table"><table><tbody><tr><th>会社名</th><td>合同会社dramatic</td></tr><tr><th>設立</th><td>2026年（予定）</td></tr><tr><th>代表</th><td>登記完了後に掲載予定</td></tr><tr><th>所在地</th><td>登記完了後に掲載予定</td></tr><tr><th>事業内容</th><td>SNS運用支援 / 動画企画・撮影・編集 / クリエイティブ制作</td></tr></tbody></table></figure><!-- /wp:table --></div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_contact_content() {
	return dramatic_site_content_tokens( <<<'HTML'
<!-- wp:cover {"url":"{{theme}}contact-light.jpg","dimRatio":0,"minHeight":640,"minHeightUnit":"px","align":"full","className":"dramatic-page-hero"} --><div class="wp-block-cover alignfull dramatic-page-hero" style="min-height:640px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><img class="wp-block-cover__image-background" alt="対話を表す光と手" src="{{theme}}contact-light.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">CONTACT</p><!-- /wp:paragraph --><!-- wp:heading {"level":1,"className":"dramatic-page-title"} --><h1 class="wp-block-heading dramatic-page-title">CONTACT.</h1><!-- /wp:heading --><!-- wp:paragraph {"className":"dramatic-page-lead"} --><p class="dramatic-page-lead">まだ形になっていない段階でも大丈夫です。まずは考えていることをお聞かせください。</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->
<!-- wp:group {"align":"full","className":"dramatic-section","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull dramatic-section"><!-- wp:group {"align":"wide","className":"dramatic-contact-layout dramatic-reveal","layout":{"type":"default"}} --><div class="wp-block-group alignwide dramatic-contact-layout dramatic-reveal"><!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph {"className":"dramatic-eyebrow"} --><p class="dramatic-eyebrow">START A PROJECT</p><!-- /wp:paragraph --><!-- wp:heading {"level":2,"className":"dramatic-section-title"} --><h2 class="wp-block-heading dramatic-section-title">そのアイデアを、<br>物語にしよう。</h2><!-- /wp:heading --><!-- wp:paragraph --><p>ご相談・お見積りは無料です。内容を確認後、担当者よりご連絡します。</p><!-- /wp:paragraph --><!-- wp:image {"sizeSlug":"full"} --><figure class="wp-block-image size-full"><img src="{{theme}}contact-light.jpg" alt="対話の始まり"/></figure><!-- /wp:image --></div><!-- /wp:group --><!-- wp:shortcode -->[dramatic_contact]<!-- /wp:shortcode --></div><!-- /wp:group --></div><!-- /wp:group -->
HTML
	);
}

function dramatic_site_page_blueprints() {
	return array(
		array( 'slug' => 'top', 'title' => 'TOP', 'order' => 0, 'content' => dramatic_site_home_content() ),
		array( 'slug' => 'service', 'title' => 'SERVICE', 'order' => 10, 'content' => dramatic_site_service_content() ),
		array( 'slug' => 'price', 'title' => 'PRICE', 'order' => 20, 'content' => dramatic_site_price_content() ),
		array( 'slug' => 'works', 'title' => 'WORKS', 'order' => 30, 'content' => dramatic_site_works_content() ),
		array( 'slug' => 'about', 'title' => 'ABOUT', 'order' => 40, 'content' => dramatic_site_about_content() ),
		array( 'slug' => 'contact', 'title' => 'CONTACT', 'order' => 50, 'content' => dramatic_site_contact_content() ),
	);
}

function dramatic_site_install_pages() {
	$front_id = 0;

	foreach ( dramatic_site_page_blueprints() as $blueprint ) {
		$page = get_page_by_path( $blueprint['slug'], OBJECT, 'page' );
		if ( $page ) {
			$page_id = (int) $page->ID;
		} else {
			$page_id = wp_insert_post(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'post_title'     => $blueprint['title'],
					'post_name'      => $blueprint['slug'],
					'post_content'   => $blueprint['content'],
					'menu_order'     => $blueprint['order'],
					'comment_status' => 'closed',
				)
			);
		}

		if ( 'top' === $blueprint['slug'] && ! is_wp_error( $page_id ) ) {
			$front_id = (int) $page_id;
		}
	}

	if ( $front_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
	}
}
