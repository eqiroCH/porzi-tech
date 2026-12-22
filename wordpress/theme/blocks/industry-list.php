<?php defined( 'ABSPATH' ) || exit; ?>
<section class="bg-paper-2 py-[clamp(4rem,3rem+5vw,8rem)]">
	<div class="frame grid-12 gap-y-8">
		<div class="col-span-12 lg:col-span-4" data-reveal><?php echo pt_overline( $a['overline'] ); ?></div>
		<ul class="col-span-12 grid gap-x-[var(--gutter)] sm:grid-cols-2 lg:col-span-7 lg:col-start-6">
			<?php foreach ( pt_lines( $a['items'] ) as $i => $ind ) : ?>
				<li<?php echo pt_reveal( $i ); ?> class="flex items-baseline gap-3 border-t border-ink/20 py-5 font-display font-medium"><span class="hex-dot text-accent" aria-hidden="true"></span><?php echo esc_html( $ind ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
