<?php
/*
Template Name: Security Penetration Testing
*/
/**
 * Application Security Testing — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p = array(
	'crumb'           => 'Security testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Best Security Testing Services',
	'heroTitleHtml'   => 'Best Security<br><span>Testing</span><br>Services',
	'heroDescription' => 'Optimworks offers security testing services for your web apps. Our application security testing services work within a written scope. We check who can log in, what each user can see, and how your app is set up. Every finding comes with steps your team can repeat. We retest after each fix.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-shield',
	'signal'          => array( 'Scope agreed', 'Surfaces mapped', 'Risk reported' ),
	'lede'            => 'Optimworks offers security testing services for your web apps. Our application security testing services work within a written scope. We check who can log in, what each user can see, and how your app is set up. Every finding comes with steps your team can repeat. We retest after each fix.',
	'covers'          => array( 'Scope', 'Access', 'Configuration', 'Evidence', 'Report', 'Retest' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'sec-scope',
	'image'           => 'security-testing-concept.jpg',
	'imageAlt'        => 'Security path from agreed scope and surface map through authorised exercise and evidence to a named report',
	'heroBg'          => 'security-penetration-testing-background.jpg',
	'triggerTitle'    => 'When You Need Application Security Testing',
	'triggerText'     => 'Functional tests do not cover every security risk. You need focused checks on access, sessions, and settings. You also need findings your team can repeat.',
	'triggers'        => array(
		array(
			'icon'  => 'i-monitor',
			'title' => 'Negative access cases are not covered',
			'text'  => 'Expected journeys pass. Nobody has tried blocked roles, expired sessions, or locked data.',
		),
		array(
			'icon'  => 'i-compass',
			'title' => 'Scan results lack context',
			'text'  => 'You have a list of possible issues. There is no scope, no reason for the risk level, and no proof.',
		),
		array(
			'icon'  => 'i-shield',
			'title' => 'Settings have not been reviewed',
			'text'  => 'Build, runtime, and library settings were never checked for the apps in scope.',
		),
		array(
			'icon'  => 'i-gear',
			'title' => 'Findings are closed without a retest',
			'text'  => 'A ticket changes status. Nobody ran the original steps again.',
		),
	),
	'scopeTitle' => 'What We Cover: Web Application Security Testing',
	'scopeText'  => 'Our web application security testing covers access, sessions, settings, and misuse cases. Functional Testing covers normal journeys. API Testing covers contracts.',
	'scope'      => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'Scope and Testing Rules',
			'text'   => 'We write down assets, environments, accounts, test windows, and exclusions first. All work stays inside that agreement.',
			'output' => 'agreed scope',
		),
		array(
			'icon'   => 'i-globe',
			'title'  => 'Surface Mapping',
			'text'   => 'We map apps, services, roles, and data stores. Testing then targets the agreed assets.',
			'output' => 'surface map',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'Authentication and Session Security Testing',
			'text'   => 'We test how logins, tokens, and sessions behave. We check expiry, reuse, and what happens after logout.',
			'output' => 'access results',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Access Control and Role-Based Security Testing',
			'text'   => 'We check that each role reaches only what it should. Locked data must stay locked.',
			'output' => 'access results',
		),
		array(
			'icon'   => 'i-gear',
			'title'  => 'Security Misconfiguration Review',
			'text'   => 'We review build and runtime settings for the agreed assets. Each weak setting comes with a fix.',
			'output' => 'configuration findings',
		),
		array(
			'icon'   => 'i-cloud',
			'title'  => 'Dependency and Container Vulnerability Testing',
			'text'   => 'We check the libraries and images your app uses. We report the issues that matter for your scope.',
			'output' => 'dependency findings',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Penetration Testing Services Within a Written Scope',
			'text'   => 'Our penetration testing services try agreed-upon misuse cases within an approved window. Each finding has enough detail for your team to repeat it.',
			'output' => 'reproducible findings',
		),
		array(
			'icon'   => 'i-book',
			'title'  => 'Evidence and Report',
			'text'   => 'The report lists affected assets, proof, the reason for each risk level, fix advice, and the risk that remains.',
			'output' => 'Security testing report',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service tests agreed security cases and settings. User journeys belong to <a href="' . ow_home( '/services/functional-regression-testing' ) . '">Functional Testing</a>. Service contracts belong to <a href="' . ow_home( '/services/api-testing-services' ) . '">API Testing</a>.',
	'spotlight'     => '<div class="fr-callout reveal"><div><h2>What Is Application Security Testing?</h2><p>Application security testing finds weak spots in your app. A scan gives you a list of possible issues. A scoped test goes further. It tries real misuse cases and shows which problems are real.</p></div></div><div class="fr-callout reveal"><div><h2>OWASP Top 10 Security Testing</h2><p>Many risks fall into well-known groups. Our OWASP Top 10 security testing covers the groups that fit your scope. Examples include broken access control and weak settings. The written scope decides what we test.</p></div></div><div class="fr-callout reveal"><div><h2>Security Retesting and Remediation Verification</h2><p>A closed ticket does not mean a fixed bug. Our security retesting and remediation verification repeats the original steps after your fix. Then we update the finding. You see what is fixed and what is still open.</p></div></div><div class="fr-callout reveal"><div><h2>Scoped Security Testing for SaaS Applications</h2><p>SaaS products ship often. They serve many customers and use roles and tenants. Our scoped security testing for SaaS applications fits that pace. We start with one risky area, such as login or a data-heavy feature. Then we add more as your app grows.</p></div></div>',
	'deliveryTitle' => 'How the Work Runs',
	'deliveryText'  => 'Agree the scope first. Each step has a named owner and an output your security owner can check.',
	'delivery'      => array(
		array(
			'phase'  => 'Scope (QA lead and your security owner)',
			'owner'  => 'QA lead and your security owner',
			'text'   => 'Agree on assets, environments, accounts, windows, contacts, and exclusions before testing starts.',
			'output' => 'Testing brief',
		),
		array(
			'phase'  => 'Map (QA lead)',
			'owner'  => 'QA lead',
			'text'   => 'Find the surfaces, roles, and data that need focused checks.',
			'output' => 'Surface map',
		),
		array(
			'phase'  => 'Test (QA team)',
			'owner'  => 'QA team',
			'text'   => 'Run the agreed checks in the approved window. Write down steps so another engineer can repeat each finding.',
			'output' => 'Findings and evidence',
		),
		array(
			'phase'  => 'Report (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Explain what is affected, why it matters, how to fix it, and what risk remains.',
			'output' => 'Security report',
		),
		array(
			'phase'  => 'Retest (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Retest the agreed fixes and update each finding. Your owners decide on release and risk.',
			'output' => 'Retest report',
		),
	),
	'ownershipTitle' => 'What You Receive and Who Owns the Outcome',
	'ownershipHead'  => 'Your team can repeat every finding and track every fix.',
	'ownershipText'  => 'The brief, the proof, the risk reasons, and the retest status stay with you.',
	'ownershipItems' => array(
		array( 'Scope written before work starts', 'Assets, windows, and exclusions are on paper. Testing stays inside them.' ),
		array( 'Findings you can verify', 'Each finding has enough detail for another engineer to confirm it.' ),
		array( 'Clear fix status', 'You see open findings, retest results, and the risk that remains.' ),
		array( 'Decisions stay with you', 'Your security and product owners decide on fixes, risk, and release.' ),
	),
	'ownershipIcon' => 'i-shield',
	'proofTitle'    => 'What You Receive',
	'proofText'     => 'Your team can repeat every finding and track every fix.',
	'proofLeft'     => array(
		'kicker' => 'Scope',
		'title'  => 'Scope written before work starts',
		'text'   => 'Assets, windows, and exclusions are on paper. Testing stays inside them.',
	),
	'proofMid' => array(
		'from'  => 'Test',
		'to'    => 'Evidence',
		'title' => 'Findings you can verify',
		'text'  => 'Each finding has enough detail for another engineer to confirm it.',
	),
	'proofRight' => array(
		'kicker' => 'Report',
		'title'  => 'Clear fix status',
		'text'   => 'You see open findings, retest results, and the risk that remains.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We pick tools to suit the agreed scope. We use the security, library, and delivery tools your team already uses and can own.',
	'tools'    => array(
		array(
			't'     => 'Assessment',
			'tools' => array(
				ow_tool( 'burpsuite', 'Burp Suite' ),
				ow_tool( 'owasp', 'OWASP' ),
				ow_tool( 'wireshark', 'Wireshark' ),
			),
		),
		array(
			't'     => 'Libraries and settings',
			'tools' => array(
				ow_tool( 'snyk', 'Snyk' ),
				ow_tool( 'trivy', 'Trivy' ),
				ow_tool( 'sonar', 'Sonar' ),
			),
		),
		array(
			't'     => 'Environments',
			'tools' => array(
				ow_tool( 'docker', 'Docker' ),
				ow_tool( 'kubernetes', 'Kubernetes' ),
			),
		),
		array(
			't'     => 'CI and delivery',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'gitlab', 'GitLab CI' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
			),
		),
	),
	'engageTitle' => 'How to Start',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'We test one agreed part of your app before you commit to more.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded application security testing',
			'text'  => 'Our engineers work in your release cycle. Scoped tests and evidence stay current as your app changes.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed application security testing',
			'text'  => 'Optimworks runs the agreed checks and reports. Your team keeps fixes and release decisions.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What is the difference between application security testing and penetration testing?',
			'a' => 'Application security testing is the wider term. It covers checks on access, sessions, and settings. Penetration testing is one method within it. We try agreed misuse cases to prove that a weak spot is real. We do both within a written scope.',
		),
		array(
			'q' => 'Do you test for the OWASP Top 10?',
			'a' => 'We test the OWASP Top 10 risks that fall inside your scope. Examples include broken access control and weak settings. The written scope decides what we test.',
		),
		array(
			'q' => 'Do you retest after we fix the findings?',
			'a' => 'Yes. We repeat the original steps after your fix. Then we update the finding. You see what is fixed and what is still open.',
		),
		array(
			'q' => 'Can you test different user roles in our SaaS app?',
			'a' => 'Yes. We test the roles and accounts named in the scope. We check that each role reaches only what it should. Locked data must stay locked.',
		),
		array(
			'q' => 'What happens in the Pilot Week?',
			'a' => 'One experienced engineer tests one agreed part of your app. You get real findings from your own system. A written readout is yours to keep either way.',
		),
	),
	'closeEyebrow' => 'Start with One Surface',
	'closeTitle'   => 'Test one agreed part of your app.',
	'closeText'    => 'Bring the assets, the access model, and the finding that worries your team. We will suggest a useful first scope.',
	'closeLink'    => 'Discuss your current risk',
	'closeCta'     => 'Start a Pilot Week',
	'closeHref'    => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
