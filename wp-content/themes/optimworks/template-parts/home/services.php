<?php
/**
 * Services section — six service cards and featured spot.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section class="band band--alt" id="services">
	<div class="wrap">
		<div class="sec-head reveal">
			<span class="eyebrow">Services</span>
			<h2>Our QA Testing Services</h2>
			<p>
				Our software testing services cover the work your releases need in every sprint. They also
				cover newer work that AI features demand.
			</p>
		</div>
		<div class="sgrid stag reveal">
			<div class="scard">
				<span class="snum">01</span>
				<h3>AI-Powered QA</h3>
				<p>AI speeds up test design and prioritization, while execution stays reliable and auditable. This includes test generation, AI-assisted automation, and impact analysis.</p>
				<div class="chips">
					<span class="chip">Test Generation</span>
					<span class="chip">AI-Assisted Automation</span>
					<span class="chip">Impact Analysis</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#ai-powered-qa' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
			<div class="scard">
				<span class="snum">02</span>
				<h3>AI Application Testing and LLM Testing Services</h3>
				<p>We validate the AI features your product ships with, and the AI-generated code your developers ship every day. Our LLM testing services cover generative AI models and autonomous AI agents. We use evaluation sets, drift checks, and guardrail tests because a simple pass or fail says very little about an AI system.</p>
				<div class="chips">
					<span class="chip">Generative AI Testing</span>
					<span class="chip">AI Agent Testing</span>
					<span class="chip">AI-Generated Code Validation</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#testing-ai-applications' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
			<div class="scard">
				<span class="snum">03</span>
				<h3>Core QA and Test Automation Services</h3>
				<p>Functional, regression, performance, and test automation services form the base of every engagement. We build automation in tools such as Selenium, Playwright, Cucumber, and Appium. Regression is guided by risk, so effort goes where defects actually escape. Our API testing services check contracts, data flows, and integrations across cloud and security layers. They catch the failures that a clean user interface can hide. Our mobile app testing services cover Android and iOS, across the device and OS mix your users actually carry. Accessibility checks are part of the scope.</p>
				<div class="chips">
					<span class="chip">Functional and Regression Testing</span>
					<span class="chip">Test Automation Services</span>
					<span class="chip">Performance Testing</span>
					<span class="chip">API Testing Services</span>
					<span class="chip">Mobile App Testing Services</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#core-qa-services' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
			<div class="scard">
				<span class="snum">04</span>
				<h3>Data and AI Testing</h3>
				<p>We validate data pipelines, ETL jobs, and model quality. This helps you trust the data behind your systems and models.</p>
				<div class="chips">
					<span class="chip">Data Pipeline Testing</span>
					<span class="chip">Data Management</span>
					<span class="chip">Model Quality</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#data-ai-testing' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
			<div class="scard">
				<span class="snum">05</span>
				<h3>Specialized Testing</h3>
				<p>We provide deep coverage for real-time communication, IoT devices, ES, and blockchain.</p>
				<div class="chips">
					<span class="chip">Real-Time Communications Testing</span>
					<span class="chip">IoT Device Testing</span>
					<span class="chip">Blockchain Testing</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#specialized-testing' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
			<div class="scard">
				<span class="snum">06</span>
				<h3>QA Advisory Services</h3>
				<p>We guide QA maturity, AI adoption, and automation centers of excellence.</p>
				<div class="chips">
					<span class="chip">QA Assessment</span>
					<span class="chip">QA and AI Strategy</span>
					<span class="chip">Automation Center of Excellence</span>
				</div>
				<a href="<?php echo esc_url( home_url( '/services#advisory-services' ) ); ?>" class="slink">
					Explore <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
				</a>
			</div>
		</div>
		<a class="svc-spot reveal" href="<?php echo esc_url( home_url( '/services/functional-regression-testing' ) ); ?>">
			<span class="svc-spot-tag">New service page</span>
			<div>
				<b>Functional and regression testing</b>
				<small>
					Functional and regression testing, with risk-guided regression. Cases are drafted in
					TestsBuddi. Engineers review the suites. We also include a named QA recommendation.
				</small>
			</div>
			<span class="svc-spot-go">
				Open page <svg aria-hidden="true"><use href="#i-arrow"></use></svg>
			</span>
		</a>
		<div class="reveal" style="text-align: center; margin-top: 30px">
			<a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn-ghost">
				View All Services
			</a>
		</div>
	</div>
</section>
