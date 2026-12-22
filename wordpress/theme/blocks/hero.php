<?php defined( 'ABSPATH' ) || exit; ?>
<section class="on-night relative overflow-hidden bg-night text-on-night">
	<div class="frame grid-12 items-center gap-y-14 pb-[clamp(4rem,3rem+6vw,9rem)] pt-[clamp(3.5rem,2.5rem+5vw,7.5rem)]">
		<div class="col-span-12 lg:col-span-6">
			<div data-reveal><?php echo pt_overline( $a['overline'], true ); ?></div>
			<h1<?php echo pt_reveal( 1 ); ?> class="text-[clamp(3rem,1.6rem+5.6vw,6.5rem)] text-on-night"><?php echo pt_text( $a['title'] ); ?></h1>
			<p<?php echo pt_reveal( 2 ); ?> class="mt-8 max-w-[48ch] text-on-night-soft"><?php echo pt_text( $a['text'] ); ?></p>
			<div<?php echo pt_reveal( 3 ); ?> class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">
				<?php if ( $a['primaryPage'] && $a['primaryLabel'] ) : ?>
					<a href="<?php echo esc_url( pt_page_url( $a['primaryPage'] ) ); ?>" class="btn"><?php echo esc_html( $a['primaryLabel'] ); ?></a>
				<?php endif; ?>
				<?php echo pt_text_link( pt_page_url( $a['secondaryPage'] ), $a['secondaryLabel'], true ); ?>
			</div>
		</div>
		<div class="col-span-12 sm:col-span-10 sm:col-start-2 lg:col-span-6 lg:col-start-7">
			<div class="relative aspect-[1.37]">
				<?php echo pt_hex( $a['image'], '!absolute left-0 top-0 w-[55.5%]', array( 'eager' => true, 'sizes' => '(min-width:1440px) 390px, (min-width:1024px) 28vw, 56vw' ), 0, true ); ?>
				<?php if ( $clip = pt_clip( $a['clip'] ) ) : ?>
					<div class="hex !absolute left-[44.5%] top-[34.5%] w-[55.5%]"><div data-shutter class="h-full w-full" style="--d:2"><?php echo $clip; ?></div></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
