<?php
/*
Template Name: Services
*/
/**
 * Services hub page template.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_logos_uri = get_template_directory_uri() . '/assets/logos';

$ow_client_logos = array(
	array( 'file' => 't-rowe-price.png', 'name' => 'T. Rowe Price' ),
	array( 'file' => 'drfirst.png', 'name' => 'DrFirst' ),
	array( 'file' => 'finfolio.png', 'name' => 'Finfolio' ),
	array( 'file' => 'graduway.png', 'name' => 'Graduway' ),
	array( 'file' => 'commoncents.png', 'name' => 'Commoncents' ),
	array( 'file' => 'sonra.png', 'name' => 'Sonra' ),
	array( 'file' => 'microcom.png', 'name' => 'Microcom' ),
	array( 'file' => 'feedier.png', 'name' => 'Feedier' ),
	array( 'file' => 'workspace2go.png', 'name' => 'Workspace2go' ),
	array( 'file' => 'alteatec.png', 'name' => 'Alteatec' ),
	array( 'file' => 'kbs.png', 'name' => 'KBS' ),
	array( 'file' => 'testmart.png', 'name' => 'Testmart' ),
	array( 'file' => 'finlink.png', 'name' => 'Finlink' ),
);

get_header();
?>
<main>
	<!-- HERO -->
	<section class="pagehero">
		<div class="wrap">
			<nav class="crumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<span>Services</span>
			</nav>
			<h1>QA Testing Services for Complex Products, Releases &amp; AI Systems</h1>
			<p class="lede">
				Optimworks offers six QA practices that cover core software, APIs, performance,
				application security, data, and AI systems. Each engagement has a clear scope,
				practical deliverables, and an accountable QA owner.
			</p>
			<p class="lede" style="margin-top: 14px;">
				Our AI-powered QA testing services speed up the work. Experienced engineers review
				the results and own every release recommendation.
			</p>
			<div class="hero-ctas" style="margin-top: 28px;">
				<a href="<?php echo esc_url( home_url( '/services/ai-qa-readiness-assessment' ) ); ?>" class="btn btn-brand">
					Start with a readiness assessment <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
				<a href="<?php echo esc_url( home_url( '/contact#pilot' ) ); ?>" class="btn btn-ghost">
					Try Our Free Pilot Week
				</a>
			</div>
		</div>
	</section>

	<!-- PILLAR QUICK NAV -->
	<div class="wrap">
		<nav class="pillar-nav" aria-label="Jump to a service pillar">
			<a href="#ai-powered-qa">AI-Powered QA</a>
			<a href="#testing-ai-applications">Testing AI Applications</a>
			<a href="#core-qa-services">Core QA Services</a>
			<a href="#data-ai-testing">Data and AI Testing</a>
			<a href="#specialized-testing">Specialist Testing</a>
			<a href="#advisory-services">Advisory Services</a>
		</nav>
	</div>

	<!-- 01 · AI-POWERED QA -->
	<section class="pillar" id="ai-powered-qa">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">01</div>
					<h2>AI-Powered QA Testing Services</h2>
					<p>
						We use AI to support test design, prioritization, and maintenance. Engineers review
						coverage and keep responsibility for release recommendations. Our in-house tools,
						TestsBuddi and theTestRo, power this practice.
					</p>
				</div>
				<span class="pillar-powered">
					Powered by <b>TestsBuddi</b> &amp; <b>theTestRo</b>
				</span>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/ai-assisted-test-case-generation' ) ); ?>">
					<h3>AI-Assisted Test Case Generation</h3>
					<p>
						We draft test cases from Jira, requirements, and your existing coverage. A QA
						engineer reviews and approves every case before use.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/ai-assisted-test-automation' ) ); ?>">
					<h3>AI-Assisted Test Automation</h3>
					<p>
						Automated checks stay up to date when interfaces change. Repair rules are
						deterministic, and each proposed update leaves a record you can review.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/predictive-risk-defect-intelligence' ) ); ?>">
					<h3>Predictive Risk and Defect Intelligence</h3>
					<p>
						We use product and delivery context to point testing at the areas with the
						greatest business and technical risk.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/visual-ai-ui-regression-testing' ) ); ?>">
					<h3>Visual AI and UI Regression Testing</h3>
					<p>
						We compare agreed screens with approved baselines and report meaningful visual
						changes for review.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/test-impact-analysis' ) ); ?>">
					<h3>Test Impact Analysis</h3>
					<p>
						We map code changes to the tests that matter. Feedback cycles get shorter, and
						deferred coverage stays visible.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/chaos-resilience-engineering' ) ); ?>">
					<h3>Chaos and Resilience Engineering</h3>
					<p>
						We introduce agreed faults in controlled environments to assess recovery,
						resilience, and operational response.
					</p>
				</a>
			</div>
		</div>
	</section>

	<!-- 02 · TESTING AI APPLICATIONS -->
	<section class="pillar" id="testing-ai-applications">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">02</div>
					<h2>Testing AI Applications</h2>
					<p>
						We assess AI and LLM features, and AI-written code, before release. Expectations
						are defined up front. Evidence is repeatable and reviewed by a person.
					</p>
				</div>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/genai-llm-application-testing' ) ); ?>">
					<h3>GenAI and LLM Application Testing Services</h3>
					<p>
						Our GenAI and LLM application testing services check output accuracy, grounding,
						consistency, and safety. Your product and engineering teams get test records they
						can review.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/ai-agent-testing' ) ); ?>">
					<h3>AI Agent Testing Services</h3>
					<p>
						Our AI agent testing services cover multi-step behavior, including tool access and
						task completion. We also test loops, stopping conditions, and escalation.
					</p>
				</a>
				<a class="svcitem new" href="<?php echo esc_url( home_url( '/services/ai-generated-code-validation' ) ); ?>">
					<span class="new-tag">Added</span>
					<h3>AI-Generated Code Validation Services</h3>
					<p>
						Our AI-generated code validation services give independent review of AI-written
						diffs. We check correctness, edge cases, and security before the code merges.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/prompt-hallucination-testing' ) ); ?>">
					<h3>Prompt and Hallucination Testing</h3>
					<p>
						We use structured and adversarial prompts to find unsupported, unsafe, or
						inconsistent responses.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/conversational-ai-testing' ) ); ?>">
					<h3>Conversational AI Testing</h3>
					<p>
						We test chat and voice journeys across intents, multi-turn conversations, and
						handoff to a person.
					</p>
				</a>
			</div>
		</div>
	</section>

	<!-- 03 · CORE QA SERVICES -->
	<section class="pillar" id="core-qa-services">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">03</div>
					<h2>Core QA Services</h2>
					<p>
						This practice covers the functional, automation, mobile, API, performance,
						security, accessibility, and continuous testing that day-to-day delivery depends
						on.
					</p>
				</div>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/functional-regression-testing' ) ); ?>">
					<h3>Functional and Regression Testing</h3>
					<p>
						We validate journeys, business rules, permissions, and regression risk. You get
						traceable evidence for the release decision.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/test-automation-services' ) ); ?>">
					<h3>Test Automation Services for CI/CD</h3>
					<p>
						Our test automation services for CI/CD build maintainable frameworks and suites
						in your own repository. Documentation and ownership are clear from day one.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/api-testing-services' ) ); ?>">
					<h3>API and Performance Testing Services</h3>
					<p>
						Our API and performance testing services check contracts, authentication, negative
						paths, and integrations at service boundaries. We also model expected demand and
						run load, stress, and soak tests against agreed thresholds.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/performance-load-testing' ) ); ?>">
					<h3>Performance Testing</h3>
					<p>
						We model expected demand and run load, stress, and soak tests against agreed
						thresholds.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/security-penetration-testing' ) ); ?>">
					<h3>Application Security Testing Services</h3>
					<p>
						Our application security testing services cover agreed surfaces. Findings are
						reproducible, and remediation priorities are clear.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/mobile-app-testing' ) ); ?>">
					<h3>Mobile App Testing</h3>
					<p>
						We test iOS and Android journeys across an agreed device, OS, and network matrix.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/accessibility-testing' ) ); ?>">
					<h3>Accessibility Testing (WCAG/ADA)</h3>
					<p>
						We assess agreed journeys with keyboard, screen reader, and contrast checks
						against a named WCAG level.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/agile-continuous-testing' ) ); ?>">
					<h3>Agile and Continuous Testing</h3>
					<p>
						We place risk-based testing inside the sprint. Evidence lives in your delivery
						tools, and you get a clear recommendation at the release gate.
					</p>
				</a>
			</div>
		</div>
	</section>

	<!-- 04 · DATA & AI TESTING -->
	<section class="pillar" id="data-ai-testing">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">04</div>
					<h2>Data and AI Testing</h2>
					<p>
						We test data pipelines, model inputs, and data controls. This helps you see data
						quality and its impact on system behavior.
					</p>
				</div>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/etl-data-pipeline-testing' ) ); ?>">
					<h3>ETL and Data Pipeline Testing Services</h3>
					<p>
						Our ETL and data pipeline testing services validate batch and streaming data from
						source to target. We verify each transformation step and confirm the final target
						is fully reconciled.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/ai-model-data-quality-testing' ) ); ?>">
					<h3>AI Model and Data Quality Testing</h3>
					<p>
						We assess training and inference data for quality, leakage, drift, and documented
						coverage gaps.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/test-data-management' ) ); ?>">
					<h3>Test Data Management</h3>
					<p>
						We prepare masked, synthetic, and subset data for realistic testing. Unnecessary
						production information stays out.
					</p>
				</a>
			</div>
		</div>
	</section>

	<!-- 05 · SPECIALIZED TESTING -->
	<section class="pillar" id="specialized-testing">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">05</div>
					<h2>Specialist Testing</h2>
					<p>
						Some products need more than a standard web test plan. We cover real-time
						communications, connected devices and smart contracts.
					</p>
				</div>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/realtime-communication-testing' ) ); ?>">
					<h3>Real-Time Communication Testing</h3>
					<p>
						We test voice, video, and messaging under packet loss, jitter, NAT, and network
						handoff, with usable diagnostic evidence.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/iot-device-testing' ) ); ?>">
					<h3>IoT Device Testing</h3>
					<p>
						We test firmware, connectivity, power, cloud services and mobile apps as one
						connected product.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/blockchain-smart-contract-testing' ) ); ?>">
					<h3>Blockchain and Smart Contract Testing</h3>
					<p>
						We review invariants, permissions, and agreed failure conditions before smart
						contract changes go live.
					</p>
				</a>
			</div>
		</div>
	</section>

	<!-- 06 · ADVISORY SERVICES -->
	<section class="pillar" id="advisory-services" style="border-bottom: none;">
		<div class="wrap">
			<div class="pillar-head reveal">
				<div>
					<div class="pillar-num">06</div>
					<h2>Advisory Services</h2>
					<p>
						We give practical advice on QA maturity, responsible use of AI, and automation
						practices your team can run itself.
					</p>
				</div>
			</div>
			<div class="svc-grid stag reveal">
				<a class="svcitem new" href="<?php echo esc_url( home_url( '/services/ai-qa-readiness-assessment' ) ); ?>">
					<span class="new-tag">Added</span>
					<h3>AI QA Readiness Assessment</h3>
					<p>
						Our AI QA readiness assessment is a fixed-scope review of your delivery process.
						It shows where AI can support QA work and where human review is still needed.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/qa-strategy-advisory' ) ); ?>">
					<h3>QA Strategy Advisory</h3>
					<p>
						We define how testing fits your delivery lifecycle, including roles, controls,
						priorities, and an operating model leaders can fund.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/ai-testing-strategy-consulting' ) ); ?>">
					<h3>AI Testing Strategy and Consulting</h3>
					<p>
						We plan how to use AI in QA, and how to test AI products, with defined priorities,
						controls, and ownership.
					</p>
				</a>
				<a class="svcitem" href="<?php echo esc_url( home_url( '/services/test-automation-coe-setup' ) ); ?>">
					<h3>Test Automation CoE Setup</h3>
					<p>
						We set up the standards, pipelines, working practices, and internal ownership for
						a sustainable automation capability.
					</p>
				</a>
			</div>
			<div class="pillar-cta reveal">
				<a href="<?php echo esc_url( home_url( '/services/ai-qa-readiness-assessment' ) ); ?>">
					Start with a readiness assessment <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
		</div>
	</section>

	<!-- TOOLS & APPROACH -->
	<section class="band band--alt" id="stack-strip">
		<div class="wrap">
			<div class="sec-head reveal">
				<span class="eyebrow">Delivery model</span>
				<h2>Our Delivery Model: A Practical Way to Run QA</h2>
				<p>These are the processes, controls, and tools we use on every engagement.</p>
			</div>
			<div class="caps reveal">
				<div class="cap">
					<h3>Understand</h3>
					<p>We start with your stories, risks, and the suite you already have.</p>
				</div>
				<div class="cap">
					<h3>Review</h3>
					<p>An experienced engineer reviews proposed coverage and approves changes.</p>
				</div>
				<div class="cap">
					<h3>Automate</h3>
					<p>We use suitable frameworks and keep a reviewable record of automation changes.</p>
				</div>
				<div class="cap">
					<h3>Sign</h3>
					<p>You get CI evidence, unresolved risks, and a clear owner for the recommendation.</p>
				</div>
			</div>

			<!-- Client logos -->
			<div class="clog-band reveal" style="margin-top: 52px;">
				<div class="mqlbl">Trusted by Engineering Teams</div>
				<div class="mq">
					<div class="mqt">
						<?php
						for ( $dup = 0; $dup < 2; $dup++ ) :
							foreach ( $ow_client_logos as $logo ) :
								?>
						<span class="clog">
							<img
								src="<?php echo esc_url( $ow_logos_uri . '/' . $logo['file'] ); ?>"
								alt="<?php echo esc_attr( $logo['name'] ); ?>"
								loading="lazy"
							/>
						</span>
								<?php
							endforeach;
						endfor;
						?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- FINALE -->
	<section class="band band--alt2">
		<div class="wrap reveal">
			<div class="finale">
				<div>
					<h2>Start with a Free Pilot Week</h2>
					<p>
						One week on your systems. No invoice. One experienced engineer does real test work
						in your tools. You get a written readout at the end, and it is yours to keep either
						way.
					</p>
				</div>
				<a href="<?php echo esc_url( home_url( '/contact#pilot' ) ); ?>" class="btn btn-brand">
					Try Our Free Pilot Week <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
