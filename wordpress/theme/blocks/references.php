<?php defined( 'ABSPATH' ) || exit; ?>
<section class="pt-references pb-[var(--section)] pt-[clamp(4rem,3rem+4vw,7rem)]">
	<div class="frame">
		<div data-reveal>
			<?php echo pt_overline( $a['overline'] ); ?>
			<h2 class="max-w-[30ch] font-display text-lead font-bold leading-[1.25] tracking-[-0.02em]"><?php echo pt_text( $a['title'] ); ?></h2>
		</div>
		<ul class="mt-8 grid grid-cols-2 gap-[3px] md:grid-cols-4">
			<?php
			foreach ( $a['items'] as $i => $r ) :
				$h = max( 16, min( 90, (int) ( $r['height'] ?? 0 ) ?: 36 ) );
				?>
				<li<?php echo pt_reveal( $i ); ?> class="grid aspect-[3/2] place-items-center bg-white px-6 ring-1 ring-inset ring-ink/10">
					<?php
					echo pt_img( $r['image'] ?? array(), 'w-auto max-w-full object-contain', array(
						'alt'   => $r['name'] ?? '',
						'sizes' => '320px',
						'style' => sprintf( ';height:clamp(%dpx, %.2Fvw, %dpx)', round( $h * .7 ), $h / 14.4, $h ),
					) );
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
