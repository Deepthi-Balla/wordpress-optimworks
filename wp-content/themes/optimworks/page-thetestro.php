<?php
/*
Template Name: theTestRo
*/
/**
 * theTestRo — ServiceBuyingPage port of thetestro.tsx.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_img = get_template_directory_uri() . '/assets/images';

$faq = array(
	array(
		'q' => 'Do we need to write automation code?',
		'a' => 'No. You record journeys by doing the steps in your app. Elements use plain, readable commands.',
	),
	array(
		'q' => 'Does it cover APIs as well as the user interface?',
		'a' => 'Yes. theTestRo checks web journeys and backend APIs together in one platform.',
	),
	array(
		'q' => 'Is self-healing the same as using a language model?',
		'a' => 'No. Self-healing follows written rules. No LLM runs your tests.',
	),
	array(
		'q' => 'Can tests run in parallel?',
		'a' => 'Yes. You can run many cases at once on cloud systems to shorten the run time.',
	),
	array(
		'q' => 'Is this a theTestRo licence?',
		'a' => 'No. This page describes how we use theTestRo on an engagement. Product details are at thetestro.com.',
	),
	array(
		'q' => 'How does TestsBuddi fit?',
		'a' => 'TestsBuddi helps draft and review test cases. theTestRo then records, runs, and maintains the approved automation.',
	),
	array(
		'q' => 'Who owns the suite when you leave?',
		'a' => 'We agree this before recording begins. The engagement sets where flows are held and who maintains them.',
	),
	array(
		'q' => 'Where is the product documentation?',
		'a' => 'Product information is on thetestro.com.',
	),
);

$p = array(
	'crumb'           => 'theTestRo',
	'crumbParent'     => array(
		'label' => 'AI Accelerators',
		'href'  => '/accelerators',
	),
	'kicker'          => 'AI Accelerators',
	'title'           => 'No-Code Test Automation Platform for Web and API Testing',
	'heroTitleHtml'   => 'No-Code Test Automation<br><span>Platform</span><br>for Web and API Testing',
	'heroDescription' => 'theTestRo is the no-code test automation platform built in-house by Optimworks. Your team records journeys and replays them in any environment. You can test web and APIs together. Self-healing keeps suites stable. Tests run by fixed rules, not by an LLM.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See how it works',
	'signalIcon'      => 'i-gear',
	'signal'          => array( 'No code', 'No LLM', 'Web and API' ),
	'lede'            => 'theTestRo is the no-code test automation platform built in-house by Optimworks. Your team records journeys and replays them in any environment. You can test web and APIs together. Self-healing keeps suites stable. Tests run by fixed rules, not by an LLM.',
	'covers'          => array(
		'No code',
		'Capture and replay',
		'Web and API',
		'Self-healing',
		'Cloud parallel',
		'Reporting',
	),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'testro-scope',
	'image'           => $ow_img . '/thetestro-concept.jpg',
	'imageAlt'        => 'Path from record and replay through heal and report to a named review',
	'triggerTitle'    => 'Why Automation Stalls',
	'triggerText'     => 'Automation stalls when it relies on code and constant repair. theTestRo helps teams get coverage faster. You do not need a large automation codebase. You do not need an LLM in the run.',
	'triggers'        => array(
		array(
			'icon'  => 'i-tools',
			'title' => 'Script development is slow',
			'text'  => 'New coverage waits for people who can write and maintain framework code. Writing tests takes longer than the release cycle allows.',
		),
		array(
			'icon'  => 'i-gear',
			'title' => 'Small UI changes break the suite',
			'text'  => 'Flaky runs and locator fixes eat the sprint. Results lose trust, even when the product is fine.',
		),
		array(
			'icon'  => 'i-users',
			'title' => 'Too few people can contribute',
			'text'  => 'A large coded suite creates a bottleneck. Only a few specialists can work on it. The rest of the team stays on manual testing.',
		),
		array(
			'icon'  => 'i-bot',
			'title' => 'LLM-dependent execution is not suitable',
			'text'  => 'Some teams need light, repeatable automation. They want behavior they can inspect, not a model that decides how a test runs.',
		),
	),
	'scopeEyebrow'    => 'What it does',
	'scopeTitle'      => 'What theTestRo Does',
	'scopeText'       => 'Record once. Replay. Keep the suite moving. It is a no-code platform to create, run, and maintain web and API automation, with no LLM.',
	'scope'           => array(
		array(
			'icon'   => 'i-monitor',
			'title'  => 'No-Code Record and Replay Test Automation',
			'text'   => 'You record a full journey by doing the steps in your app. Elements are named in plain, readable commands. You do not write locators by hand.',
			'output' => 'recorded flows',
		),
		array(
			'icon'   => 'i-globe',
			'title'  => 'Capture Once, Replay Anywhere',
			'text'   => 'Record a flow once. Replay it in any environment and in every cycle. Reusable parts and parameterized data mean you never rewrite the same steps.',
			'output' => 'reusable replay',
		),
		array(
			'icon'   => 'i-cloud',
			'title'  => 'Web and API Test Automation Together',
			'text'   => 'Check user journeys and backend APIs in one platform. You do not need two separate toolchains.',
			'output' => 'end-to-end coverage',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Self-Healing Test Automation',
			'text'   => 'The platform spots interface changes and fixes broken locators by rules. Maintenance does not stall the suite.',
			'output' => 'stable runs',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Parallel Cloud Test Execution',
			'text'   => 'Run many cases at the same time on cloud systems. This shortens the run time before a release.',
			'output' => 'faster cycles',
		),
		array(
			'icon'   => 'i-book',
			'title'  => 'Execution Reports',
			'text'   => 'Watch a live replay. Then read pass and fail results with logs and screenshots. You get enough detail to debug without guessing.',
			'output' => 'inspectable evidence',
		),
	),
	'boundaryLabel'   => 'What This Is',
	'boundary'        => 'This is our in-house automation platform. It does not replace Functional Testing. It does not replace a coded suite when that suite is the better long-term fit. The matching service is <a href="' . ow_home( '/services/test-automation-services' ) . '">Test Automation</a>. Playwright in an existing repository can still be considered when we scope the work.',
	'spotlight'       => function () {
		?>
		<div class="fr-callout reveal">
			<div>
				<h2>Where the Draft Comes From: TestsBuddi</h2>
				<p>TestsBuddi supports test design and review. theTestRo records, runs, and maintains the automation, with no LLM. Both tools are built and used in-house by Optimworks.</p>
			</div>
		</div>
		<?php
		ow_accelerator_callout(
			array(
				'kicker' => 'Where the draft comes from',
				'name'   => 'TestsBuddi',
				'icon'   => 'i-bot',
				'href'   => ow_home( '/testsbuddi' ),
				'link'   => 'See the governed platform',
				'text'   => 'TestsBuddi supports test design and review. theTestRo records, runs, and maintains the automation, with no LLM.',
				'steps'  => array(
					array(
						'n'     => 'Draft',
						'title' => 'Draft',
						'text'  => 'Cases come from knowledge you own. Approved sources are used to prepare draft test cases for review.',
					),
					array(
						'n'     => 'Run',
						'title' => 'Run',
						'text'  => 'theTestRo records and replays approved work. No-code capture, web and API checks, and self-healing follow fixed rules.',
					),
					array(
						'n'     => 'Sign',
						'title' => 'Sign',
						'text'  => 'An engineer reviews the evidence. Reports, logs and screenshots are read with product context and release risk in mind.',
					),
				),
				'footer' => 'Both tools are built and used in-house by Optimworks.',
			)
		);
	},
	'deliveryTitle'   => 'How the Work Runs',
	'deliveryText'    => 'We record, replay, and review within an agreed scope. We agree the approach around your product, your environments, and the evidence your team needs.',
	'delivery'        => array(
		array(
			'phase'  => 'Record (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Capture the agreed journeys by doing the actions. Reusable steps are stored, so framework code is not the starting point.',
			'output' => 'recorded flows',
		),
		array(
			'phase'  => 'Replay (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Run the same flows in the agreed environments. Include web and API checks, and parallel cloud runs when the scope needs them.',
			'output' => 'execution results',
		),
		array(
			'phase'  => 'Keep (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Apply self-healing and reusable parts when the interface changes. Maintenance does not stall the next cycle.',
			'output' => 'maintained suite',
		),
		array(
			'phase'  => 'Review (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Read reports, logs, and screenshots. Explain the risk that remains, in the context of your product.',
			'output' => 'test evidence',
		),
	),
	'ownershipTitle'  => 'Who Owns the Outcome',
	'ownershipHead'   => 'Agree ownership before recording begins.',
	'ownershipText'   => 'Assets, runs and reviews should each have a named owner. The engagement sets where recorded flows live, who reviews results, and how maintenance works.',
	'ownershipItems'  => array(
		array( 'Recording', 'Agree the journeys, environments, and data used for capture and replay.' ),
		array( 'Execution', 'Runs are deterministic and rules-based. There is no LLM in the run path.' ),
		array( 'Review', 'Assess reports and failures in the context of the product.' ),
		array( 'Continuity', 'Write down who is responsible for maintenance and handover.' ),
	),
	'ownershipIcon'   => 'i-gear',
	'proofTitle'      => 'What You Receive',
	'proofText'       => 'Faster cycles without handing the run to a model. These are product capabilities of theTestRo. They show how the platform is designed to work. They are not a forecast for every engagement.',
	'proofLeft'       => array(
		'kicker' => '40x',
		'title'  => '40x faster test creation',
		'text'   => 'People can create and run automated tests without waiting for a coding specialist.',
	),
	'proofMid'        => array(
		'from'  => 'Hours',
		'to'    => 'Minutes',
		'title' => 'Hours to minutes',
		'text'  => 'Recording, replay, and parallel cloud runs cut the time spent creating and running checks.',
	),
	'proofRight'      => array(
		'kicker' => 'One',
		'title'  => 'One web and API platform',
		'text'   => 'User journeys and backend APIs are checked together. Every replay gives reports, logs, and screenshots.',
	),
	'ecoTitle'        => 'Tools on the Engagement',
	'ecoText'         => 'We check the fit with your current stack. We review your frameworks, repositories, and CI pipelines when we scope the work. Recorded flows can sit next to a coded suite when that is the better long-term fit.',
	'tools'           => array(
		array(
			't'     => 'Automation',
			'tools' => array(
				ow_tool( 'thetestro.png', 'theTestRo' ),
				ow_tool( 'playwright', 'Playwright' ),
				ow_tool( 'selenium', 'Selenium' ),
			),
		),
		array(
			't'     => 'Common browsers',
			'tools' => array(
				ow_tool( 'chrome', 'Chrome' ),
				ow_tool( 'firefox', 'Firefox' ),
				ow_tool( 'safari', 'Safari' ),
				ow_tool( 'edge', 'Edge' ),
			),
		),
		array(
			't'     => 'Delivery tools',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'gitlab', 'GitLab' ),
			),
		),
	),
	'extra'           => function () {
		?>
		<aside class="acc-ext reveal">
			<strong>theTestRo has its own product site.</strong>
			<p>Visit thetestro.com for product details.</p>
			<a href="https://thetestro.com" rel="noopener" target="_blank">Visit thetestro.com</a>
		</aside>
		<?php
	},
	'engageTitle'     => 'How to Start',
	'engage'          => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'We assess one focused automation need, within an agreed one-week scope.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded automation',
			'text'  => 'Our engineers work in your delivery cycle, on the automation priorities you agree on.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed automation',
			'text'  => 'Optimworks manages an agreed automation scope and reports results to your team.',
		),
	),
	'faqTitle'        => 'Frequently Asked Questions',
	'faq'             => $faq,
	'closeEyebrow'    => 'Start with One Journey',
	'closeTitle'      => 'Record one valuable flow in the real environment.',
	'closeText'       => 'Tell us which journeys you need to automate, whether the scope is web, API, or both, and how you handle maintenance today.',
	'closeLink'       => 'Discuss your current suite',
	'closeCta'        => 'Start a Pilot Week',
	'closeHref'       => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
