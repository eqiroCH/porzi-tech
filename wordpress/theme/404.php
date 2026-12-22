<?php
defined( 'ABSPATH' ) || exit;
get_header();
$a = array( 'overline' => '404', 'title' => pt_t( 'notFound.title' ), 'lead' => pt_t( 'notFound.text' ), 'image' => array() );
include PT_DIR . '/blocks/page-header.php';
$pt_items   = pt_menu( 'main_' . pt_lang() );
$pt_contact = end( $pt_items );
?>
<section class="py-[clamp(4rem,3rem+5vw,8rem)]">
	<div class="frame flex flex-wrap items-center gap-x-8 gap-y-4">
		<a href="<?php echo esc_url( pt_home() ); ?>" class="btn"><?php echo esc_html( pt_t( 'notFound.home' ) ); ?></a>
		<?php if ( $pt_contact ) : ?>
			<a href="<?php echo esc_url( $pt_contact['url'] ); ?>" class="link font-display font-bold text-accent-strong"><?php echo esc_html( $pt_contact['label'] ); ?></a>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
