<?php
defined( 'ABSPATH' ) || exit;
$pic = pt_hex( $a['image'], '', array( 'eager' => true, 'sizes' => '(min-width:1440px) 620px, (min-width:1024px) 45vw, (min-width:640px) 70vw, 100vw' ), 0, true );
?>
<section class="on-night relative overflow-hidden bg-night text-on-night">
	<div class="frame grid-12 items-center gap-y-12 py-[clamp(4rem,3rem+5vw,8rem)]">
		<div class="<?php echo $pic ? 'col-span-12 lg:col-span-7' : 'col-span-12 lg:col-span-9'; ?>">
			<div data-reveal><?php echo pt_overline( $a['overline'], true ); ?></div>
			<h1<?php echo pt_reveal( 1 ); ?> class="text-head text-on-night"><?php echo pt_text( $a['title'] ); ?></h1>
			<?php if ( $a['lead'] ) : ?>
				<p<?php echo pt_reveal( 2 ); ?> class="mt-7 max-w-[56ch] text-lead leading-[1.35] text-on-night-soft"><?php echo pt_text( $a['lead'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $pic ) : ?>
			<div class="col-span-12 sm:col-span-8 sm:col-start-3 lg:col-span-5 lg:col-start-8"><?php echo $pic; ?></div>
		<?php endif; ?>
	</div>
</section>
