<?php defined( 'ABSPATH' ) || exit; ?>
<section class="pt-person py-[var(--section)]">
	<div class="frame grid-12 items-start gap-y-12">
		<figure class="col-span-12 sm:col-span-7 lg:col-span-4" data-reveal>
			<?php echo pt_hex( $a['image'], '', array( 'sizes' => '(min-width:1440px) 460px, (min-width:1024px) 33vw, (min-width:640px) 58vw, 100vw' ) ); ?>
			<figcaption class="mt-6">
				<span class="block font-display text-lead font-bold tracking-[-0.02em]"><?php echo esc_html( $a['name'] ); ?></span>
				<span class="mt-1 block text-ink-soft"><?php echo esc_html( $a['role'] ); ?></span>
			</figcaption>
		</figure>
		<div class="col-span-12 space-y-6 lg:col-span-6 lg:col-start-6 lg:pt-4">
			<?php foreach ( pt_lines( $a['text'] ) as $i => $p ) : ?>
				<p<?php echo pt_reveal( $i + 1 ); ?> class="<?php echo $i ? 'max-w-[58ch] text-ink-soft' : 'font-display text-lead font-medium leading-[1.35] tracking-[-0.015em]'; ?>"><?php echo esc_html( $p ); ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>
