<?php
/*
Template Name: Industries
*/
/**
 * Industries hub — port of industries.index.tsx.
 *
 * @package OptimWorks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_items = ow_industries_hub();

$ow_faq = array(
	array(
		'q' => 'Which industries do you test for?',
		'a' => 'We focus on financial services, healthcare, eCommerce and retail, supply chain, and education. We have also tested other regulated, real-time, and data-heavy systems.',
	),
	array(
		'q' => 'Why does industry knowledge matter in QA?',
		'a' => 'Each industry fails in its own way. A tester who knows the risks writes better cases and finds problems sooner.',
	),
	array(
		'q' => 'Can you test regulated systems?',
		'a' => 'Yes. We test controls, privacy, access, and integrations, and we give you written evidence. Your team keeps the compliance and release decisions.',
	),
	array(
		'q' => 'How do you test for peak trading periods?',
		'a' => 'We model the traffic you expect, run load and stress tests against agreed limits, and show where the system slows down. You get a clear readiness recommendation.',
	),
	array(
		'q' => 'What if our industry is not on the list?',
		'a' => 'Tell us what you ship. We have tested systems outside these five sectors, and we will say plainly whether we can help.',
	),
	array(
		'q' => 'How does the Pilot Week work for my industry?',
		'a' => 'One experienced engineer works on one agreed part of your system. You get a written summary of what was tested and found. There is no contract.',
	),
);

get_header();
ow_service_frame_start();
?>
	<section class="pagehero">
		<div class="wrap">
			<?php
			echo ow_crumb( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				array(
					array( 'href' => '/', 'label' => 'Home' ),
					array( 'label' => 'Industries' ),
				)
			);
			?>
			<h1>Industry-Specific QA Testing Services Shaped Around Industry Risk</h1>
			<p class="lede">
				Optimworks provides industry-specific QA testing services for financial services, healthcare, retail, supply chain, and education. We test the journeys that your customers, staff, and regulators depend on. Our engineers already know how these systems fail. That means faster, sharper testing and fewer surprises at release.
			</p>
			<div class="hero-ctas" style="margin-top: 28px;">
				<a href="<?php echo esc_url( ow_home( '/contact#pilot' ) ); ?>" class="btn btn-brand">
					Start a Pilot Week <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="<?php echo esc_url( ow_home( '/contact#form' ) ); ?>" class="btn btn-ghost">
					Talk to an engineer
				</a>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2>Why Domain-Specific QA Testing Matters</h2>
				<p>Domain-specific QA testing starts from the risks of your industry. A payment error, a wrong patient record, and a failed checkout are not the same problem. Each needs its own test plan. Knowing the domain is half of good testing.</p>
			</div>
			<div class="fr-callout reveal">
				<div style="overflow-x:auto;width:100%;">
					<table class="compare">
						<thead>
							<tr>
								<th>Industry</th>
								<th>The path we protect</th>
								<th>What can go wrong</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>Financial services</td>
								<td>The money path</td>
								<td>Wrong payments, broken controls</td>
							</tr>
							<tr>
								<td>Healthcare</td>
								<td>The care path</td>
								<td>Wrong records, privacy gaps</td>
							</tr>
							<tr>
								<td>eCommerce and retail</td>
								<td>The checkout path</td>
								<td>Lost orders on peak days</td>
							</tr>
							<tr>
								<td>Supply chain</td>
								<td>The logistics path</td>
								<td>Orders and stock that do not match</td>
							</tr>
							<tr>
								<td>Education</td>
								<td>The learning path</td>
								<td>Locked-out users, broken assessments</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="ind-grid reveal">
				<?php foreach ( $ow_items as $item ) : ?>
					<a class="indcard" href="<?php echo ow_home( $item['href'] ); ?>">
						<?php ow_service_visual( ow_img( $item['image'] ), $item['imageAlt'], true ); ?>
						<span class="snum"><?php echo esc_html( $item['n'] ); ?></span>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="fr-callout reveal">
				<div>
					<h2>Financial Services Software Testing</h2>
					<p>Our financial services software testing covers payments, portfolios, reporting, and integrations. We test against financial controls, operational risk, and what your customers expect. In this sector, a defect can become a regulatory event.</p>
					<h3>Banking and Fintech QA Testing</h3>
					<p>Our banking and fintech QA testing follows money from start to finish. We check payments, wealth platforms, and trading flows, and the controls around them.</p>
					<h3>What we look for</h3>
					<p>We look for wrong amounts, missed controls, weak access rules, and failed handoffs between systems.</p>
					<h3>Where it helps</h3>
					<p>Release checks, regression runs, and new integrations.</p>
				</div>
			</div>
			<div class="fr-callout reveal">
				<div>
					<h2>Healthcare Software Testing Services</h2>
					<p>Our healthcare software testing services cover health records, telehealth, and patient services. We test for accuracy, privacy, accessibility, and reliable integration. Clinical and e-prescribing systems need extra care because mistakes affect patients.</p>
					<h3>What we look for</h3>
					<p>We look for wrong or missing data, access that is too open, and links between systems that fail without notice.</p>
					<h3>Where it helps</h3>
					<p>Record systems, telehealth, e-prescribing, and patient portals.</p>
				</div>
			</div>
			<div class="fr-callout reveal">
				<div>
					<h2>eCommerce Testing Services</h2>
					<p>Our eCommerce testing services follow the shopper from catalog to checkout. We test the catalog, cart, checkout, promotions, and fulfillment on everyday releases and in busy trading periods.</p>
					<h3>Retail Checkout and Peak Load Testing</h3>
					<p>Retail checkout and peak load testing proves that your site holds up on your busiest day. We model the traffic, run the load, and show you where it slows down. See our <a href="<?php echo esc_url( ow_home( '/services/performance-load-testing' ) ); ?>">Performance Testing</a> service for more.</p>
					<h3>What we look for</h3>
					<p>We look for broken promotions, cart errors, payment failures, and slow pages at peak.</p>
					<h3>Where it helps</h3>
					<p>Seasonal sales, new campaigns, and platform upgrades.</p>
				</div>
			</div>
			<div class="fr-callout reveal">
				<div>
					<h2>Supply Chain Software Testing</h2>
					<p>Our supply chain software testing covers orders, inventory, warehouse workflows, and partner integrations. These systems were rarely built to work together. We test the points where they meet.</p>
					<h3>What we look for</h3>
					<p>We look for orders that do not match stock, lost messages between partners, and warehouse steps that stall.</p>
					<h3>Where it helps</h3>
					<p>Warehouse systems, EDI links, and order management.</p>
				</div>
			</div>
			<div class="fr-callout reveal">
				<div>
					<h2>Education Software Testing Services</h2>
					<p>Our education software testing services cover enrolment, learning content, assessments, and access. We test that your platform stays dependable for many users, across institutions and regions. We also check accessibility, so every learner can take part.</p>
					<h3>What we look for</h3>
					<p>We look for login and access problems, assessment errors, slow pages at peak times, and gaps in accessibility.</p>
					<h3>Where it helps</h3>
					<p>Learning platforms, alumni networks, and exam periods.</p>
				</div>
			</div>
			<div class="fr-callout reveal">
				<div>
					<h2>QA Services for Regulated Industries</h2>
					<p>Our QA services for regulated industries focus on evidence. Regulated teams need to show what was tested, what passed, and what risk remains. We give you written scope, reproducible results, and a named recommendation. Your owners keep the release and compliance decisions.</p>
					<p>This covers financial services and healthcare most often. It also covers other regulated, real-time, and data-heavy systems.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2>The Services We Use in Every Industry</h2>
				<p>We pick from the same core services in every sector. We combine them to fit your risk.</p>
			</div>
			<div class="caps reveal">
				<div class="cap">
					<h3>Functional and regression testing</h3>
					<p>Journeys, rules, and permissions are rechecked on every release.</p>
				</div>
				<div class="cap">
					<h3>Test automation</h3>
					<p>Stable journeys automated in your pipeline.</p>
				</div>
				<div class="cap">
					<h3>Performance and API testing</h3>
					<p>Load, stress, and integration checks for busy and connected systems.</p>
				</div>
				<div class="cap">
					<h3>Security and accessibility testing</h3>
					<p>Scoped security checks and access checks against a named standard.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2>How to Start: A Free Pilot Week</h2>
				<p>One week on your systems. No invoice.</p>
			</div>
			<div class="caps reveal">
				<div class="cap">
					<h3>What you get</h3>
					<p>One experienced engineer does real test work in your tools. You get a written summary at the end, and you keep the work either way.</p>
				</div>
				<div class="cap">
					<h3>After the pilot</h3>
					<p>Choose an embedded team, a managed quality function, or stop. The choice is yours.</p>
				</div>
			</div>
		</div>
	</section>

	<section class="band ind-canvas">
		<div class="wrap">
			<div class="sec-head reveal">
				<h2>Frequently Asked Questions</h2>
			</div>
			<?php ow_service_faq( $ow_faq ); ?>
		</div>
	</section>

	<section class="band band--alt2">
		<div class="wrap reveal">
			<div class="finale">
				<div>
					<h2>Start a Pilot Week</h2>
					<p>
						One week on your systems. No invoice. One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.
					</p>
				</div>
				<div style="display:flex;gap:12px;flex-wrap:wrap;">
					<a href="<?php echo esc_url( ow_home( '/contact#pilot' ) ); ?>" class="btn btn-brand">
						Start a Pilot Week <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
					<a href="<?php echo esc_url( ow_home( '/contact#form' ) ); ?>" class="btn btn-ghost">
						Talk to an engineer
					</a>
				</div>
			</div>
		</div>
	</section>
<?php
ow_service_frame_end();
get_footer();
