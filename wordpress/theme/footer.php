<?php
defined( 'ABSPATH' ) || exit;
$heading  = 'mb-4 font-display text-small font-bold uppercase tracking-[0.16em] text-on-night-soft/70';
$item     = 'link text-on-night-soft hover:text-on-night';
$services = pt_services();
$company  = array_filter( pt_menu( 'main_' . pt_lang() ), fn( $l ) => ! in_array( $l['page'], array_column( $services, 'id' ), true ) );
$li       = fn( $url, $label ) => '<li><a href="' . esc_url( $url ) . '" class="' . $item . '">' . esc_html( $label ) . '</a></li>';
?>
</main>
<footer class="on-night border-t border-white/10 bg-night text-on-night">
	<div class="frame py-[clamp(3.5rem,2.5rem+4vw,6rem)]">
		<div class="grid gap-x-[var(--gutter)] gap-y-12 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1.2fr]">
			<div>
				<a href="<?php echo esc_url( pt_home() ); ?>" aria-label="<?php echo esc_attr( pt_t( 'ui.home' ) ); ?>" class="inline-block"><?php echo pt_logo( true, 'stacked', 'h-[88px] w-auto' ); ?></a>
				<p class="mt-6 max-w-[32ch] text-small leading-relaxed text-on-night-soft"><?php echo esc_html( pt_opt( 'tagline_' . pt_lang() ) ?: pt_t( 'footer.tagline' ) ); ?></p>
			</div>
			<nav aria-label="<?php echo esc_attr( pt_t( 'footer.services' ) ); ?>">
				<p class="<?php echo $heading; ?>"><?php echo esc_html( pt_t( 'footer.services' ) ); ?></p>
				<ul class="space-y-2.5 font-display"><?php foreach ( $services as $s ) { echo $li( $s['url'], $s['title'] ); } ?></ul>
			</nav>
			<nav aria-label="<?php echo esc_attr( pt_t( 'footer.company' ) ); ?>">
				<p class="<?php echo $heading; ?>"><?php echo esc_html( pt_t( 'footer.company' ) ); ?></p>
				<ul class="space-y-2.5 font-display"><?php foreach ( $company as $l ) { echo $li( $l['url'], $l['label'] ); } ?></ul>
			</nav>
			<div>
				<p class="<?php echo $heading; ?>"><?php echo esc_html( pt_t( 'footer.contact' ) ); ?></p>
				<address class="not-italic leading-relaxed text-on-night-soft"><?php echo esc_html( pt_opt( 'company' ) ); ?><br><?php echo esc_html( pt_opt( 'street' ) ); ?><br><?php echo esc_html( pt_opt( 'city' ) ); ?></address>
				<p class="mt-4 flex flex-col gap-1.5 font-display">
					<a href="<?php echo esc_attr( pt_phone_href() ); ?>" class="<?php echo $item; ?>"><?php echo esc_html( pt_opt( 'phone' ) ); ?></a>
					<a href="mailto:<?php echo esc_attr( pt_opt( 'email' ) ); ?>" class="<?php echo $item; ?>"><?php echo esc_html( pt_opt( 'email' ) ); ?></a>
				</p>
			</div>
		</div>
		<div class="mt-14 flex flex-col gap-4 border-t border-white/10 pt-6 text-small text-on-night-soft/80 md:flex-row md:items-center md:justify-between">
			<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . pt_opt( 'company' ) . ' · ' . preg_replace( '/^\d+\s*/', '', pt_opt( 'city' ) ) . ' · ' . pt_t( 'footer.rights' ) ); ?></p>
			<ul class="flex flex-wrap gap-x-6 gap-y-2 font-display">
				<?php if ( pt_opt( 'agb' ) ) : ?>
					<li><a href="<?php echo esc_url( pt_opt( 'agb' ) ); ?>" class="<?php echo $item; ?>" target="_blank" rel="noopener"><?php echo esc_html( pt_t( 'footer.agb' ) ); ?></a></li>
				<?php endif; ?>
				<?php foreach ( pt_menu( 'legal_' . pt_lang() ) as $l ) { echo $li( $l['url'], $l['label'] ); } ?>
			</ul>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
