<?php defined( 'ABSPATH' ) || exit; ?>
<section class="bg-paper-2 py-[var(--section)]">
	<div class="frame grid-12 items-center gap-y-10">
		<div class="col-span-12 lg:col-span-5" data-reveal>
			<?php echo pt_overline( $a['overline'] ); ?>
			<h2 class="text-head"><?php echo pt_text( $a['title'] ); ?></h2>
			<p class="mt-6 max-w-[44ch] text-ink-soft"><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<div class="col-span-12 grid grid-cols-2 gap-[3px] sm:col-span-10 sm:col-start-2 lg:col-span-5 lg:col-start-8">
			<?php foreach ( array( 'before', 'after' ) as $i => $k ) : ?>
				<figure<?php echo pt_reveal( $i + 1 ); ?> class="relative aspect-[3/4] overflow-hidden bg-night">
					<?php echo pt_img( $a[ $k . 'Image' ], 'h-full w-full object-cover', array( 'sizes' => '(min-width:1440px) 290px, (min-width:1024px) 21vw, 50vw' ) ); ?>
					<figcaption class="absolute left-3 top-3 inline-flex items-center gap-2 px-3 py-1.5 font-display text-[0.7rem] font-bold uppercase tracking-[0.14em] <?php echo $i ? 'bg-accent text-white' : 'bg-night/85 text-on-night-soft'; ?>"><span class="hex-dot" aria-hidden="true"></span><?php echo esc_html( $a[ $k . 'Label' ] ); ?></figcaption>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
