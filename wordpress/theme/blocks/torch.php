<?php
defined( 'ABSPATH' ) || exit;
$ruler = function ( array $marks, string $place, bool $across ) {
	echo '<div class="absolute flex ' . $place . '" aria-hidden="true">';
	foreach ( $marks as $m ) {
		echo '<span class="grid flex-1 place-items-center font-display text-[0.6rem] font-medium leading-none text-ink-soft ' . ( $across ? 'border-r border-ink/25 last:border-r-0' : 'border-b border-ink/25 last:border-b-0' ) . '">' . $m . '</span>';
	}
	echo '</div>';
};
$step = function ( int $n ) use ( $a ) {
	?>
	<figcaption class="mt-6 border-t-2 border-ink pt-5">
		<span class="font-display text-small font-bold tabular-nums text-accent-strong">0<?php echo $n; ?></span>
		<span class="mt-2 block font-display text-lead font-bold tracking-[-0.02em]"><?php echo pt_text( $a[ "title$n" ] ); ?></span>
		<span class="mt-3 block max-w-[46ch] text-ink-soft"><?php echo pt_text( $a[ "text$n" ] ); ?></span>
	</figcaption>
	<?php
};
$cols = range( 1, 8 );
$rows = range( 'A', 'D' );
?>
<section class="bg-paper-2 py-[var(--section)]">
	<div class="frame">
		<div class="grid-12 gap-y-6">
			<div class="col-span-12 lg:col-span-6" data-reveal>
				<?php echo pt_overline( $a['overline'] ); ?>
				<h2 class="text-head"><?php echo pt_text( $a['title'] ); ?></h2>
			</div>
			<p class="col-span-12 max-w-[48ch] text-ink-soft lg:col-span-5 lg:col-start-8 lg:self-end"<?php echo pt_reveal( 1 ); ?>><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<figure class="mt-[clamp(3rem,2rem+4vw,6rem)] grid-12 items-end gap-y-2" data-reveal>
			<div class="col-span-12 lg:col-span-8">
				<div class="sheet relative border border-ink/70 bg-white text-ink shadow-[0_30px_60px_-30px_rgba(15,29,30,0.35)]">
					<?php
					$ruler( $cols, 'inset-x-[var(--sheet-m)] top-0 h-[var(--sheet-m)] flex-row', true );
					$ruler( $cols, 'inset-x-[var(--sheet-m)] bottom-0 h-[var(--sheet-m)] flex-row', true );
					$ruler( $rows, 'inset-y-[var(--sheet-m)] left-0 w-[var(--sheet-m)] flex-col', false );
					$ruler( $rows, 'inset-y-[var(--sheet-m)] right-0 w-[var(--sheet-m)] flex-col', false );
					?>
					<div class="relative m-[var(--sheet-m)] border border-ink/80">
						<div class="plot relative px-[4%] pb-[6%] pt-[6%] sm:pb-[clamp(4.5rem,3rem+5vw,6.5rem)]"><?php echo pt_img( $a['drawing'], 'relative block h-auto w-full', array( 'sizes' => '(min-width:1440px) 850px, (min-width:1024px) 60vw, 92vw' ) ); ?></div>
						<dl class="grid grid-cols-[1fr_1.7fr] border-t border-ink/80 bg-white text-left sm:absolute sm:bottom-0 sm:right-0 sm:w-[min(100%,27rem)] sm:border-l">
							<div class="border-b border-r border-ink/40 px-2.5 py-1.5">
								<dt class="text-[0.6rem] italic leading-tight text-ink-soft"><?php echo esc_html( $a['companyLabel'] ); ?></dt>
								<dd class="font-display text-small font-bold leading-tight tracking-[-0.01em]"><?php echo esc_html( $a['company'] ); ?></dd>
							</div>
							<div class="border-b border-ink/40 px-2.5 py-1.5">
								<dt class="text-[0.6rem] italic leading-tight text-ink-soft"><?php echo esc_html( $a['nameLabel'] ); ?></dt>
								<dd class="font-display text-[clamp(0.8rem,0.7rem+0.45vw,1.05rem)] font-bold leading-tight tracking-[-0.015em]"><?php echo esc_html( $a['name'] ); ?></dd>
							</div>
							<div class="border-r border-ink/40 px-2.5 py-1.5 font-display text-[0.65rem] font-medium leading-tight text-ink-soft"><?php echo esc_html( $a['view'] ); ?></div>
							<div class="px-2.5 py-1.5 font-display text-[0.65rem] font-medium leading-tight text-accent-strong"><?php echo esc_html( $a['note'] ); ?></div>
						</dl>
					</div>
				</div>
			</div>
			<div class="col-span-12 lg:col-span-4"><?php $step( 1 ); ?></div>
		</figure>
		<div class="mt-[clamp(3rem,2rem+3vw,5rem)] grid-12 gap-y-14">
			<?php foreach ( array( 2, 3 ) as $n ) : ?>
				<figure class="col-span-12 md:col-span-6"<?php echo pt_reveal( $n - 2 ); ?>>
					<div class="relative aspect-[16/10] overflow-hidden bg-paper"><div data-shutter class="h-full w-full"><?php echo pt_img( $a[ "image$n" ], 'h-full w-full object-cover', array( 'sizes' => '(min-width:1440px) 680px, (min-width:768px) 48vw, 100vw' ) ); ?></div></div>
					<?php $step( $n ); ?>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
