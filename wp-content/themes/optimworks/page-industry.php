<?php
/*
Template Name: Industry Detail
*/
/**
 * Industry detail — port of industries.$slug.tsx.
 *
 * @package OptimWorks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $post;
$ow_slug = ( $post instanceof WP_Post ) ? $post->post_name : '';
$ow_page = ow_get_industry( $ow_slug );

get_header();
ow_service_frame_start();

if ( ! $ow_page ) :
	?>
	<section class="pagehero">
		<div class="wrap">
			<?php
			echo ow_crumb( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				array(
					array( 'href' => '/', 'label' => 'Home' ),
					array( 'href' => '/industries', 'label' => 'Industries' ),
					array( 'label' => 'Not found' ),
				)
			);
			?>
			<h1>Industry not found</h1>
			<p class="lede">This industry page is not available. Browse the industries hub for current coverage.</p>
			<p style="margin-top: 24px;">
				<a class="btn btn-brand" href="<?php echo ow_home( '/industries' ); ?>">
					View industries <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</p>
		</div>
	</section>
	<?php
	ow_page_close();
	ow_service_frame_end();
	get_footer();
	return;
endif;

$ow_journeys_eyebrow = isset( $ow_page['journeysEyebrow'] ) ? $ow_page['journeysEyebrow'] : 'What we test';
$ow_journeys_title   = isset( $ow_page['journeysTitle'] ) ? $ow_page['journeysTitle'] : 'Critical journeys and industry risks.';
$ow_journeys_intro   = isset( $ow_page['journeysIntro'] ) ? $ow_page['journeysIntro'] : '';
$ow_breaks_title     = isset( $ow_page['breaksTitle'] ) ? $ow_page['breaksTitle'] : 'Key delivery risks';
$ow_who_title        = isset( $ow_page['whoTitle'] ) ? $ow_page['whoTitle'] : 'Who it is for';
$ow_principle_title  = isset( $ow_page['principleTitle'] ) ? $ow_page['principleTitle'] : '';
$ow_principle_lead   = isset( $ow_page['principleLead'] ) ? $ow_page['principleLead'] : 'Core quality assurance comes first.';
$ow_principle_steps  = isset( $ow_page['principleSteps'] ) ? $ow_page['principleSteps'] : array();
$ow_caps_eyebrow     = isset( $ow_page['capsEyebrow'] ) ? $ow_page['capsEyebrow'] : 'What you receive';
$ow_caps_title       = isset( $ow_page['capsTitle'] ) ? $ow_page['capsTitle'] : 'Clear outputs for an informed release decision.';
$ow_caps_intro       = isset( $ow_page['capsIntro'] ) ? $ow_page['capsIntro'] : '';
$ow_related_eyebrow  = isset( $ow_page['relatedEyebrow'] ) ? $ow_page['relatedEyebrow'] : 'Related services';
$ow_related_title    = isset( $ow_page['relatedTitle'] ) ? $ow_page['relatedTitle'] : 'Services selected for the risks in scope.';
$ow_related_intro    = isset( $ow_page['relatedIntro'] ) ? $ow_page['relatedIntro'] : '';
$ow_proof_title      = isset( $ow_page['proofTitle'] ) ? $ow_page['proofTitle'] : 'Decision ready evidence';
$ow_proof_text       = isset( $ow_page['proof'] ) ? $ow_page['proof'] : '';
$ow_faq_title        = isset( $ow_page['faqTitle'] ) ? $ow_page['faqTitle'] : 'Frequently Asked Questions';
$ow_hero_ctas        = isset( $ow_page['heroCtas'] ) ? $ow_page['heroCtas'] : array();
$ow_why_title        = isset( $ow_page['whyTitle'] ) ? $ow_page['whyTitle'] : '';
$ow_why_text         = isset( $ow_page['whyText'] ) ? $ow_page['whyText'] : array();
$ow_spotlight        = isset( $ow_page['spotlight'] ) ? $ow_page['spotlight'] : '';
$ow_faq              = isset( $ow_page['faq'] ) ? $ow_page['faq'] : array();
$ow_close_title      = isset( $ow_page['closeTitle'] ) ? $ow_page['closeTitle'] : '';
$ow_close_text       = isset( $ow_page['closeText'] ) ? $ow_page['closeText'] : '';
$ow_close_cta        = isset( $ow_page['closeCta'] ) ? $ow_page['closeCta'] : 'Start a Pilot Week';
$ow_close_href       = isset( $ow_page['closeHref'] ) ? $ow_page['closeHref'] : '/contact#pilot';
$ow_close_link       = isset( $ow_page['closeLink'] ) ? $ow_page['closeLink'] : '';
$ow_close_link_href  = isset( $ow_page['closeLinkHref'] ) ? $ow_page['closeLinkHref'] : '/contact#form';
?>
	<section class="pagehero pagehero--visual">
		<div class="wrap">
			<div class="pagehero-grid">
				<div>
					<?php
					echo ow_crumb( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						array(
							array( 'href' => '/', 'label' => 'Home' ),
							array( 'href' => '/industries', 'label' => 'Industries' ),
							array( 'label' => $ow_page['crumb'] ),
						)
					);
					?>
					<h1><?php echo esc_html( $ow_page['title'] ); ?></h1>
					<p class="lede"><?php echo esc_html( $ow_page['lede'] ); ?></p>
					<?php if ( ! empty( $ow_hero_ctas ) ) : ?>
						<div class="hero-ctas" style="margin-top: 28px;">
							<?php foreach ( $ow_hero_ctas as $cta ) : ?>
								<a href="<?php echo esc_url( ow_home( $cta['href'] ) ); ?>" class="<?php echo esc_attr( $cta['class'] ); ?>">
									<?php echo esc_html( $cta['label'] ); ?>
									<?php
									if ( false !== strpos( $cta['class'], 'btn-brand' ) ) {
										echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									}
									?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
				<figure class="pagehero-art">
					<?php ow_service_visual( ow_img( $ow_page['image'] ), $ow_page['imageAlt'] ); ?>
				</figure>
			</div>
		</div>
	</section>

	<?php if ( $ow_why_title ) : ?>
	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2><?php echo esc_html( $ow_why_title ); ?></h2>
				<?php foreach ( $ow_why_text as $para ) : ?>
					<p><?php echo esc_html( $para ); ?></p>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<span class="eyebrow"><?php echo esc_html( $ow_journeys_eyebrow ); ?></span>
				<h2><?php echo esc_html( $ow_journeys_title ); ?></h2>
				<?php if ( $ow_journeys_intro ) : ?>
					<p><?php echo esc_html( $ow_journeys_intro ); ?></p>
				<?php endif; ?>
			</div>
			<ul class="why stag reveal">
				<?php
				$ow_ji = 0;
				foreach ( $ow_page['journeys'] as $item ) :
					$ow_ji++;
					?>
					<li>
						<span class="n"><?php echo esc_html( str_pad( (string) $ow_ji, 2, '0', STR_PAD_LEFT ) ); ?></span>
						<h3><?php echo esc_html( $item['t'] ); ?></h3>
						<p><?php echo esc_html( $item['d'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<?php if ( $ow_spotlight ) : ?>
	<section class="band ind-canvas">
		<div class="wrap">
			<?php echo $ow_spotlight; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted theme content. ?>
		</div>
	</section>
	<?php endif; ?>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="split reveal">
				<div class="split-card">
					<h3><?php echo esc_html( $ow_breaks_title ); ?></h3>
					<p><?php echo esc_html( $ow_page['breaks'] ); ?></p>
				</div>
				<div class="split-card">
					<h3><?php echo esc_html( $ow_who_title ); ?></h3>
					<p><?php echo esc_html( $ow_page['who'] ); ?></p>
				</div>
			</div>
			<div class="principle reveal" style="margin-top: 36px;">
				<?php if ( $ow_principle_title ) : ?>
					<h2 style="margin-bottom: 12px;"><?php echo esc_html( $ow_principle_title ); ?></h2>
				<?php endif; ?>
				<p>
					<strong><?php echo esc_html( $ow_principle_lead ); ?></strong> <?php echo esc_html( $ow_page['principle'] ); ?>
				</p>
				<?php if ( ! empty( $ow_principle_steps ) ) : ?>
					<div class="caps" style="margin-top: 24px;">
						<?php foreach ( $ow_principle_steps as $step ) : ?>
							<div class="cap">
								<h3><?php echo esc_html( $step['t'] ); ?></h3>
								<p><?php echo esc_html( $step['d'] ); ?></p>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="sec-head reveal" style="margin-top: 48px;">
				<span class="eyebrow"><?php echo esc_html( $ow_caps_eyebrow ); ?></span>
				<h2><?php echo esc_html( $ow_caps_title ); ?></h2>
				<?php if ( $ow_caps_intro ) : ?>
					<p><?php echo esc_html( $ow_caps_intro ); ?></p>
				<?php endif; ?>
			</div>
			<div class="caps reveal">
				<?php foreach ( $ow_page['caps'] as $item ) : ?>
					<div class="cap">
						<h4><?php echo esc_html( $item['t'] ); ?></h4>
						<p><?php echo esc_html( $item['d'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<span class="eyebrow"><?php echo esc_html( $ow_related_eyebrow ); ?></span>
				<h2><?php echo esc_html( $ow_related_title ); ?></h2>
				<?php if ( $ow_related_intro ) : ?>
					<p><?php echo esc_html( $ow_related_intro ); ?></p>
				<?php endif; ?>
			</div>
			<div class="rel-grid reveal">
				<?php foreach ( $ow_page['related'] as $item ) : ?>
					<a class="relcard" href="<?php echo ow_home( $item['href'] ); ?>">
						<span><?php echo esc_html( $item['pillar'] ); ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
			<?php if ( $ow_proof_text ) : ?>
			<div class="callout reveal">
				<strong><?php echo esc_html( $ow_proof_title ); ?></strong>
				<p><?php echo esc_html( $ow_proof_text ); ?></p>
			</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $ow_faq ) ) : ?>
	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2><?php echo esc_html( $ow_faq_title ); ?></h2>
			</div>
			<?php ow_service_faq( $ow_faq ); ?>
		</div>
	</section>
	<?php endif; ?>

	<?php if ( $ow_close_title ) : ?>
	<section class="band band--alt2">
		<div class="wrap reveal">
			<div class="finale">
				<div>
					<h2><?php echo esc_html( $ow_close_title ); ?></h2>
					<p><?php echo esc_html( $ow_close_text ); ?></p>
				</div>
				<div style="display:flex;gap:12px;flex-wrap:wrap;">
					<a href="<?php echo esc_url( ow_home( $ow_close_href ) ); ?>" class="btn btn-brand">
						<?php echo esc_html( $ow_close_cta ); ?> <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<?php if ( $ow_close_link ) : ?>
						<a href="<?php echo esc_url( ow_home( $ow_close_link_href ) ); ?>" class="btn btn-ghost">
							<?php echo esc_html( $ow_close_link ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php else : ?>
		<?php ow_page_close(); ?>
	<?php endif; ?>
<?php
ow_service_frame_end();
get_footer();
