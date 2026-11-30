<?php
/**
 * About section — who we are, office, IOR pillars, trust badges.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$ow_office = get_template_directory_uri() . '/assets/images/office.jpg';
?>
<section class="band band--alt" id="about">
	<div class="wrap about">
		<div class="reveal">
			<span class="eyebrow">Who we are</span>
			<h2 style="margin-bottom: 18px">About Optimworks: Quality Engineering, Accountable End to End</h2>
			<p class="lede">
				Quality engineering, accountable end to end. For seven years, we have helped engineering
				teams move from AI experiments to AI testing practices they can sign off on. We are one
				partner across your core platforms, data pipelines, and customer-facing AI features. Our
				headquarters is at Capital Park, Madhapur, Hyderabad.
			</p>
			<div class="principle">
				<p>
					<strong>Innovative, Optimized and Reliable (IOR)</strong> — IOR stands for what we aim
					to be.
				</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="learn">
				Learn more about us <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
			</a>
		</div>
		<div class="reveal">
			<a
				class="office-frame"
				href="https://www.google.com/maps/search/?api=1&amp;query=<?php echo rawurlencode( "1st Floor, Jain Sadguru Image's Capital Park, Unit-106B, Madhapur, Hyderabad, Telangana 500081, India" ); ?>"
				target="_blank"
				rel="noopener noreferrer"
				aria-label="Open Capital Park, Madhapur, Hyderabad in Google Maps"
			>
				<img
					src="<?php echo esc_url( $ow_office ); ?>"
					alt=""
					aria-hidden="true"
					loading="lazy"
				/>
				<div class="office-tag">
					<span class="eyebrow">Headquarters</span>
					<p>Capital Park, Madhapur, Hyderabad</p>
				</div>
			</a>
			<div class="ior-compact">
				<div class="ior-pill">
					<span class="iorL">I</span>
					<div>
						<b>Innovative</b>
						<p>AI-native services and deterministic tools.</p>
					</div>
				</div>
				<div class="ior-pill">
					<span class="iorL">O</span>
					<div>
						<b>Optimized</b>
						<p>Risk-based coverage that lands where defects actually escape.</p>
					</div>
				</div>
				<div class="ior-pill">
					<span class="iorL">R</span>
					<div>
						<b>Reliable</b>
						<p>
							Engineer sign-off behind every release, not just a green pass rate.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="wrap" style="margin-top: 52px">
		<div class="badges stag reveal">
			<div class="badge">
				<div class="bmark" style="background: #EE3B24">C</div>
				<div>
					<b>4.5/5</b>
					<div class="stars">★★★★★</div>
					<span>Clutch</span>
				</div>
			</div>
			<div class="badge">
				<div class="bmark" style="background: #4285F4">G</div>
				<div>
					<b>4.8/5</b>
					<div class="stars">★★★★★</div>
					<span>Google Reviews</span>
				</div>
			</div>
			<div class="badge">
				<div class="bmark" style="background: #0CAA41">g</div>
				<div>
					<b>4.6/5</b>
					<div class="stars">★★★★★</div>
					<span>Glassdoor</span>
				</div>
			</div>
			<div class="badge">
				<div class="bmark" style="background: var(--slate)">
					<svg
						style="width: 18px; height: 18px; stroke: #fff; fill: none; stroke-width: 1.8"
						aria-hidden="true"
					>
						<use href="#i-shield"></use>
					</svg>
				</div>
				<div>
					<b>ISTQB</b>
					<span>Certified Engineers</span>
				</div>
			</div>
		</div>
	</div>
</section>
