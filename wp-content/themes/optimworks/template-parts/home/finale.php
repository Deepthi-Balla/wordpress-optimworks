<?php
/**
 * Finale section — closing pilot CTA with lattice backdrop.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$ow_lattice = get_template_directory_uri() . '/assets/textures/texture-lattice.jpg';
?>
<section class="band band--alt2">
	<img class="latbg" src="<?php echo esc_url( $ow_lattice ); ?>" alt="" aria-hidden="true" loading="lazy" />
	<div class="wrap reveal">
		<div class="finale">
			<div>
				<h2>Try It on Your Own Codebase First</h2>
				<p>
					Send us your toughest untested corner, your most brittle automation, or your newest AI
					feature. One week, one experienced engineer, real deliverables. No contract, no
					commitment.
				</p>
			</div>
			<div class="hero-ctas">
				<a href="<?php echo esc_url( home_url( '/contact#pilot' ) ); ?>" class="btn btn-brand">
					Try Our Free Pilot Week <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-ghost">
					Schedule an Enterprise Audit
				</a>
			</div>
		</div>
	</div>
</section>
