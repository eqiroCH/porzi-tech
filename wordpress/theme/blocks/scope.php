<?php defined( 'ABSPATH' ) || exit; ?>
<section class="py-[var(--section)]">
	<div class="frame grid-12 gap-y-10">
		<div class="col-span-12 lg:col-span-4" data-reveal>
			<?php echo pt_overline( $a['overline'] ); ?>
			<p class="max-w-[28ch] font-display text-lead font-bold leading-[1.25] tracking-[-0.02em]"><?php echo pt_text( $a['lead'] ); ?></p>
		</div>
		<ol class="col-span-12 lg:col-span-7 lg:col-start-6">
			<?php foreach ( $a['items'] as $i => $it ) : ?>
				<li<?php echo pt_reveal( $i ); ?> class="grid grid-cols-[3rem_1fr] gap-x-4 border-t border-ink/15 py-8 first:border-t-2 first:border-ink sm:grid-cols-[4rem_1fr_1.3fr] sm:gap-x-8">
					<span class="font-display text-small font-bold tabular-nums text-accent-strong">0<?php echo $i + 1; ?></span>
					<h3 class="text-[clamp(1.25rem,1.1rem+0.6vw,1.6rem)] leading-[1.15] tracking-[-0.02em]">
						<?php echo pt_text( $it['title'] ?? '' ); ?>
						<?php if ( ! empty( $it['tagline'] ) ) : ?>
							<span class="mt-2 block font-text text-small font-normal italic tracking-normal text-accent-strong"><?php echo esc_html( $it['tagline'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $it['aka'] ) ) : ?>
							<span lang="<?php echo 'en' === pt_lang() ? 'de' : 'en'; ?>" class="mt-2 block font-text text-small font-normal italic tracking-normal text-ink-soft"><?php echo esc_html( $it['aka'] ); ?></span>
						<?php endif; ?>
					</h3>
					<p class="col-start-2 mt-3 text-ink-soft sm:col-start-3 sm:mt-0"><?php echo pt_text( $it['text'] ?? '' ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
