<?php
/**
 * Configurable contact form and plugin-shortcode bridge.
 *
 * @package DramaticSite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function dramatic_site_contact_shortcode() {
	$override = trim( (string) get_option( 'dramatic_contact_shortcode_override', '' ) );
	if ( $override && false === strpos( $override, '[dramatic_contact' ) ) {
		return do_shortcode( $override );
	}

	$status = isset( $_GET['dramatic-contact'] ) ? sanitize_key( wp_unslash( $_GET['dramatic-contact'] ) ) : '';
	ob_start();
	if ( 'success' === $status ) {
		$message = get_option( 'dramatic_contact_success_message', 'お問い合わせを受け付けました。内容を確認後、担当者よりご連絡します。' );
		echo '<div class="dramatic-form-message is-success" role="status">' . esc_html( $message ) . '</div>';
	} elseif ( 'error' === $status ) {
		echo '<div class="dramatic-form-message" role="alert">送信できませんでした。入力内容をご確認ください。</div>';
	}
	?>
	<form class="dramatic-contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="dramatic_contact_submit">
		<?php wp_nonce_field( 'dramatic_contact_submit', 'dramatic_contact_nonce' ); ?>
		<label><span>お名前 *</span><input name="dramatic_name" required autocomplete="name" placeholder="山田 太郎"></label>
		<label><span>メールアドレス *</span><input name="dramatic_email" type="email" required autocomplete="email" placeholder="hello@example.com"></label>
		<label><span>ご相談内容</span><select name="dramatic_type"><option value="">選択してください</option><option value="SNS運用代行・コンサル">SNS運用代行・コンサル</option><option value="動画制作・撮影編集">動画制作・撮影編集</option><option value="その他">その他</option></select></label>
		<label><span>メッセージ *</span><textarea name="dramatic_message" required rows="7" placeholder="ご相談内容やご希望の時期などをご記入ください。"></textarea></label>
		<label class="dramatic-honeypot" aria-hidden="true"><span>会社URL</span><input name="dramatic_website" tabindex="-1" autocomplete="off"></label>
		<button type="submit"><span>SEND MESSAGE</span><b aria-hidden="true">↗</b></button>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'dramatic_contact', 'dramatic_site_contact_shortcode' );

function dramatic_site_contact_submit() {
	$nonce = isset( $_POST['dramatic_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['dramatic_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'dramatic_contact_submit' ) ) {
		dramatic_site_contact_redirect( 'error' );
	}

	$honeypot = isset( $_POST['dramatic_website'] ) ? trim( (string) wp_unslash( $_POST['dramatic_website'] ) ) : '';
	if ( $honeypot ) {
		dramatic_site_contact_redirect( 'success' );
	}

	$name    = isset( $_POST['dramatic_name'] ) ? sanitize_text_field( wp_unslash( $_POST['dramatic_name'] ) ) : '';
	$email   = isset( $_POST['dramatic_email'] ) ? sanitize_email( wp_unslash( $_POST['dramatic_email'] ) ) : '';
	$type    = isset( $_POST['dramatic_type'] ) ? sanitize_text_field( wp_unslash( $_POST['dramatic_type'] ) ) : '';
	$message = isset( $_POST['dramatic_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dramatic_message'] ) ) : '';

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		dramatic_site_contact_redirect( 'error' );
	}

	$recipient = sanitize_email( get_option( 'dramatic_contact_recipient', get_option( 'admin_email' ) ) );
	$subject   = sprintf( '【dramatic WEB】%s様からのお問い合わせ', $name );
	$body      = "お名前: {$name}\nメール: {$email}\nご相談内容: {$type}\n\nメッセージ:\n{$message}";
	$headers   = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

	$sent = $recipient && wp_mail( $recipient, $subject, $body, $headers );
	dramatic_site_contact_redirect( $sent ? 'success' : 'error' );
}
add_action( 'admin_post_nopriv_dramatic_contact_submit', 'dramatic_site_contact_submit' );
add_action( 'admin_post_dramatic_contact_submit', 'dramatic_site_contact_submit' );

function dramatic_site_contact_redirect( $status ) {
	$fallback = home_url( '/contact/' );
	$referer  = wp_get_referer();
	$target   = wp_validate_redirect( $referer, $fallback );
	wp_safe_redirect( add_query_arg( 'dramatic-contact', $status, $target ) );
	exit;
}

