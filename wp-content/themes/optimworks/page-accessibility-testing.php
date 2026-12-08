<?php
/*
Template Name: Accessibility Testing
*/
/**
 * Accessibility Testing — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p = array(
	'crumb'           => 'Accessibility testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Accessibility Testing Services Company',
	'heroTitleHtml'   => 'Accessibility Testing<br><span>Services</span><br>Company',
	'heroDescription' => 'Optimworks provides accessibility testing services for websites and web apps. We test keyboard use, screen readers, contrast, and forms against a named WCAG level. Every finding comes with evidence another engineer can verify. Your owner keeps the release decision.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-users',
	'signal'          => array( 'Standard agreed', 'Keyboard exercised', 'Reader evidenced' ),
	'lede'            => 'Optimworks provides accessibility testing services for websites and web apps. We test keyboard use, screen readers, contrast, and forms against a named WCAG level. Every finding comes with evidence another engineer can verify. Your owner keeps the release decision.',
	'covers'          => array( 'WCAG 2.2', 'Keyboard', 'Screen readers', 'Contrast', 'Forms', 'Evidence' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'a11y-scope',
	'image'           => 'accessibility-testing-concept.jpg',
	'imageAlt'        => 'Accessibility path from audit and keyboard through screen reader and contrast to a named conformance report',
	'heroBg'          => 'accessibility-testing-background.jpg',
	'triggerTitle'    => 'When a Journey Works with a Mouse but Blocks Other Users',
	'triggerText'     => 'Keyboard, focus, screen reader, and contrast checks give evidence that scans cannot. That evidence matters for real users and for web accessibility compliance.',
	'triggers'        => array(
		array(
			'icon'  => 'i-monitor',
			'title' => 'Keyboard users cannot complete key journeys',
			'text'  => 'Mouse-based checks pass. Tab order, focus and keyboard use were never verified.',
		),
		array(
			'icon'  => 'i-compass',
			'title' => 'Automated scan results lack context',
			'text'  => 'You have a list of issues. There are no agreed journeys, no named standard, and no evidence your owner can act on.',
		),
		array(
			'icon'  => 'i-users',
			'title' => 'Design review has not verified the build',
			'text'  => 'Labels and colours look right. Screen reader announcements were never tested.',
		),
		array(
			'icon'  => 'i-gear',
			'title' => 'Fixes are closed without a retest',
			'text'  => 'A ticket changes status. Nobody repeated the original keyboard or screen reader path.',
		),
	),
	'scopeTitle' => 'What We Cover: WCAG 2.2 AA Testing for Agreed Journeys',
	'scopeText'  => 'Our accessibility testing services check the journeys that matter against a named standard. Functional Testing still covers typical user behaviour.',
	'scope'      => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'Agreed Journeys and Standard',
			'text'   => 'We record the journeys, platforms, and WCAG level before testing starts. Every finding then ties to a clear brief.',
			'output' => 'named standard',
		),
		array(
			'icon'   => 'i-monitor',
			'title'  => 'Keyboard Accessibility Testing',
			'text'   => 'Our keyboard accessibility testing checks tab order, visible focus, traps, and use without a pointer. A person must be able to finish the journey from the keyboard.',
			'output' => 'keyboard results',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'Screen Reader Testing',
			'text'   => 'Our screen reader testing checks names, roles, states, and announcements on the agreed journeys. We use the screen readers we agree with you.',
			'output' => 'reader results',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Contrast and Alternatives',
			'text'   => 'We check colour contrast, text alternatives and control names. Content should not depend on sight alone.',
			'output' => 'contrast evidence',
		),
		array(
			'icon'   => 'i-gear',
			'title'  => 'Forms and Errors',
			'text'   => 'We check labels, required fields, error text, and recovery. A blocked form must be announced and easy to fix.',
			'output' => 'form evidence',
		),
		array(
			'icon'   => 'i-book',
			'title'  => 'WCAG Compliance Testing and Evidence',
			'text'   => 'Our WCAG compliance testing logs each issue by criterion. The report names what held, what failed, and the risk that remains. Your authorised owner keeps the release decision.',
			'output' => 'named report',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service tests access with keyboard and assistive technology against a named standard. Typical user journeys belong to <a href="' . ow_home( '/services/functional-regression-testing' ) . '">Functional Testing</a>. Repeatable execution of approved checks belongs to <a href="' . ow_home( '/services/test-automation-services' ) . '">Automation Testing</a>.',
	'spotlight'     => '<div class="fr-callout reveal"><div><h2>Why Website Accessibility Testing Needs More Than a Scan</h2><p>A scan is a good start. It cannot tell you whether a person can finish a task. Website accessibility testing needs engineers who work the real journeys with real assistive technology. Our accessibility audit services use both. Scans give the input. Engineers give the proof. Laws such as the ADA and the European Accessibility Act make that proof valuable. Testing gives you evidence. It does not replace legal advice.</p></div></div><div class="fr-callout reveal"><div><h2>Accessibility Testing for Websites and Web Apps</h2><p>Our accessibility testing for websites covers sign-in, search, checkout, forms, and content pages. We test on the browsers and platforms you agree with us. The method stays the same on every journey. We name the standard first, test second, and report third.</p></div></div>',
	'deliveryTitle' => 'How the Work Runs: Name the Standard Before Testing',
	'deliveryText'  => 'Each phase has a named owner and an output your product owner can inspect.',
	'delivery'      => array(
		array(
			'phase'  => 'Scope (QA lead and product owner)',
			'owner'  => 'QA lead and product owner',
			'text'   => 'Agree on the journeys, platforms, assistive technology, and WCAG level. Testing does not start until that agreement is written.',
			'output' => 'accessibility brief',
		),
		array(
			'phase'  => 'Audit (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Run automated checks as an input. Rank the results against your agreed journeys. A scan list is not the result.',
			'output' => 'candidate list',
		),
		array(
			'phase'  => 'Exercise (QA team)',
			'owner'  => 'QA team',
			'text'   => 'Work the agreed journeys with a keyboard and screen readers. Capture enough context for another engineer to reproduce each finding.',
			'output' => 'findings and evidence',
		),
		array(
			'phase'  => 'Report (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Rank findings by their effect on the agreed journeys. State the risk that remains against the named standard.',
			'output' => 'accessibility report',
		),
		array(
			'phase'  => 'Retest (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Retest agreed fixes on the same journeys. Update the risk view. Your authorised owner decides on release.',
			'output' => 'updated recommendation',
		),
	),
	'ownershipTitle' => 'Who Owns the Outcome: Evidence and Retest Steps Stay with You',
	'ownershipHead'  => 'Your team receives evidence it can reproduce and retest.',
	'ownershipText'  => 'Our accessibility testing services leave the standard, journeys, evidence, and retest status with your product and engineering teams.',
	'ownershipItems' => array(
		array( 'Standard', 'Testing is measured against a named WCAG level and agreed journeys.' ),
		array( 'Evidence', 'Each finding has enough context for another engineer to reproduce it.' ),
		array( 'Report', 'The remaining risk is named. Your owner keeps the release decision.' ),
		array( 'Continuity', 'A named owner on your team can explain the last report and the next retest.' ),
	),
	'ownershipIcon' => 'i-users',
	'proofTitle'    => 'What You Keep: Reproducible Findings Against a Named WCAG Level',
	'proofText'     => 'A generic pass rate does not show whether users can finish key journeys. We give you the agreed standard, the evidence, the impact, and the retest status.',
	'proofLeft'     => array(
		'kicker' => 'Standard',
		'title'  => 'Standard named before work starts',
		'text'   => 'Journeys, platforms, and WCAG level are recorded, so the work cannot drift into a generic scan.',
	),
	'proofMid' => array(
		'from'  => 'Keyboard',
		'to'    => 'Reader',
		'title' => 'Findings you can reproduce',
		'text'  => 'Each finding has enough context for another engineer to confirm it on the same journey.',
	),
	'proofRight' => array(
		'kicker' => 'Verdict',
		'title'  => 'Access still blocked',
		'text'   => 'You see what held, what failed, and the risk that remains against the agreed standard.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We choose checks and platforms for your product. We work with the browsers, platforms, and delivery tools your team already uses and can own.',
	'tools'    => array(
		array(
			't'     => 'Assessment',
			'tools' => array(
				ow_tool( 'lighthouse', 'Lighthouse' ),
				ow_tool( 'w3c', 'W3C' ),
				ow_tool( 'storybook', 'Storybook' ),
				ow_tool( 'figma', 'Figma' ),
			),
		),
		array(
			't'     => 'Browsers',
			'tools' => array(
				ow_tool( 'chrome', 'Chrome' ),
				ow_tool( 'firefox', 'Firefox' ),
				ow_tool( 'safari', 'Safari' ),
				ow_tool( 'edge', 'Edge' ),
			),
		),
		array(
			't'     => 'Platforms',
			'tools' => array(
				ow_tool( 'apple', 'Apple' ),
				ow_tool( 'android', 'Android' ),
			),
		),
		array(
			't'     => 'CI and runners',
			'tools' => array(
				ow_tool( 'playwright', 'Playwright' ),
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
			),
		),
	),
	'engageTitle' => 'How to Start: Begin with the Journey That Costs Most to Get Wrong',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'Prove one agreed journey with a keyboard and a screen reader in your environment. Do it before you commit to a broader programme.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded Accessibility Testing',
			'text'  => 'Our engineers work inside your release cadence. Keyboard, reader, and evidence stay current as the product changes.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed Accessibility Quality',
			'text'  => 'Optimworks runs the agreed testing and reporting. Your team keeps the product and the release decision.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What are accessibility testing services?',
			'a' => 'They check whether people can use your site with a keyboard, a screen reader, and other assistive technology. We test against a named WCAG level and give evidence your team can repeat.',
		),
		array(
			'q' => 'What is WCAG 2.2 AA testing?',
			'a' => 'WCAG 2.2 AA testing checks your journeys against the AA level of the Web Content Accessibility Guidelines, version 2.2. We log each issue by criterion, so you can see what to fix first.',
		),
		array(
			'q' => 'Is an automated scan enough for website accessibility testing?',
			'a' => 'No. A scan flags possible issues but cannot judge whether a person can finish a task. Engineers must work the real journeys with a keyboard and screen readers.',
		),
		array(
			'q' => 'What do keyboard accessibility testing and screen reader testing cover?',
			'a' => 'Keyboard accessibility testing checks tab order, focus, and use without a mouse. Screen reader testing checks names, roles, states, and announcements. Both run on journeys we agree with you.',
		),
		array(
			'q' => 'What do accessibility audit services deliver?',
			'a' => 'You get a report of findings by criterion, with evidence, impact, and fix priority. We retest agreed fixes. It is evidence against a named standard, not legal advice.',
		),
	),
	'closeEyebrow' => 'Start with One Journey',
	'closeTitle'   => 'Assess one agreed journey with a keyboard and a screen reader.',
	'closeText'    => 'Bring the journey, the platforms, and the issue that worries your team. We will find the smallest useful slice for keyboard and screen reader evidence against a named standard.',
	'closeLink'    => 'Or discuss the current access risk',
	'closeCta'     => 'Start a Pilot Week',
	'closeHref'    => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
