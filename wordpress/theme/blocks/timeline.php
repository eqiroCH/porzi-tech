<?php defined( 'ABSPATH' ) || exit; ?>
<section class="bg-paper-2 py-[var(--section)]">
	<div class="frame">
		<div data-reveal><?php echo pt_overline( $a['overline'] ); ?></div>
		<ol class="mt-6">
			<?php foreach ( $a['items'] as $t ) : ?>
				<li data-reveal class="grid-12 gap-y-3 border-t border-ink/20 py-8 first:border-t-2 first:border-ink md:py-10">
					<span class="col-span-12 font-display text-[clamp(2.25rem,1.6rem+2.6vw,4rem)] font-bold leading-none tracking-[-0.04em] text-accent tabular-nums md:col-span-3"><?php echo esc_html( $t['year'] ?? '' ); ?></span>
					<h3 class="col-span-12 text-lead md:col-span-4"><?php echo pt_text( $t['title'] ?? '' ); ?></h3>
					<div class="col-span-12 space-y-2 text-ink-soft md:col-span-5">
						<?php foreach ( pt_lines( $t['text'] ?? '' ) as $l ) : ?>
							<p><?php echo esc_html( $l ); ?></p>
						<?php endforeach; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
