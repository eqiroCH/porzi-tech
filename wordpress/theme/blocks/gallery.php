<?php
defined( 'ABSPATH' ) || exit;
if ( ! $a['items'] ) {
	return;
}
$size = array(
	'half'  => 'aspect-[4/3] md:aspect-auto md:col-span-6 md:row-span-2',
	'third' => 'aspect-[3/4] md:aspect-auto md:col-span-4 md:row-span-2',
);
?>
<section class="on-night bg-night py-[var(--section)] text-on-night">
	<div class="frame">
		<div data-reveal><?php echo pt_overline( $a['overline'], true ); ?></div>
		<ul class="mt-4 grid gap-[3px] md:auto-rows-[clamp(15rem,8rem+15vw,27rem)] md:grid-cols-12">
			<?php foreach ( $a['items'] as $i => $it ) : ?>
				<li<?php echo pt_reveal( $i ); ?> class="tile group relative overflow-hidden bg-night-2 <?php echo $size[ $it['size'] ?? '' ] ?? $size['third']; ?>">
					<?php
					echo pt_clip( $it['clip'] ?? array(), 'absolute inset-0 h-full w-full object-cover' )
						?: pt_img( $it['image'] ?? array(), 'absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-[var(--ease-out)] group-hover:scale-[1.03]', array( 'sizes' => '(min-width:1440px) 1050px, (min-width:768px) 75vw, 115vw' ) );
					?>
					<?php if ( ! empty( $it['caption'] ) ) : ?>
						<p class="absolute inset-x-0 bottom-0 flex items-baseline gap-2.5 bg-gradient-to-t from-night/90 via-night/55 to-transparent px-5 pb-4 pt-14 font-display text-small font-medium text-on-night md:px-6 md:pb-5"><span class="hex-dot text-accent-pale" aria-hidden="true"></span><?php echo esc_html( $it['caption'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
