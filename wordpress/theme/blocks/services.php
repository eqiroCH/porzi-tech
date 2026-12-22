<?php defined( 'ABSPATH' ) || exit; ?>
<section class="py-[var(--section)]">
	<div class="frame">
		<div class="grid-12 gap-y-6">
			<div class="col-span-12 lg:col-span-7" data-reveal>
				<?php echo pt_overline( $a['overline'] ); ?>
				<h2 class="text-head"><?php echo pt_text( $a['title'] ); ?></h2>
			</div>
			<p class="col-span-12 max-w-[44ch] text-ink-soft lg:col-span-4 lg:col-start-9 lg:self-end"<?php echo pt_reveal( 1 ); ?>><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<ul class="mt-[clamp(3rem,2rem+4vw,6rem)] grid gap-x-[var(--gutter)] gap-y-16 md:grid-cols-3 md:gap-y-0">
			<?php foreach ( pt_services() as $i => $s ) : ?>
				<li<?php echo pt_reveal( $i ); ?> class="flex flex-col md:row-span-6 md:grid md:grid-rows-subgrid">
					<a href="<?php echo esc_url( $s['url'] ); ?>" class="group flex flex-1 flex-col md:row-span-6 md:grid md:grid-rows-subgrid" aria-label="<?php echo esc_attr( $s['title'] . ': ' . pt_t( 'ui.more' ) ); ?>">
						<?php echo pt_hex( $s['image'], 'w-[78%] transition-transform duration-500 ease-[var(--ease-out)] group-hover:scale-[1.02]', array( 'sizes' => '(min-width:1440px) 350px, (min-width:768px) 26vw, 78vw' ), $i ) ?: '<span></span>'; ?>
						<span class="mt-8 font-display text-small font-bold tabular-nums text-accent-strong">0<?php echo $i + 1; ?></span>
						<h3 class="mt-2 text-lead"><?php echo esc_html( $s['title'] ); ?></h3>
						<p class="mt-4 text-ink-soft"><?php echo pt_text( $s['lead'] ); ?></p>
						<ul class="mt-6 space-y-2 border-t border-ink/15 pt-5 font-display text-small font-medium text-ink">
							<?php foreach ( $s['items'] as $it ) : ?>
								<li class="flex items-baseline gap-2.5"><span class="hex-dot text-accent" aria-hidden="true"></span><?php echo esc_html( $it ); ?></li>
							<?php endforeach; ?>
						</ul>
						<span class="mt-auto inline-flex items-center gap-2 pt-8 font-display font-bold text-accent-strong md:justify-self-start"><span class="link"><?php echo esc_html( pt_t( 'ui.more' ) ); ?></span><?php echo pt_arrow(); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
