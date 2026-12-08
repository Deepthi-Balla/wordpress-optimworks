<?php
/*
Template Name: Functional Regression Testing
*/
/**
 * Functional & Regression Testing — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ai_steps = array(
	array(
		'n'     => 'Source',
		'title' => 'Use approved delivery material',
		'text'  => 'Requirements, Jira stories, designs, and old test cases give the draft its context.',
	),
	array(
		'n'     => 'Draft',
		'title' => 'Prepare candidate scenarios',
		'text'  => 'AI can draft good, bad, edge, and journey scenarios. An engineer then checks them.',
	),
	array(
		'n'     => 'Review',
		'title' => 'Review before use',
		'text'  => 'A QA engineer edits and approves the test pack. Exploratory testing and release advice stay with the team.',
	),
);

$p = array(
	'crumb'           => 'Functional & regression testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Functional & Regression Testing Services',
	'heroTitleHtml'   => 'Functional &amp;<br><span>Regression Testing</span><br>Services',
	'heroDescription' => 'Optimworks provides functional testing services. They show you whether a release is ready. We test functions, integrations, and regressions. We focus on risk. We cover web, mobile, APIs, and connected systems. Each release ends with clear evidence. An experienced QA engineer gives you a recommendation.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-bot',
	'signal'          => array( 'AI-supported test design', 'Engineer-reviewed coverage', 'Named QA recommendation' ),
	'lede'            => 'Optimworks provides functional testing services. They show you whether a release is ready. We test functions, integrations, and regressions. We focus on risk. We cover web, mobile, APIs, and connected systems. Each release ends with clear evidence. An experienced QA engineer gives you a recommendation.',
	'covers'          => array( 'Functional', 'Integration', 'Regression', 'Exploratory', 'UAT support' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'scope',
	'image'           => 'functional-testing-concept.jpg',
	'imageAlt'        => 'Functional, integration, regression and API testing progressing towards release readiness',
	'heroBg'          => 'functional-regression-testing-background.jpg',
	'triggerTitle'    => 'When Large Test Packs Do Not Show Release Readiness',
	'triggerText'     => 'Your team needs tests tied to business risk. It needs to know how the product works today. It needs a clear release call. That is what release readiness testing gives you.',
	'triggers'        => array(
		array(
			'icon'  => 'i-compass',
			'title' => 'Coverage is not tied to business risk',
			'text'  => 'The pack has thousands of cases. It does not say which business risks they cover.',
		),
		array(
			'icon'  => 'i-gauge',
			'title' => 'Regression no longer fits the release cycle',
			'text'  => 'A full pass takes too long. So teams pick one of two bad options. They ship late, or they ship with unknown risk.',
		),
		array(
			'icon'  => 'i-users',
			'title' => 'UAT is finding defects too late',
			'text'  => 'Business users find broken rules. They find unfinished journeys. Your team should have fixed these before handover.',
		),
		array(
			'icon'  => 'i-shield',
			'title' => 'Release status lacks clear ownership',
			'text'  => 'Decision makers cannot see what was tested. They cannot see the open risks. They do not know why QA gave its advice.',
		),
	),
	'scopeTitle' => 'What We Cover: Coverage Built Around Business Behaviour',
	'scopeText'  => 'Our functional testing services bring together the test types a release needs. We draw clear lines between them.',
	'scope'      => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'Complete Business Journeys',
			'text'   => 'We test customer, operator, and partner workflows. We follow them across your connected systems. That includes state changes, alerts, and downstream effects.',
			'output' => 'journey coverage',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Business Rules and Permissions',
			'text'   => 'We test prices, eligibility, approvals, and user roles. We test rules set by regulators too. We try good input, bad input, and edge values.',
			'output' => 'rule and role evidence',
		),
		array(
			'icon'   => 'i-monitor',
			'title'  => 'Web and Mobile Functional Testing',
			'text'   => 'Our web and mobile functional testing runs the same journey on the devices your users have. That means Chrome, Firefox, Safari, Edge, Android, iOS, and iPadOS.',
			'output' => 'cross-platform journey results',
		),
		array(
			'icon'   => 'i-cloud',
			'title'  => 'API and System Integration Testing',
			'text'   => 'Our integration testing services test modules, APIs, and third parties together. A screen can work while a handoff fails. API and system integration testing finds that.',
			'output' => 'integration results',
		),
		array(
			'icon'   => 'i-gear',
			'title'  => 'Risk-Based Regression Testing',
			'text'   => 'Our regression testing services recheck old behaviour after a change. We use risk-based regression testing. We ask two questions. What could this change break? How much does that journey matter to the business?',
			'output' => 'release regression',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Exploratory Testing Services',
			'text'   => 'Our exploratory testing services find problems that scripts miss. Each session has a clear charter. We write up what we find for product and engineering teams.',
			'output' => 'exploratory findings',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'UAT Support Services',
			'text'   => 'Our UAT support services get business users ready. We write scenarios and prepare data. We check readiness and track defects. Your business users do not become the test team.',
			'output' => 'UAT evidence pack',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service sets expected behaviour. It checks the release and reports what risk remains. Framework design, CI/CD setup, and suite engineering belong to <a href="' . ow_home( '/services/test-automation-services' ) . '">Automation Testing</a>. Keyboard, screen reader, and WCAG evidence belong to <a href="' . ow_home( '/services/accessibility-testing' ) . '">Accessibility Testing</a>.',
	'spotlight'     => function () use ( $ai_steps ) {
		?>
		<div class="fr-callout reveal"><div>
			<h2>Why Teams Choose QA Outsourcing for Release Testing</h2>
			<p>Release testing peaks before each launch. Hiring for that peak is slow and costly.</p>
			<p>QA outsourcing for release testing gives you experienced engineers. They join your cadence. They own the evidence.</p>
			<p>Your product and engineering leaders still make the business calls. We keep our work in plain view. You always know what we tested, what we skipped, and why.</p>
		</div></div>
		<aside class="fr-ai-governance reveal" aria-labelledby="fr-ai-title">
			<div class="fr-ai-product">
				<div class="fr-ai-product-top">
					<span class="fr-ai-icon" aria-hidden="true">
						<?php echo ow_icon( 'i-bot' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<span>Optional Test Design Support</span>
				</div>
				<h3 id="fr-ai-title">AI-Supported Drafting with Human Review</h3>
				<p>
					Our internal TestsBuddi platform can draft test scenarios. We use it where it helps. The QA engineer stays in charge of coverage and advice.
				</p>
			</div>
			<div class="fr-ai-flow">
				<span class="fr-ai-eyebrow">How assisted drafting is controlled</span>
				<ol>
					<?php foreach ( $ai_steps as $step ) : ?>
						<li>
							<span><?php echo esc_html( $step['n'] ); ?></span>
							<div>
								<h4><?php echo esc_html( $step['title'] ); ?></h4>
								<p><?php echo esc_html( $step['text'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
				<footer>
					<?php echo ow_icon( 'i-shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					Candidate scenarios do not enter release coverage without engineering review.
				</footer>
			</div>
		</aside>
		<?php
	},
	'deliveryTitle' => 'How the Work Runs: From Release Scope to an Evidence-Based Recommendation',
	'deliveryText'  => 'Each phase has a named owner. Each phase has a clear output. You can see the work inside your own delivery process.',
	'delivery'      => array(
		array(
			'phase'  => 'Discover (QA lead and product)',
			'owner'  => 'QA lead and product',
			'text'   => 'Review the product, the release scope, and the architecture. Look at current coverage. Ask what a failure would cost.',
			'output' => 'release risk brief',
		),
		array(
			'phase'  => 'Prioritise (QA lead)',
			'owner'  => 'QA lead',
			'text'   => 'Find the journeys that matter most. Think revenue, trust, and compliance. Add the ones that change often. Agree what is in scope. Agree what you will skip on purpose.',
			'output' => 'prioritised journey map',
		),
		array(
			'phase'  => 'Design (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Write good, bad, edge, permission, and integration scenarios. AI drafts get an engineer\'s review before they join the pack.',
			'output' => 'reviewed test pack',
		),
		array(
			'phase'  => 'Execute (QA team)',
			'owner'  => 'QA team',
			'text'   => 'Test what changed. Run the regression that matters. Do focused exploratory testing in the agreed setups.',
			'output' => 'results and defect evidence',
		),
		array(
			'phase'  => 'Recommend (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Retest the fixes. Report the risk that remains. Give a named QA recommendation to your release owner.',
			'output' => 'QA release recommendation',
		),
	),
	'ownershipTitle' => 'Governance and Evidence for the Release Decision',
	'ownershipHead'  => 'Risk and scope agreed before testing starts',
	'ownershipText'  => 'A release owner should see what we tested and what we did not. They should see why we gave our advice. Our functional testing services follow four controls. Together, they support release readiness testing you can defend. Risk and scope agreed before testing starts. Requirements traced to reviewed coverage. Defects reported with proof you can repeat. QA recommendation owned by a named engineer.',
	'ownershipItems' => array(
		array( 'Release risk brief', 'Scope, key journeys, and known dependencies.' ),
		array( 'Coverage and traceability', 'Requirements, scenarios, status, and owners.' ),
		array( 'Defect evidence', 'Steps, data, expected behaviour, and what we saw.' ),
		array( 'QA recommendation', 'Build, tested scope, remaining risk, and named owner.' ),
	),
	'ownershipIcon' => 'i-shield',
	'proofTitle'    => 'Relevant Proof: Regression Time Cut from Three Weeks to One',
	'proofText'     => 'In a real project, 2,000+ regression cases moved into repeatable automated coverage. The cycle fell from three weeks to one. The client stays anonymous. This shows what our regression testing services can support when suitable tests move into automation. Actual result. Not a forecast for every programme.',
	'proofLeft'     => array(
		'kicker' => '3 weeks',
		'title'  => 'Relevant Proof: Regression Time Cut from Three Weeks to One',
		'text'   => 'Actual result. Not a forecast for every programme.',
	),
	'proofMid' => array(
		'from'  => '3 weeks',
		'to'    => '1 week',
		'title' => 'Relevant Proof: Regression Time Cut from Three Weeks to One',
		'text'  => 'In a real project, 2,000+ regression cases moved into repeatable automated coverage. The cycle fell from three weeks to one. The client stays anonymous. This shows what our regression testing services can support when suitable tests move into automation.',
	),
	'proofRight' => array(
		'kicker' => '1 week',
		'title'  => 'Relevant Proof: Regression Time Cut from Three Weeks to One',
		'text'   => 'Actual result. Not a forecast for every programme.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We pick tools for the agreed scope. We cover web, mobile, tablets and APIs. Test management stays in the tools your team already uses.',
	'tools'    => array(
		array(
			't'     => 'Web, mobile and tablet',
			'tools' => array(
				ow_tool( 'chrome', 'Chrome' ),
				ow_tool( 'firefox', 'Firefox' ),
				ow_tool( 'safari', 'Safari' ),
				ow_tool( 'edge', 'Edge' ),
				ow_tool( 'android', 'Android' ),
				ow_tool( 'apple', 'iOS & iPadOS' ),
			),
		),
		array(
			't'     => 'Test management and API checks',
			'tools' => array(
				ow_tool( 'jira', 'Jira' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
				ow_tool( 'testrail', 'TestRail' ),
				ow_tool( 'postman', 'Postman' ),
			),
		),
	),
	'engageTitle' => 'How to Start: Start at the Level of Ownership Your Release Needs',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'Pick one release area. We find coverage gaps and clarify risk. You get evidence on your own systems. The pilot week is free.',
		),
		array(
			'label' => 'Embed',
			'title' => 'Inside Your Delivery Team',
			'text'  => 'Our QA engineers join your planning, sprint, and release cadence. They own coverage, defects, and advice.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed Quality Function',
			'text'  => 'Optimworks owns the agreed testing model across releases. Your leaders keep the business calls.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What are functional testing services?',
			'a' => 'They show whether a release is ready. We test functions, integrations, and regressions, guided by risk. Each release ends with clear evidence and a named QA recommendation.',
		),
		array(
			'q' => 'What is risk-based regression testing?',
			'a' => 'It rechecks old behaviour after a change, based on what the change could break. We weigh how much each journey matters to the business and test the riskiest ones first.',
		),
		array(
			'q' => 'What is release readiness testing?',
			'a' => 'It checks whether a release is safe to ship. You get coverage tied to business risk, evidence you can repeat, and a clear go or no-go recommendation.',
		),
		array(
			'q' => 'What do UAT support services include?',
			'a' => 'We write scenarios for business users, prepare data, check readiness, and track defects. Business users confirm the product. They do not become the test team.',
		),
		array(
			'q' => 'What is QA outsourcing for release testing?',
			'a' => 'It gives you experienced QA engineers who join your cadence and own the evidence. Your product and engineering leaders keep the business decisions.',
		),
	),
	'closeEyebrow' => 'Start with Evidence',
	'closeTitle'   => 'Review the release risk on your own product.',
	'closeText'    => 'Bring the release scope, your test estate, and the journeys that worry you. We will show you where confidence feels real and where people merely assume it.',
	'closeLink'    => 'Or start with Pilot Week',
	'closeCta'     => 'Talk to an engineer',
	'closeHref'    => '/contact#form',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
