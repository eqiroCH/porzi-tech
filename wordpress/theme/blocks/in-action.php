<?php defined( 'ABSPATH' ) || exit; ?>
<section class="on-night overflow-hidden bg-night py-[var(--section)] text-on-night">
	<div class="frame">
		<div class="grid-12 gap-y-6">
			<div class="col-span-12 lg:col-span-7" data-reveal>
				<?php echo pt_overline( $a['overline'], true ); ?>
				<h2 class="text-head text-on-night"><?php echo pt_text( $a['title'] ); ?></h2>
			</div>
			<p class="col-span-12 max-w-[40ch] text-on-night-soft lg:col-span-4 lg:col-start-9 lg:self-end"<?php echo pt_reveal( 1 ); ?>><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<ul class="no-scrollbar -mx-[var(--margin)] mt-[clamp(2.5rem,2rem+3vw,5rem)] flex snap-x snap-mandatory scroll-px-[var(--margin)] gap-[3px] overflow-x-auto px-[var(--margin)] md:mx-0 md:grid md:grid-cols-3 md:overflow-visible md:px-0">
			<?php
			foreach ( $a['items'] as $i => $it ) :
				$page  = (int) ( $it['page'] ?? 0 );
				$label = $page ? get_the_title( $page ) : '';
				$tag   = $page ? 'a' : 'div';
				?>
				<li<?php echo pt_reveal( $i ); ?> class="w-[78%] shrink-0 snap-start sm:w-[46%] md:w-auto">
					<<?php echo $tag; ?><?php echo $page ? ' href="' . esc_url( pt_page_url( $page ) ) . '" aria-label="' . esc_attr( $label . ': ' . ( $it['caption'] ?? '' ) ) . '"' : ''; ?> class="group relative block aspect-[3/4] overflow-hidden bg-night-2">
						<?php
						echo pt_clip( $it['clip'] ?? array(), 'absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-[var(--ease-out)] group-hover:scale-[1.03]' )
							?: pt_img( $it['image'] ?? array(), 'drift absolute inset-0 h-full w-full object-cover', array( 'sizes' => '(min-width:1440px) 620px, (min-width:768px) 45vw, 100vw' ) + ( $page ? array( 'alt' => '' ) : array() ) );
						?>
						<?php if ( $label ) : ?>
							<span class="absolute left-4 top-4 inline-flex items-center gap-2 bg-night/85 px-3 py-1.5 font-display text-[0.7rem] font-bold uppercase tracking-[0.16em] text-accent-pale md:left-5 md:top-5"><span class="hex-dot" aria-hidden="true"></span><?php echo esc_html( $label ); ?></span>
						<?php endif; ?>
						<span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-night via-night/70 to-transparent px-5 pb-5 pt-24 md:px-6 md:pb-6">
							<span class="block font-display text-[clamp(1.1rem,1rem+0.45vw,1.35rem)] font-bold leading-[1.2] tracking-[-0.015em] text-on-night"><?php echo esc_html( $it['caption'] ?? '' ); ?></span>
							<?php if ( $page ) : ?>
								<span class="mt-3 inline-flex items-center gap-2 font-display text-small font-bold text-accent-pale"><span class="link"><?php echo esc_html( pt_t( 'ui.more' ) ); ?></span><?php echo pt_arrow(); ?></span>
							<?php endif; ?>
						</span>
					</<?php echo $tag; ?>>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
