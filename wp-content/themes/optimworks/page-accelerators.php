<?php
/*
Template Name: Accelerators
*/
/**
 * AI Accelerators hub — port of accelerators.tsx (custom ServiceFrame layout).
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_img = get_template_directory_uri() . '/assets/images';

$faq = array(
	array(
		'q' => 'What is theTestRo?',
		'a' => 'theTestRo is our no-code test automation tool for web and APIs. It records tests, replays them across environments, and repairs broken locators with written rules.',
	),
	array(
		'q' => 'What is TestsBuddi?',
		'a' => 'TestsBuddi is our governed QA platform. It drafts tests from your sources, manages review and holds plans, runs, and release gates.',
	),
	array(
		'q' => 'Does a language model run my tests?',
		'a' => 'No. theTestRo does not use an LLM in the run. Its self-healing follows written rules, and every change is logged.',
	),
	array(
		'q' => 'Who approves AI-generated test cases?',
		'a' => 'An experienced engineer reviews every draft. Only approved cases become scripts. A named engineer signs the release.',
	),
	array(
		'q' => 'Can we keep our existing Playwright or Selenium suite?',
		'a' => 'Yes. Your current tools stay first-class. We consider them when we scope the work, and our tools are options, not requirements.',
	),
);

get_header();
ow_service_frame_start();
?>
	<div class="service-page fr-enterprise au-enterprise ac-page">
		<section class="fr-hero">
			<div class="wrap">
				<nav class="sv-crumb" aria-label="Breadcrumb">
					<a href="<?php echo ow_home( '/' ); ?>">Home</a>
					<span>/</span>
					<strong>AI Accelerators</strong>
				</nav>
				<div class="fr-hgrid fr-hgrid-visual">
					<div class="fr-hcopy">
						<div class="kicker an d1">AI Accelerators</div>
						<h1 class="an d2">
							AI-Powered QA Tools Built In-House: theTestRo and TestsBuddi
						</h1>
						<div class="fr-ai-signal an d3">
							<?php echo ow_icon( 'i-tools' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>Not licensed</span>
							<i aria-hidden="true"></i>
							<span>Not white-labeled</span>
							<i aria-hidden="true"></i>
							<span>Used on the work</span>
						</div>
						<p class="fr-lede an d3">
							Optimworks builds its own AI-powered QA tools. theTestRo gives you no-code test automation for web and APIs. TestsBuddi helps draft, review, and release tests. Both are used on real client work. They are not licensed or white-labeled. Engineers review the output, and a named engineer signs the release.
						</p>
						<div class="hero-ctas an d4">
							<a href="<?php echo ow_home( '/contact#form' ); ?>" class="btn btn-brand">
								Talk to an engineer <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<a href="#tools" class="btn btn-ghost">
								See the two tools
							</a>
						</div>
					</div>
					<figure class="fr-hero-art an d3">
						<?php
						ow_service_visual(
							$ow_img . '/accelerators-hub-concept.jpg',
							'Path from draft and review through run and heal to a named sign'
						);
						?>
					</figure>
				</div>
			</div>
		</section>

		<section class="band fr-trigger-band">
			<div class="wrap">
				<?php
				ow_flow_head(
					'01',
					'Where they help',
					'Where These Tools Help',
					'Use automation without losing review. The tools support test design, running tests, and release evidence. Engineers stay responsible for product context and for the final advice.'
				);
				?>
				<div class="ac-triggers stag reveal">
					<article>
						<span class="fr-trigger-mark" aria-hidden="true">
							<?php echo ow_icon( 'i-users' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3>Test design needs a faster first draft</h3>
						<p>
							Your requirements, issues, and product notes can be the starting point for structured test cases.
						</p>
					</article>
					<article>
						<span class="fr-trigger-mark" aria-hidden="true">
							<?php echo ow_icon( 'i-bot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3>Interface changes break automation</h3>
						<p>
							Deterministic self-healing cuts the work of fixing locators. Every change stays inspectable.
						</p>
					</article>
					<article>
						<span class="fr-trigger-mark" aria-hidden="true">
							<?php echo ow_icon( 'i-gear' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3>Review needs clear rules</h3>
						<p>
							Generated tests go through human review. Only approved steps become scripts.
						</p>
					</article>
					<article>
						<span class="fr-trigger-mark" aria-hidden="true">
							<?php echo ow_icon( 'i-shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3>Release evidence is scattered</h3>
						<p>
							Plans, runs, and delivery data come together to give a clearer release signal.
						</p>
					</article>
				</div>
			</div>
		</section>

		<section class="band" id="tools">
			<div class="wrap">
				<?php
				ow_flow_head(
					'02',
					'The two tools',
					'The Two Tools',
					'One tool governs the draft. The other keeps the suite alive. TestsBuddi supports governed test design. theTestRo provides deterministic automation.'
				);
				?>
				<div class="acc-pair reveal">
					<article class="acc-prod is-featured">
						<span class="acc-mono" aria-hidden="true">tR</span>
						<span class="eyebrow">Deterministic runner</span>
						<h3>theTestRo: No-Code Test Automation for Web and APIs</h3>
						<p>
							theTestRo is a no-code test automation tool for web and APIs. You record a test once and replay it across environments. Rules-based self-healing keeps your suite stable.
						</p>
						<ul>
							<li>No-code recording and replay</li>
							<li>Web and API checks in one platform</li>
							<li>Parallel runs</li>
							<li>Self-healing you can inspect</li>
						</ul>
						<p>theTestRo has a public site at <a href="https://thetestro.com" rel="noopener" target="_blank">thetestro.com</a>.</p>
						<a class="learn" href="<?php echo ow_home( '/thetestro' ); ?>">
							theTestRo <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
					<article class="acc-prod">
						<span class="acc-mono" aria-hidden="true">TB</span>
						<span class="eyebrow">Governed platform</span>
						<h3>TestsBuddi: AI Test Case Generation Tool</h3>
						<p>
							TestsBuddi is an AI test case generation tool with built-in governance. It drafts structured tests from sources you already have, such as Jira issues and product knowledge. It keeps a living knowledge base for each product.
						</p>
						<ul>
							<li>Links with Jira and GitHub</li>
							<li>Plans, runs, and reviews in one place</li>
							<li>A release gate with PASS, WARN, or BLOCK</li>
						</ul>
						<p>TestsBuddi has no public product site. We use it on Optimworks engagements.</p>
						<a class="learn" href="<?php echo ow_home( '/testsbuddi' ); ?>">
							TestsBuddi <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
				</div>
				<div class="fr-callout reveal">
					<div>
						<h3>Self-Healing Test Automation Without an LLM</h3>
						<p>Many tools let a language model rewrite your tests. theTestRo does not. Its self-healing follows written rules. That makes it deterministic test automation. You can see what changed and why, and no model runs in the test path.</p>
					</div>
				</div>
				<div class="fr-callout reveal">
					<div>
						<h3>Human-Reviewed AI Test Generation</h3>
						<p>TestsBuddi never moves a draft into the suite on its own. A person must accept, edit, or reject each case. Only approved cases become scripts. That is human-reviewed AI test generation.</p>
					</div>
				</div>
				<div class="fr-callout reveal">
					<div>
						<h3>AI Test Management Platform and QA Release Gate</h3>
						<p>As an AI test management platform, TestsBuddi holds your plans, runs, and results. It also acts as a QA release gate. It gives a clear PASS, WARN, or BLOCK signal, so release decisions rest on evidence. A person still makes the final call.</p>
					</div>
				</div>
				<div class="au-boundary reveal">
					<h2>What These Tools Are</h2>
					<p>
						Both tools were built in-house, and we use both. They are not licensed or white-labeled. The matching services are
						<a href="<?php echo ow_home( '/services/ai-assisted-test-automation' ); ?>">AI-Assisted Test Automation</a>
						and
						<a href="<?php echo ow_home( '/services/ai-assisted-test-case-generation' ); ?>">AI-Assisted Test Case Generation</a>.
					</p>
				</div>
			</div>
		</section>

		<section class="band band--alt">
			<div class="wrap">
				<?php
				ow_flow_head(
					'03',
					'How they work',
					'How They Work Together',
					'The path runs from source material to reviewed tests, run evidence, and a release recommendation.'
				);
				?>
				<ol class="ac-delivery">
					<li class="reveal">
						<div class="au-delivery-copy">
							<span>TestsBuddi</span>
							<h3>Understand (TestsBuddi)</h3>
							<p>Read the product, the stories, and the suite you already have.</p>
						</div>
						<div class="au-delivery-output">
							<span>Output</span>
							<b>intake map</b>
						</div>
					</li>
					<li class="reveal">
						<div class="au-delivery-copy">
							<span>Experienced engineer</span>
							<h3>Review (experienced engineer)</h3>
							<p>Accept, edit, or reject each draft before it becomes an approved test.</p>
						</div>
						<div class="au-delivery-output">
							<span>Output</span>
							<b>approved cases</b>
						</div>
					</li>
					<li class="reveal">
						<div class="au-delivery-copy">
							<span>theTestRo</span>
							<h3>Automate (theTestRo)</h3>
							<p>Record, replay, and maintain approved automation, with no LLM in the run.</p>
						</div>
						<div class="au-delivery-output">
							<span>Output</span>
							<b>runnable pack</b>
						</div>
					</li>
					<li class="reveal">
						<div class="au-delivery-copy">
							<span>Named engineer</span>
							<h3>Review evidence (named engineer)</h3>
							<p>Use test results and release context to make a recommendation.</p>
						</div>
						<div class="au-delivery-output">
							<span>Output</span>
							<b>release evidence</b>
						</div>
					</li>
				</ol>
			</div>
		</section>

		<section class="band">
			<div class="wrap">
				<?php
				ow_flow_head(
					'04',
					'Compare',
					'Which Tool Does Which Job',
					'The two tools solve different problems. Neither makes the final call.'
				);
				?>
				<div class="reveal" style="overflow-x: auto;">
					<table class="compare">
						<thead>
							<tr>
								<th></th>
								<th>theTestRo</th>
								<th>TestsBuddi</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<td>Job</td>
								<td>No-code web and API automation that stays runnable</td>
								<td>Governed QA from requirement to release signal</td>
							</tr>
							<tr>
								<td>How it works</td>
								<td>Record, replay, and rules-based heals</td>
								<td>Knowledge-backed drafts, reviewed by a person</td>
							</tr>
							<tr>
								<td>You get</td>
								<td>Recording, web and API checks, parallel runs, inspectable heals</td>
								<td>Intake from your sources, a knowledge base and a PASS, WARN or BLOCK gate</td>
							</tr>
							<tr>
								<td>Public site</td>
								<td>
									<a href="https://thetestro.com" rel="noopener" target="_blank">
										thetestro.com
									</a>
								</td>
								<td>None. Used on our engagements</td>
							</tr>
							<tr>
								<td></td>
								<td>
									<a class="learn" href="<?php echo ow_home( '/thetestro' ); ?>">
										theTestRo <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</td>
								<td>
									<a class="learn" href="<?php echo ow_home( '/testsbuddi' ); ?>">
										TestsBuddi <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</a>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</section>

		<section class="band band--alt">
			<div class="wrap">
				<?php
				ow_flow_head(
					'05',
					'Related services',
					'Testing for AI Systems and AI-Written Code',
					'These tools help with QA work. Other services cover the AI you ship.'
				);
				?>
				<div class="acc-keep reveal">
					<article class="split-card">
						<h3>AI-generated code validation</h3>
						<p>
							Independent checks of AI-written code for correctness, edge cases, and security risks.
						</p>
						<a class="learn" href="<?php echo ow_home( '/services/ai-generated-code-validation' ); ?>">
							AI-generated code validation <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
					<article class="split-card">
						<h3>GenAI and LLM application testing</h3>
						<p>
							Tests for AI features, agents, and prompts against the behavior and risks you expect.
						</p>
						<a class="learn" href="<?php echo ow_home( '/services/genai-llm-application-testing' ); ?>">
							GenAI and LLM application testing <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</article>
				</div>
			</div>
		</section>

		<section class="band">
			<div class="wrap">
				<?php
				ow_flow_head(
					'06',
					'Managed QA',
					'Managed QA with AI Tools',
					'Optimworks can run an agreed QA scope for you, with the tools above. Test assets stay in the systems you choose.'
				);
				?>
				<div class="au-ownership reveal">
					<div>
						<span class="eyebrow">Ownership</span>
						<p>
							Optimworks can run an agreed QA scope for you, with the tools above. Test assets stay in the systems you choose.
						</p>
					</div>
					<div class="au-ownership-list">
						<article>
							<?php echo ow_icon( 'i-shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div>
								<h4>You keep</h4>
								<p>Repositories, pipelines, and test assets, held in systems you agree on.</p>
							</div>
						</article>
						<article>
							<?php echo ow_icon( 'i-gear' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div>
								<h4>We run</h4>
								<p>The agreed testing cadence, evidence review, and reporting.</p>
							</div>
						</article>
						<article>
							<?php echo ow_icon( 'i-users' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div>
								<h4>Who reviews</h4>
								<p>Named engineers review evidence and share the recommendation.</p>
							</div>
						</article>
						<article>
							<?php echo ow_icon( 'i-compass' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div>
								<h4>How it starts</h4>
								<p>
									Pilot Week is still how we start. <a href="<?php echo ow_home( '/how-we-work' ); ?>">How We Work</a>
									explains the three options.
								</p>
							</div>
						</article>
					</div>
				</div>
				<p class="reveal" style="margin-top: 22px;">
					<a class="learn" href="<?php echo ow_home( '/ai-managed-qa' ); ?>">
						AI Managed QA <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</p>
			</div>
		</section>

		<section class="band band--alt">
			<div class="wrap">
				<?php
				ow_flow_head(
					'07',
					'Technology fit',
					'Your Stack Stays First-Class',
					'We look at your existing tools and frameworks when we scope the work.'
				);
				ow_logo_bench(
					array(
						array(
							't'     => 'In-house',
							'tools' => array(
								array( 'name' => 'theTestRo', 'mark' => 'tR' ),
								array( 'name' => 'TestsBuddi', 'mark' => 'TB' ),
							),
						),
						array(
							't'     => 'Runners',
							'tools' => array(
								ow_tool( 'playwright', 'Playwright' ),
								ow_tool( 'selenium', 'Selenium' ),
								ow_tool( 'cypress', 'Cypress' ),
							),
						),
						array(
							't'     => 'Intake and delivery',
							'tools' => array(
								ow_tool( 'jira', 'Jira' ),
								ow_tool( 'github', 'GitHub' ),
								ow_tool( 'githubactions', 'GitHub Actions' ),
							),
						),
					)
				);
				?>
			</div>
		</section>

		<section class="band">
			<div class="wrap">
				<?php ow_flow_head( '08', 'Questions', 'Frequently Asked Questions' ); ?>
				<?php ow_service_faq( $faq ); ?>
			</div>
		</section>

		<section class="band band--alt2 au-close">
			<div class="wrap reveal">
				<div class="fr-finale">
					<div>
						<span class="eyebrow">Start with proof</span>
						<h2>Start with a Focused Scope</h2>
						<p>Start with proof. Tell us about your current suite, your product risks, and your delivery priorities. We will propose a focused scope.</p>
					</div>
					<div class="fr-close-actions">
						<a href="<?php echo ow_home( '/contact#pilot' ); ?>" class="btn btn-brand">
							Start a Pilot Week <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
						<a href="<?php echo ow_home( '/contact#form' ); ?>" class="fr-close-link">
							Discuss your current suite
						</a>
					</div>
				</div>
			</div>
		</section>
	</div>
<?php
ow_service_frame_end();
get_footer();
