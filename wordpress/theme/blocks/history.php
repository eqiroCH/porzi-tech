<?php defined( 'ABSPATH' ) || exit; ?>
<section class="overflow-hidden pt-[var(--section)]">
	<div class="frame grid-12 items-center gap-y-12">
		<div class="col-span-12 md:col-span-5" aria-hidden="true">
			<p data-reveal class="font-display text-display font-bold leading-[0.8] tracking-[-0.06em] text-accent"><?php echo esc_html( $a['year'] ); ?></p>
		</div>
		<div class="col-span-12 md:col-span-6 md:col-start-7"<?php echo pt_reveal( 1 ); ?>>
			<h2 class="text-head"><?php echo pt_text( $a['title'] ); ?></h2>
			<p class="mt-6 max-w-[46ch] text-ink-soft"><?php echo pt_text( $a['text'] ); ?></p>
			<div class="mt-8"><?php echo pt_text_link( pt_page_url( $a['linkPage'] ), $a['linkLabel'] ); ?></div>
		</div>
	</div>
</section>
