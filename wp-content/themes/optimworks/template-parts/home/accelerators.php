<?php
/**
 * Accelerators section — theTestRo and TestsBuddi.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="band" id="accelerators">
	<div class="wrap">
		<div class="sec-head reveal">
			<span class="eyebrow">AI Accelerators</span>
			<h2>Our In-House AI Accelerators</h2>
			<p>We built both tools ourselves and use them on every engagement. They are not licensed or white-labeled.</p>
		</div>
		<div class="accel stag reveal">
			<a class="acard" href="<?php echo esc_url( home_url( '/thetestro' ) ); ?>">
				<div class="atop">
					<div class="aico">
						<svg aria-hidden="true"><use href="#i-gear"></use></svg>
					</div>
					<span class="atag">Self-healing test automation</span>
				</div>
				<h3>theTestRo: Self-Healing Test Automation</h3>
				<p>
					No-code automation that adapts as your app changes. Execution is deterministic and
					rules-based, so you can audit exactly what happened when a test fails.
				</p>
				<div class="ameta">
					<span><b>No-code</b> setup</span>
					<span><b>Deterministic</b> execution</span>
				</div>
			</a>
			<a class="acard" href="<?php echo esc_url( home_url( '/testsbuddi' ) ); ?>">
				<div class="atop">
					<div class="aico">
						<svg aria-hidden="true"><use href="#i-bot"></use></svg>
					</div>
					<span class="atag">Governed QA platform</span>
				</div>
				<h3>TestsBuddi: Governed QA Platform</h3>
				<p>
					It drafts test cases from Jira, designs, and the suite you already have. A person still
					approves every draft. Plans, runs, and the release signal live in one system.
				</p>
				<div class="ameta">
					<span><b>Knowledge-backed</b> drafts</span>
					<span><b>Human-reviewed</b> output</span>
				</div>
			</a>
		</div>
	</div>
</section>
