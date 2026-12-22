<?php
defined( 'ABSPATH' ) || exit;
$pt_links  = pt_menu( 'main_' . pt_lang() );
$pt_button = array_pop( $pt_links );
$pt_here   = is_singular() ? get_queried_object_id() : 0;
$pt_other  = $pt_here ? pt_translation( $pt_here ) : 0;
$pt_switch = function () use ( $pt_other, $pt_here ) {
	$now = pt_lang();
	echo '<div role="group" aria-label="' . esc_attr( pt_t( 'ui.language' ) ) . '" class="flex items-center font-display text-small font-bold">';
	foreach ( array( 'de', 'en' ) as $i => $l ) {
		$url = $l === $now ? ( $pt_here ? get_permalink( $pt_here ) : pt_home( $l ) ) : ( $pt_other ? get_permalink( $pt_other ) : pt_home( $l ) );
		echo $i ? '<span aria-hidden="true" class="px-1 text-ink-soft/50">/</span>' : '';
		printf(
			'<a href="%s" lang="%2$s" hreflang="%2$s"%3$s class="grid min-h-[2.75rem] min-w-[2rem] place-items-center uppercase tracking-[0.08em] transition-colors %4$s">%2$s</a>',
			esc_url( $url ), $l, $l === $now ? ' aria-current="true"' : '', $l === $now ? 'text-accent-strong' : 'text-ink-soft hover:text-ink'
		);
	}
	echo '</div>';
};
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a href="#inhalt" class="sr-only-focusable fixed left-3 top-3 z-50 bg-paper px-4 py-2 font-display font-bold"><?php echo esc_html( pt_t( 'ui.skip' ) ); ?></a>
<header class="relative z-30 border-b border-ink/10 bg-paper">
	<nav aria-label="<?php echo esc_attr( pt_t( 'ui.mainNav' ) ); ?>" class="frame flex h-[76px] items-center justify-between gap-6 md:h-[88px]">
		<a href="<?php echo esc_url( pt_home() ); ?>" aria-label="<?php echo esc_attr( pt_t( 'ui.home' ) ); ?>" class="shrink-0"><?php echo pt_logo( false, 'inline', 'h-[32px] w-auto md:h-[40px]' ); ?></a>
		<ul class="hidden items-center gap-7 xl:flex">
			<?php foreach ( $pt_links as $l ) : ?>
				<li><a href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $l['active'] ? ' aria-current="page"' : ''; ?> class="link font-display font-medium <?php echo $l['active'] ? 'text-accent-strong decoration-current' : 'text-ink hover:text-accent-strong'; ?>"><?php echo esc_html( $l['label'] ); ?></a></li>
			<?php endforeach; ?>
			<?php if ( $pt_button ) : ?>
				<li><a href="<?php echo esc_url( $pt_button['url'] ); ?>"<?php echo $pt_button['active'] ? ' aria-current="page"' : ''; ?> class="btn !min-h-[2.75rem] !px-6"><?php echo esc_html( $pt_button['label'] ); ?></a></li>
			<?php endif; ?>
			<li><?php $pt_switch(); ?></li>
		</ul>
		<div class="flex items-center gap-4 xl:hidden">
			<?php $pt_switch(); ?>
			<button id="menu-button" type="button" class="link min-h-[2.75rem] font-display font-bold text-ink" aria-expanded="false" aria-controls="menu" data-open="<?php echo esc_attr( pt_t( 'ui.menu' ) ); ?>" data-close="<?php echo esc_attr( pt_t( 'ui.close' ) ); ?>"><?php echo esc_html( pt_t( 'ui.menu' ) ); ?></button>
		</div>
	</nav>
	<div id="menu" hidden class="absolute inset-x-0 top-full border-b border-ink/10 bg-paper pb-8 shadow-[0_24px_40px_-24px_rgba(15,29,30,0.35)] xl:hidden">
		<ul class="frame flex flex-col pt-2">
			<?php foreach ( $pt_links as $l ) : ?>
				<li><a href="<?php echo esc_url( $l['url'] ); ?>"<?php echo $l['active'] ? ' aria-current="page"' : ''; ?> class="block py-3 font-display text-lead font-bold tracking-[-0.02em] <?php echo $l['active'] ? 'text-accent-strong' : 'text-ink'; ?>"><?php echo esc_html( $l['label'] ); ?></a></li>
			<?php endforeach; ?>
			<?php if ( $pt_button ) : ?>
				<li class="pt-5"><a href="<?php echo esc_url( $pt_button['url'] ); ?>" class="btn w-full"><?php echo esc_html( $pt_button['label'] ); ?></a></li>
			<?php endif; ?>
		</ul>
	</div>
</header>
<main id="inhalt">
