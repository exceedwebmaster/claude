<?php
/**
 * Figma components as shortcodes, placed in Cornerstone with the Shortcode / Raw Content element.
 * One function per Figma frame named Section/<Name>. Attributes = Figma layers prefixed "@".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Figma: Section/Hero
 * Usage: [ex_hero eyebrow="New" title="Headline" text="Supporting copy" cta_label="Shop now" cta_url="/shop" image="https://..." image_alt="..."]
 */
function ex_hero_shortcode( $atts ) {
	$a = shortcode_atts(
		array(
			'eyebrow'   => '',
			'title'     => 'Your headline here',
			'text'      => '',
			'cta_label' => '',
			'cta_url'   => '#',
			'image'     => '',
			'image_alt' => '',
		),
		$atts,
		'ex_hero'
	);

	ob_start();
	?>
	<section class="ex-hero">
		<div class="ex-container ex-hero__inner">
			<div class="ex-hero__content">
				<?php if ( $a['eyebrow'] ) : ?>
					<p class="ex-hero__eyebrow"><?php echo esc_html( $a['eyebrow'] ); ?></p>
				<?php endif; ?>
				<h1 class="ex-hero__title"><?php echo esc_html( $a['title'] ); ?></h1>
				<?php if ( $a['text'] ) : ?>
					<p class="ex-hero__text"><?php echo esc_html( $a['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( $a['cta_label'] ) : ?>
					<a class="ex-button" href="<?php echo esc_url( $a['cta_url'] ); ?>"><?php echo esc_html( $a['cta_label'] ); ?></a>
				<?php endif; ?>
			</div>
			<?php if ( $a['image'] ) : ?>
				<div class="ex-hero__media">
					<img src="<?php echo esc_url( $a['image'] ); ?>" alt="<?php echo esc_attr( $a['image_alt'] ); ?>">
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ex_hero', 'ex_hero_shortcode' );
