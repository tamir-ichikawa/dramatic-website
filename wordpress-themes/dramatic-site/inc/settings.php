<?php
/**
 * Theme settings page.
 *
 * @package DramaticSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dramatic_site_register_settings() {
	register_setting( 'dramatic_site_settings', 'dramatic_contact_recipient', array( 'sanitize_callback' => 'sanitize_email' ) );
	register_setting( 'dramatic_site_settings', 'dramatic_contact_success_message', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	register_setting( 'dramatic_site_settings', 'dramatic_contact_shortcode_override', array( 'sanitize_callback' => 'sanitize_text_field' ) );
}
add_action( 'admin_init', 'dramatic_site_register_settings' );

function dramatic_site_settings_menu() {
	add_theme_page( 'Dramatic設定', 'Dramatic設定', 'edit_theme_options', 'dramatic-site-settings', 'dramatic_site_settings_page' );
}
add_action( 'admin_menu', 'dramatic_site_settings_menu' );

function dramatic_site_settings_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Dramaticテーマ設定</h1>
		<p>ページ本文、ヘッダー、フッターは「外観 → エディター」で編集できます。制作実績は左メニューの「制作実績」から追加します。</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'dramatic_site_settings' ); ?>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><label for="dramatic_contact_recipient">お問い合わせ送信先</label></th><td><input class="regular-text" type="email" id="dramatic_contact_recipient" name="dramatic_contact_recipient" value="<?php echo esc_attr( get_option( 'dramatic_contact_recipient', get_option( 'admin_email' ) ) ); ?>"><p class="description">標準フォームの受信先メールアドレスです。</p></td></tr>
				<tr><th scope="row"><label for="dramatic_contact_success_message">送信完了メッセージ</label></th><td><input class="large-text" type="text" id="dramatic_contact_success_message" name="dramatic_contact_success_message" value="<?php echo esc_attr( get_option( 'dramatic_contact_success_message', 'お問い合わせを受け付けました。内容を確認後、担当者よりご連絡します。' ) ); ?>"></td></tr>
				<tr><th scope="row"><label for="dramatic_contact_shortcode_override">フォームプラグインのショートコード</label></th><td><input class="large-text" type="text" id="dramatic_contact_shortcode_override" name="dramatic_contact_shortcode_override" value="<?php echo esc_attr( get_option( 'dramatic_contact_shortcode_override', '' ) ); ?>" placeholder="例: [contact-form-7 id=&quot;123&quot;]"><p class="description">入力すると標準フォームの代わりにContact Form 7、WPForms等を表示します。</p></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
		<hr>
		<h2>初期ページ</h2>
		<p>不足しているTOP・SERVICE・PRICE・WORKS・ABOUT・CONTACTページだけを追加します。既存ページは上書きしません。</p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="dramatic_install_pages">
			<?php wp_nonce_field( 'dramatic_install_pages' ); ?>
			<?php submit_button( '不足ページを作成', 'secondary' ); ?>
		</form>
	</div>
	<?php
}

function dramatic_site_manual_install_pages() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( '権限がありません。' );
	}
	check_admin_referer( 'dramatic_install_pages' );
	dramatic_site_install_pages();
	wp_safe_redirect( add_query_arg( 'page', 'dramatic-site-settings', admin_url( 'themes.php' ) ) );
	exit;
}
add_action( 'admin_post_dramatic_install_pages', 'dramatic_site_manual_install_pages' );
