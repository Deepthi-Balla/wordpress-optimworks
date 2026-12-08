<?php
/*
Template Name: Test Automation Services
*/
/**
 * Test Automation Services — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_tools = get_template_directory_uri() . '/assets/tools';

$accel_steps = array(
	array(
		'n'     => 'Record',
		'title' => 'Capture the journey without writing code',
		'text'  => 'Actions on the app become reusable steps. Framework code is not the starting point.',
	),
	array(
		'n'     => 'Replay',
		'title' => 'Run web and API checks together',
		'text'  => 'The same flow replays across environments. UI and API checks sit in one platform.',
	),
	array(
		'n'     => 'Keep',
		'title' => 'Heal, report and review',
		'text'  => 'Self-healing adapts to interface changes. Reports, logs and screenshots let an engineer accept, reject or escalate.',
	),
);

$p = array(
	'crumb'           => 'Automation testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Best AI Automation Testing Services',
	'heroTitleHtml'   => 'Best AI<br><span>Automation Testing</span><br>Services',
	'heroDescription' => 'Optimworks provides AI automation testing services built to last. We build approved tests in your own repository. We run them across web, mobile, desktop, and APIs. Failures come back with evidence. Your CI gets a clear delivery signal, and your releases get faster and steadier.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-gear',
	'signal'          => array( 'Repository owned', 'Cloud or local execution', 'CI connected' ),
	'lede'            => 'Optimworks provides AI automation testing services built to last. We build approved tests in your own repository. We run them across web, mobile, desktop, and APIs. Failures come back with evidence. Your CI gets a clear delivery signal, and your releases get faster and steadier.',
	'covers'          => array( 'Web', 'Mobile', 'Desktop', 'API', 'Cloud labs', 'CI' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'automation-scope',
	'image'           => 'automation-testing-concept.jpg',
	'imageAlt'        => 'Automation path from approve and build through run and evidence to a CI gate',
	'heroBg'          => 'test-automation-services-background.jpg',
	'triggerTitle'    => 'When Automation Loses Its Value',
	'triggerText'     => 'Automation fails when results are slow or unreliable. Slow suites also delay releases. This service tackles three things: maintenance cost, uneven execution, and unclear ownership.',
	'triggers'        => array(
		array(
			'icon'  => 'i-gear',
			'title' => 'Maintenance is taking too much sprint capacity',
			'text'  => 'Routine production changes break selectors, data, and setup. Your team cannot repair them fast enough.',
		),
		array(
			'icon'  => 'i-gauge',
			'title' => 'Pipeline feedback is slow or inconsistent',
			'text'  => 'Checks pass on a laptop but fail in CI. Or they take too long to help a delivery decision.',
		),
		array(
			'icon'  => 'i-monitor',
			'title' => 'The suite lacks a maintainable structure',
			'text'  => 'Recorded scripts keep growing. Reusable parts, data control, and reporting stay messy.',
		),
		array(
			'icon'  => 'i-users',
			'title' => 'Ownership is unclear after handover',
			'text'  => 'The suite depends on the first vendor. Nobody set standards, wrote documents, or named an owner.',
		),
	),
	'scopeTitle' => 'What We Cover: Framework, Execution and CI Engineering',
	'scopeText'  => 'This service covers the system that makes automation repeatable. Functional Testing still defines expected behaviour.',
	'scope'      => array(
		array(
			'icon'   => 'i-gear',
			'title'  => 'Framework Architecture',
			'text'   => 'We design the project structure and reusable parts. We plan configuration, data, and reporting. We design them for the repository that will own them.',
			'output' => 'framework baseline',
		),
		array(
			'icon'   => 'i-monitor',
			'title'  => 'Selenium Automation Testing Services',
			'text'   => 'Our Selenium automation testing services cover stable customer and operator journeys. We run them across supported browsers, in parallel where it helps. You can run locally or on a cloud lab.',
			'output' => 'browser suite',
		),
		array(
			'icon'   => 'i-tools',
			'title'  => 'Cypress and WebdriverIO Automation Testing',
			'text'   => 'Do you prefer a modern JavaScript stack? Our Cypress and WebdriverIO automation testing uses the same standards and reports as our Selenium work. We pick the tool that fits your product.',
			'output' => 'browser suite',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Mobile App Test Automation with Appium',
			'text'   => 'Our mobile app test automation with Appium covers native and hybrid journeys. We test Android, iOS, and tablets, locally or on a cloud device lab.',
			'output' => 'device suite',
		),
		array(
			'icon'   => 'i-compass',
			'title'  => 'Desktop Application Test Automation',
			'text'   => 'Some journeys sit outside the browser. Our desktop application test automation covers thick client, Electron, and packaged desktop apps. These apps still need repeatable checks.',
			'output' => 'desktop suite',
		),
		array(
			'icon'   => 'i-cloud',
			'title'  => 'API Test Automation Services',
			'text'   => 'Our API test automation services test contracts, business rules, and login. We test bad paths and system handoffs below the user interface.',
			'output' => 'API suite',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'CI/CD Test Automation Integration',
			'text'   => 'Our CI/CD test automation integration runs fast checks on pull requests, so problems appear early. It runs wider regression at the right stage. When a gate fails, it returns proof you can repeat.',
			'output' => 'pipeline gates',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service automates approved coverage and runs the execution system. Setting expected behaviour, exploratory testing, and the QA release recommendation belong to <a href="' . ow_home( '/services/functional-regression-testing' ) . '">Functional Testing</a>. Keyboard and screen reader evidence against a named standard belongs to <a href="' . ow_home( '/services/accessibility-testing' ) . '">Accessibility Testing</a>.',
	'spotlight'     => function () use ( $ow_tools, $accel_steps ) {
		?>
		<div class="fr-callout reveal"><div>
			<h2>What the Best AI Automation Testing Services Should Give You</h2>
			<p>The best AI automation testing services start with an assessment and a roadmap, not a tool pitch. Your code stays in your repository. Every check can be reviewed. Every failure shows enough proof to fix it.</p>
			<p>Our AI automation testing services follow those rules. Execution is rule-based, and an engineer reviews the results.</p>
		</div></div>
		<div class="fr-callout reveal"><div>
			<h2>Why Teams Choose Test Automation Outsourcing Services</h2>
			<p>Building a framework takes skills many teams do not have in-house. Hiring for it is slow. Our test automation outsourcing services give you experienced automation engineers without a long hiring cycle.</p>
			<p>They work inside your sprint and release cadence. They build the suite in your repository, so your releases reach customers sooner. Your team keeps the code and the decisions. When you are ready, we hand over or keep running it.</p>
		</div></div>
		<aside class="fr-ai-governance reveal" aria-labelledby="au-accel-title">
			<div class="fr-ai-product">
				<div class="fr-ai-product-top">
					<span class="fr-ai-icon" aria-hidden="true">
						<img src="<?php echo esc_url( $ow_tools . '/thetestro.png' ); ?>" alt="" />
					</span>
					<span>theTestRo: A No-Code Test Automation Platform</span>
				</div>
				<h3 id="au-accel-title">theTestRo: A No-Code Test Automation Platform</h3>
				<p>
					theTestRo is our in-house no-code test automation platform. Teams record journeys and replay them across environments. They cover web and APIs together.
					Self-healing keeps suites stable. Execution is rule-based, not LLM-generated. An engineer still reviews the results.
				</p>
				<a href="<?php echo ow_home( '/thetestro' ); ?>">
					See theTestRo <?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
			<div class="fr-ai-flow">
				<span class="fr-ai-eyebrow">How the cycle stays fast</span>
				<div class="au-pace">
					<article>
						<span>Without theTestRo</span>
						<b>Wait on specialists to write scripts</b>
						<p>New coverage and broken locators queue behind people who can code the framework.</p>
					</article>
					<article class="is-fast">
						<span>With theTestRo</span>
						<b>Record, replay and keep running</b>
						<p>You capture a journey once. You reuse it across environments. It is maintained when the UI moves.</p>
					</article>
				</div>
				<ol>
					<?php foreach ( $accel_steps as $step ) : ?>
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
					Results and maintenance changes stay reviewable. Speed does not replace ownership.
				</footer>
			</div>
		</aside>
		<?php
	},
	'deliveryTitle' => 'How the Work Runs: Prove the Architecture Before Scaling',
	'deliveryText'  => 'Each phase has a named owner and an output your engineering team can inspect.',
	'delivery'      => array(
		array(
			'phase'  => 'Assess (Automation lead)',
			'owner'  => 'Automation lead',
			'text'   => 'Review approved coverage, the current suite, and the product design. Look at release cadence and today's maintenance cost. Agree how you will measure progress.',
			'output' => 'automation assessment and roadmap',
		),
		array(
			'phase'  => 'Architect (Automation architect)',
			'owner'  => 'Automation architect',
			'text'   => 'Set framework limits, execution layers, and data control. Compare tool options for your product and keep the one that fits. Plan environments, reporting, and repository standards.',
			'output' => 'architecture decision',
		),
		array(
			'phase'  => 'Prove (Automation engineer)',
			'owner'  => 'Automation engineer',
			'text'   => 'Automate a few valuable journeys. Run them in your real pipeline before you scale.',
			'output' => 'working vertical slice',
		),
		array(
			'phase'  => 'Scale (Delivery team)',
			'owner'  => 'Delivery team',
			'text'   => 'Add approved coverage and control run time. Remove unreliable checks before they weaken the gate.',
			'output' => 'release suites',
		),
		array(
			'phase'  => 'Transfer or Operate (Named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Hand practical ownership to your team. Or keep running the automation as a managed quality function.',
			'output' => 'ownership model',
		),
	),
	'ownershipTitle' => 'Who Owns the Outcome: Code, Documents and Ownership Stay with You',
	'ownershipHead'  => 'Your team keeps the knowledge needed to maintain the suite.',
	'ownershipText'  => 'Automation is complete only when the people who inherit it can understand the repository, pipeline, and evidence.',
	'ownershipItems' => array(
		array( 'Repository', 'Framework code, test code, and configuration stay in your source control.' ),
		array( 'Review', 'Automation changes follow pull request review and your agreed standards.' ),
		array( 'Evidence', 'A failed check returns enough context to reproduce the problem and assign an owner.' ),
		array( 'Continuity', 'Documents, walkthroughs, and named owners support the next release.' ),
	),
	'ownershipIcon' => 'i-shield',
	'proofTitle'    => 'Verified Programme Results',
	'proofText'     => 'These are real, anonymised results. They show delivery. They are not a forecast for every programme.',
	'proofLeft'     => array(
		'kicker' => '300+',
		'title'  => '300+ cases in daily regression',
		'text'   => 'A real automation engagement with more than 300 cases run every day.',
	),
	'proofMid' => array(
		'from'  => '3 weeks',
		'to'    => '1 week',
		'title' => 'Regression cycle cut from 3 weeks to 1 week',
		'text'  => 'More than 2,000 cases were automated in a real engagement.',
	),
	'proofRight' => array(
		'kicker' => '3 years',
		'title'  => '3 years of embedded automation delivery',
		'text'   => 'More than 500 cases using Selenium, Cucumber, and Appium over three years.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We choose frameworks and pipelines based on your product. We work with tools your team already uses and can own.',
	'tools'    => array(
		array(
			't'     => 'Web',
			'tools' => array(
				ow_tool( 'thetestro.png', 'theTestRo' ),
				ow_tool( 'selenium', 'Selenium' ),
				ow_tool( 'playwright', 'Playwright' ),
				ow_tool( 'cypress', 'Cypress' ),
				ow_tool( 'webdriverio', 'WebdriverIO' ),
				ow_tool( 'cucumber', 'Cucumber' ),
				ow_tool( 'testinglibrary', 'Testing Library' ),
			),
		),
		array(
			't'     => 'Mobile',
			'tools' => array(
				ow_tool( 'appium', 'Appium' ),
				ow_tool( 'android', 'Android' ),
				ow_tool( 'apple', 'iOS & iPadOS' ),
				ow_tool( 'flutter', 'Flutter' ),
				ow_tool( 'firebase', 'Firebase' ),
			),
		),
		array(
			't'     => 'Desktop',
			'tools' => array(
				ow_tool( 'electron', 'Electron' ),
				ow_tool( 'tauri', 'Tauri' ),
				ow_tool( 'robotframework', 'Robot Framework' ),
				ow_tool( 'dotnet', 'Windows desktop' ),
			),
		),
		array(
			't'     => 'Cloud device labs',
			'tools' => array(
				ow_tool( 'browserstack.svg', 'BrowserStack' ),
				ow_tool( 'lambdatest.png', 'LambdaTest' ),
				ow_tool( 'saucelabs', 'Sauce Labs' ),
			),
		),
		array(
			't'     => 'AI and visual platforms',
			'tools' => array(
				ow_tool( 'katalon.svg', 'Katalon' ),
				ow_tool( 'testim.svg', 'Testim' ),
				ow_tool( 'mabl.png', 'Mabl' ),
				ow_tool( 'applitools.png', 'Applitools' ),
				ow_tool( 'githubcopilot', 'GitHub Copilot' ),
				ow_tool( 'huggingface', 'Hugging Face' ),
				ow_tool( 'langchain', 'LangChain' ),
				ow_tool( 'anthropic', 'Anthropic' ),
			),
		),
		array(
			't'     => 'API and runners',
			'tools' => array(
				ow_tool( 'postman', 'Postman' ),
				ow_tool( 'insomnia', 'Insomnia' ),
				ow_tool( 'swagger', 'Swagger' ),
				ow_tool( 'pytest', 'pytest' ),
				ow_tool( 'junit5', 'JUnit' ),
				ow_tool( 'jest', 'Jest' ),
				ow_tool( 'mocha', 'Mocha' ),
				ow_tool( 'k6', 'k6' ),
			),
		),
		array(
			't'     => 'CI and delivery',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'gitlab', 'GitLab CI' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
				ow_tool( 'circleci', 'CircleCI' ),
				ow_tool( 'teamcity', 'TeamCity' ),
				ow_tool( 'bitbucket', 'Bitbucket' ),
				ow_tool( 'buildkite', 'Buildkite' ),
				ow_tool( 'bamboo', 'Bamboo' ),
				ow_tool( 'docker', 'Docker' ),
				ow_tool( 'kubernetes', 'Kubernetes' ),
				ow_tool( 'github', 'GitHub' ),
			),
		),
	),
	'engageTitle' => 'How to Start: Pick Your Level of Automation Ownership',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'Prove one valuable journey in your repository and pipeline. Do it before you commit to a larger programme. The pilot week is free.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded Automation Team',
			'text'  => 'Our engineers work inside your sprint and release cadence. They build coverage as the product changes.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed Automation',
			'text'  => 'Optimworks owns the agreed framework, execution, and upkeep. Your team keeps the code.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What are AI automation testing services?',
			'a' => 'They build approved tests in your own repository. The tests run across web, mobile, desktop, and APIs. Failures come back with proof, and an engineer reviews the results.',
		),
		array(
			'q' => 'What is test automation outsourcing?',
			'a' => 'You get skilled automation engineers without a long hiring wait. They work in your sprints. Your team keeps the code and the decisions.',
		),
		array(
			'q' => 'Which is best: Selenium, Cypress or Playwright?',
			'a' => 'The one that fits your product and team. We compare the options first, then you choose. We support all three, plus WebdriverIO and Appium.',
		),
		array(
			'q' => 'What is a no-code test automation platform?',
			'a' => 'It lets you record a journey and replay it, with no framework code. Our platform, theTestRo, covers web and APIs. An engineer reviews every result.',
		),
		array(
			'q' => 'What is CI/CD test automation integration?',
			'a' => 'It runs your automated checks inside your pipeline. Quick checks run on each pull request, so problems show early. A failed gate returns proof you can repeat.',
		),
	),
	'closeEyebrow' => 'Start in Your Repository',
	'closeTitle'   => 'Prove one valuable journey in the real pipeline.',
	'closeText'    => 'Bring your current suite, repository, and pipeline. We will find the smallest useful slice to prove the architecture, execution, and ownership.',
	'closeLink'    => 'Or discuss the current suite',
	'closeCta'     => 'Start a Pilot Week',
	'closeHref'    => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
