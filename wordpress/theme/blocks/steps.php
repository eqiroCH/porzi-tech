<?php defined( 'ABSPATH' ) || exit; ?>
<section class="py-[var(--section)]">
	<div class="frame">
		<div data-reveal><?php echo pt_overline( $a['overline'] ); ?></div>
		<ol class="mt-4 grid gap-x-[var(--gutter)] gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $a['items'] as $i => $s ) : ?>
				<li<?php echo pt_reveal( $i ); ?> class="border-t-2 border-ink pt-6">
					<span class="font-display text-small font-bold tabular-nums text-accent-strong">0<?php echo $i + 1; ?></span>
					<h3 class="mt-3 text-lead"><?php echo pt_text( $s['title'] ?? '' ); ?></h3>
					<p class="mt-4 max-w-[34ch] text-ink-soft"><?php echo pt_text( $s['text'] ?? '' ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
