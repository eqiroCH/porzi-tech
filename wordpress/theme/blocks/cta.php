<?php defined( 'ABSPATH' ) || exit; ?>
<section class="on-night bg-night py-[var(--section)] text-on-night">
	<div class="frame grid-12 gap-y-10">
		<div class="col-span-12 xl:col-span-5" data-reveal>
			<h2 class="text-head text-on-night"><?php echo pt_text( $a['title'] ); ?></h2>
			<p class="mt-6 max-w-[40ch] text-on-night-soft"><?php echo pt_text( $a['text'] ); ?></p>
		</div>
		<div class="col-span-12 xl:col-span-7 xl:self-end"<?php echo pt_reveal( 1 ); ?>><?php echo pt_contact_actions( true ); ?></div>
	</div>
</section>
