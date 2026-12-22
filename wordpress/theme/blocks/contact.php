<?php
defined( 'ABSPATH' ) || exit;
$place = pt_opt( 'company' ) . ', ' . pt_opt( 'street' ) . ', ' . pt_opt( 'city' );
$facts = array(
	array( $a['addressLabel'], array( pt_opt( 'company' ), pt_opt( 'street' ), pt_opt( 'city' ) ) ),
	array( $a['hoursLabel'], pt_lines( $a['hours'] ) ),
	array( $a['registerLabel'], array( pt_opt( 'uid' ), pt_opt( 'register' ) ) ),
);
?>
<section class="pb-[var(--section)] pt-[clamp(4rem,3rem+5vw,8rem)]">
	<div class="frame">
		<div class="grid-12 gap-y-6">
			<div class="col-span-12 lg:col-span-8">
				<div data-reveal><?php echo pt_overline( $a['overline'] ); ?></div>
				<h1<?php echo pt_reveal( 1 ); ?> class="text-head"><?php echo pt_text( $a['title'] ); ?></h1>
				<p<?php echo pt_reveal( 2 ); ?> class="mt-6 max-w-[52ch] text-lead leading-[1.35] text-ink-soft"><?php echo pt_text( $a['lead'] ); ?></p>
			</div>
		</div>
		<div class="mt-12 md:mt-16"<?php echo pt_reveal( 3 ); ?>><?php echo pt_contact_actions( false ); ?></div>
		<div class="mt-[clamp(3.5rem,2.5rem+4vw,6rem)] grid-12 gap-y-12">
			<dl class="col-span-12 grid gap-x-[var(--gutter)] gap-y-8 sm:grid-cols-3 lg:col-span-5 lg:grid-cols-1">
				<?php foreach ( $facts as $i => $f ) : ?>
					<div<?php echo pt_reveal( $i ); ?> class="border-t-2 border-ink pt-5">
						<dt class="font-display text-small font-bold uppercase tracking-[0.14em] text-accent-strong"><?php echo esc_html( $f[0] ); ?></dt>
						<dd class="mt-3 space-y-0.5"><?php foreach ( $f[1] as $l ) { echo '<span class="block">' . esc_html( $l ) . '</span>'; } ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
			<div class="col-span-12 lg:col-span-7 lg:col-start-6"<?php echo pt_reveal( 1 ); ?>>
				<h2 class="sr-only"><?php echo esc_html( $a['mapTitle'] ); ?></h2>
				<div class="relative aspect-[4/3] w-full overflow-hidden bg-paper-2 sm:aspect-[16/9] lg:aspect-auto lg:h-[460px]">
					<iframe src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $place ) . '&z=16&output=embed' ); ?>" title="<?php echo esc_attr( $a['mapTitle'] . ': ' . $place ); ?>" class="absolute inset-0 h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				</div>
				<?php if ( $a['mapLink'] && pt_opt( 'maps_url' ) ) : ?>
					<a href="<?php echo esc_url( pt_opt( 'maps_url' ) ); ?>" target="_blank" rel="noopener noreferrer" class="group mt-4 inline-flex items-center gap-2 font-display font-bold text-accent-strong"><span class="link"><?php echo esc_html( $a['mapLink'] ); ?></span><?php echo pt_arrow(); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
