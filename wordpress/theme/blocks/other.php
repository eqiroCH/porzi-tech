<?php
defined( 'ABSPATH' ) || exit;
$here   = (int) get_the_ID();
$others = array_values( array_filter( pt_services(), fn( $s ) => $s['id'] !== $here ) );
?>
<section class="border-t border-ink/10 py-[clamp(4rem,3rem+5vw,8rem)]">
	<div class="frame">
		<div data-reveal><?php echo pt_overline( $a['overline'] ); ?></div>
		<ul class="grid gap-[var(--gutter)] md:grid-cols-2">
			<?php foreach ( $others as $i => $s ) : ?>
				<li<?php echo pt_reveal( $i ); ?>>
					<a href="<?php echo esc_url( $s['url'] ); ?>" class="group grid h-full grid-cols-[minmax(0,1fr)_7rem] items-center gap-6 bg-paper-2 p-6 transition-colors duration-200 hover:bg-tint-5 sm:grid-cols-[minmax(0,1fr)_9rem] md:p-8">
						<span>
							<span class="block font-display text-lead font-bold tracking-[-0.02em]"><?php echo esc_html( $s['title'] ); ?></span>
							<span class="mt-3 block text-small leading-relaxed text-ink-soft"><?php echo pt_text( $s['lead'] ); ?></span>
							<span class="mt-5 inline-flex items-center gap-2 font-display font-bold text-accent-strong"><span class="link"><?php echo esc_html( pt_t( 'ui.more' ) ); ?></span><?php echo pt_arrow(); ?></span>
						</span>
						<?php echo pt_hex( $s['image'], '', array( 'sizes' => '190px' ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
