<?php defined( 'ABSPATH' ) || exit; ?>
<section class="bg-paper-2 py-[var(--section)]">
	<div class="frame grid-12 gap-y-12">
		<div class="col-span-12 lg:col-span-4" data-reveal>
			<?php echo pt_overline( $a['overline'] ); ?>
			<p class="max-w-[30ch] font-display text-lead font-bold leading-[1.3] tracking-[-0.02em]"><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<?php foreach ( array_values( array_filter( pt_services(), fn( $s ) => $s['industries'] ) ) as $i => $s ) : ?>
			<div class="col-span-12 sm:col-span-6 lg:col-span-4"<?php echo pt_reveal( $i + 1 ); ?>>
				<h3 class="border-b-2 border-ink pb-4 text-lead"><a href="<?php echo esc_url( $s['url'] ); ?>" class="link"><?php echo esc_html( $s['title'] ); ?></a></h3>
				<ul class="divide-y divide-ink/15">
					<?php foreach ( $s['industries'] as $ind ) : ?>
						<li class="flex items-baseline gap-3 py-4"><span class="hex-dot text-accent" aria-hidden="true"></span><?php echo esc_html( $ind ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>
