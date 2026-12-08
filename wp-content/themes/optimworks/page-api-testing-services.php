<?php
/*
Template Name: API Testing Services
*/
/**
 * API Testing Services — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p = array(
	'crumb'           => 'API testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Best API Testing Services',
	'heroTitleHtml'   => 'Best API<br><span>Testing</span><br>Services',
	'heroDescription' => 'Optimworks provides API testing services for REST, GraphQL, and gRPC. We test contracts, authentication, negative paths, and system handoffs below the user interface. Every failed call comes with the payload, status, and context your team needs to reproduce it. A named engineer gives you a clear view of the remaining risk.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-cloud',
	'signal'          => array( 'Contracts checked', 'Auth exercised', 'Handoffs evidenced' ),
	'lede'            => 'Optimworks provides API testing services for REST, GraphQL, and gRPC. We test contracts, authentication, negative paths, and system handoffs below the user interface. Every failed call comes with the payload, status, and context your team needs to reproduce it. A named engineer gives you a clear view of the remaining risk.',
	'covers'          => array( 'Contract', 'Auth', 'Handoff', 'Schema', 'Ready' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'api-scope',
	'image'           => 'api-testing-concept.jpg',
	'imageAlt'        => 'API path from contract and auth through handoff and schema to a readiness verdict',
	'heroBg'          => 'api-testing-services-background.jpg',
	'triggerTitle'    => 'When You Need API Testing',
	'triggerText'     => 'API testing makes contracts, access rules, and downstream effects visible before integration failures reach customers.',
	'triggers'        => array(
		array(
			'icon'  => 'i-monitor',
			'title' => 'The first response hides a downstream failure',
			'text'  => 'The screen looks fine. Behind it, a timeout, a dropped event, or an unusable payload breaks another system.',
		),
		array(
			'icon'  => 'i-compass',
			'title' => 'The documented contract is never verified',
			'text'  => 'Schemas and examples exist. Nobody has shown they match the running service.',
		),
		array(
			'icon'  => 'i-shield',
			'title' => 'Authentication is only partly tested',
			'text'  => 'Tokens, roles, and expiry are trusted because the happy path works. Refused and replayed calls are not tested.',
		),
		array(
			'icon'  => 'i-gear',
			'title' => 'Consumers find breaking changes after merge',
			'text'  => 'A field, status, or permission changes. Consumers learn in their own testing, not at the provider boundary.',
		),
	),
	'scopeTitle' => 'What We Cover: Contracts, Access and Handoffs at the Service Boundary',
	'scopeText'  => 'This service proves contracts, authentication, and handoffs. Functional Testing still owns the journeys above the interface.',
	'scope'      => array(
		array(
			'icon'   => 'i-cloud',
			'title'  => 'REST API Testing Services',
			'text'   => 'Our REST API testing services exercise endpoints, methods, status codes, and payloads against what your documentation promises. We run positive cases and failure cases side by side.',
			'output' => 'REST test results',
		),
		array(
			'icon'   => 'i-monitor',
			'title'  => 'GraphQL API Testing',
			'text'   => 'GraphQL API testing checks queries, mutations, and error handling against your schema. We look for fields that return incorrect data and requests that we should refuse.',
			'output' => 'GraphQL test results',
		),
		array(
			'icon'   => 'i-compass',
			'title'  => 'API Contract Testing Services',
			'text'   => 'Our API contract testing services run your published agreements, schemas, and examples against the running service. They show where the actual payloads differ from the promise.',
			'output' => 'contract evidence',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'API Authentication and Authorization Testing',
			'text'   => 'API authentication and authorization testing covers tokens, roles, expiry, replay, and least privilege. We test the calls that should succeed and the calls that the system should refuse.',
			'output' => 'Auth and role results',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'API Integration Testing Services',
			'text'   => 'Our API integration testing services exercise service calls, events, and downstream effects together. They find failures that appear after the first response.',
			'output' => 'handoff results',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'API Negative and Boundary Testing',
			'text'   => 'API negative and boundary testing covers malformed input, missing fields, duplicates, ordering, and timeouts. We record the response and status for each case.',
			'output' => 'Negative path evidence',
		),
		array(
			'icon'   => 'i-gear',
			'title'  => 'Data and Idempotency',
			'text'   => 'We check create, update, and retry behavior to catch unwanted state changes and duplicate records.',
			'output' => 'Data behavior evidence',
		),
		array(
			'icon'   => 'i-book',
			'title'  => 'Evidence and Recommendation',
			'text'   => 'A failed call returns enough context to reproduce it. The pack ends with a named view of the risk that remains at the service boundary.',
			'output' => 'named recommendation',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service tests APIs and the systems they connect. User journeys belong to <a href="' . ow_home( '/services/functional-regression-testing' ) . '">Functional Testing</a>. Capacity under load belongs to <a href="' . ow_home( '/services/performance-load-testing' ) . '">Performance Testing</a>. Authorized access and residual risk belong to <a href="' . ow_home( '/services/security-penetration-testing' ) . '">Security Testing</a>.',
	'spotlight'     => '<div class="fr-callout reveal"><div><h2>What Is API Testing?</h2><p>API testing checks how services talk to each other, without going through the screen. It finds faults a user interface hides, such as dropped events, broken fields, or missing permissions.</p></div></div><div class="fr-callout reveal"><div><h2>Microservices API Testing</h2><p>In a microservices system, one change can break many consumers. Our microservices API testing checks each service boundary on its own, and then checks how the services work together. You see which handoffs hold and which one failed first.</p></div></div><div class="fr-callout reveal"><div><h2>API Testing in CI/CD</h2><p>API problems are cheapest to fix on the build that caused them. API testing in CI/CD runs agreed checks inside your pipeline.</p><p>Collections, environments, and fixtures are stored in your repository. Changes follow the same review path as the rest of your code. A breaking change then appears before it merges, not after consumers hit it.</p></div></div>',
	'deliveryTitle' => 'How the Work Runs',
	'deliveryText'  => 'Map the boundary before expanding the collection. Each phase has a named owner and an output your engineering team can inspect.',
	'delivery'      => array(
		array(
			'phase'  => 'Map (QA lead and engineering)',
			'owner'  => 'QA lead and engineering',
			'text'   => 'Identify the services, contracts, consumers, auth model, and the handoffs that would cost the most if they failed.',
			'output' => 'Boundary map',
		),
		array(
			'phase'  => 'Specify (QA lead)',
			'owner'  => 'QA lead',
			'text'   => 'Agree what correct looks like for contracts, permissions, negative paths, and downstream effects. Record what you include in scope and what you defer.',
			'output' => 'API risk brief',
		),
		array(
			'phase'  => 'Design (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Build collections or suites for positive, negative, auth, and integration cases. Drafts stay subject to review.',
			'output' => 'Reviewed collection',
		),
		array(
			'phase'  => 'Exercise (QA team)',
			'owner'  => 'QA team',
			'text'   => 'Run the agreed cases against representative environments. Capture payloads, status, timing, and downstream effects when a call fails.',
			'output' => 'Results and defect evidence',
		),
		array(
			'phase'  => 'Recommend (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Retest fixes and issue a named recommendation on the risk at the service boundary.',
			'output' => 'QA recommendation',
		),
	),
	'ownershipTitle' => 'What You Receive and Who Owns the Outcome',
	'ownershipHead'  => 'Your team keeps the contracts, collections, and evidence.',
	'ownershipText'  => 'We organize them so the team that inherits them can repeat the tests and investigate failures.',
	'ownershipItems' => array(
		array( 'Agreements made testable', 'Schemas, examples, and expected statuses are written, so a later engineer can see what was promised.' ),
		array( 'Failures you can replay', 'Payload, status, and downstream effects are captured, so ownership is clear when a boundary breaks.' ),
		array( 'Collections in your repository', 'Collections, environments and fixtures stay in your source control.' ),
		array( 'A named recommendation', 'You see what held, what failed, and what risk remains.' ),
		array( 'Continuity', 'A named owner on your team can explain the last result and the next change.' ),
	),
	'ownershipIcon' => 'i-shield',
	'proofTitle'    => 'What You Receive',
	'proofText'     => 'Your team keeps the contracts, collections, and evidence.',
	'proofLeft'     => array(
		'kicker' => 'Contract',
		'title'  => 'Agreements made testable',
		'text'   => 'Schemas, examples, and expected statuses are written, so a later engineer can see what was promised.',
	),
	'proofMid' => array(
		'from'  => 'Call',
		'to'    => 'Handoff',
		'title' => 'Failures you can replay',
		'text'  => 'Payload, status, and downstream effects are captured, so ownership is clear when a boundary breaks.',
	),
	'proofRight' => array(
		'kicker' => 'Verdict',
		'title'  => 'A named recommendation',
		'text'   => 'You see what held, what failed, and what risk remains.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We select clients and runners for your environment. We work with the API, schema, and CI tools your engineering team already uses and can own.',
	'tools'    => array(
		array(
			't'     => 'API clients',
			'tools' => array(
				ow_tool( 'postman', 'Postman' ),
				ow_tool( 'insomnia', 'Insomnia' ),
				ow_tool( 'bruno', 'Bruno' ),
				ow_tool( 'hoppscotch', 'Hoppscotch' ),
				ow_tool( 'swagger', 'Swagger' ),
			),
		),
		array(
			't'     => 'Contracts and schemas',
			'tools' => array(
				ow_tool( 'openapi', 'OpenAPI' ),
				ow_tool( 'graphql', 'GraphQL' ),
			),
		),
		array(
			't'     => 'Language runners',
			'tools' => array(
				ow_tool( 'pytest', 'pytest' ),
				ow_tool( 'junit5', 'JUnit' ),
				ow_tool( 'jest', 'Jest' ),
				ow_tool( 'k6', 'k6' ),
			),
		),
		array(
			't'     => 'CI and environments',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'gitlab', 'GitLab CI' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
				ow_tool( 'docker', 'Docker' ),
			),
		),
	),
	'extra' => '<div class="fr-callout reveal"><div><h3>Postman API Testing Services</h3><p>Our Postman API testing services build collections your team can open, read, and run. If you already use Postman, we work in your collections and keep them in your repository.</p></div></div>',
	'engageTitle' => 'How to Start',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'We prove one critical service boundary in your environment before you commit to a wider API testing program.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded API testing',
			'text'  => 'Our engineers work inside your release cadence and keep contracts, collections, and evidence current as services change.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed API quality',
			'text'  => 'Optimworks runs the agreed collection and reporting. Your team keeps the contracts and the release decision.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What are API testing services?',
			'a' => 'They check how services talk to each other, below the user interface. We test contracts, authentication, negative paths, and handoffs. Every failed call comes with the payload, status, and context to reproduce it.',
		),
		array(
			'q' => 'What is API contract testing?',
			'a' => 'It runs your published schemas and examples against the running service. It shows where real payloads differ from what the contract promises.',
		),
		array(
			'q' => 'What is API authentication and authorization testing?',
			'a' => 'It checks tokens, roles, expiry, replay, and least privilege. We test the calls that should succeed and the calls the system should refuse.',
		),
		array(
			'q' => 'What is microservices API testing?',
			'a' => 'It tests each service boundary on its own, then tests how the services work together. You see which handoffs hold and which one failed first.',
		),
		array(
			'q' => 'Can you run API tests in our CI/CD pipeline?',
			'a' => 'Yes. API testing in CI/CD runs agreed checks inside your pipeline. Collections and fixtures stay in your repository, so a breaking change shows up before it merges.',
		),
	),
	'closeEyebrow' => 'Start with One Service',
	'closeTitle'   => 'Prove one critical boundary in your environment.',
	'closeText'    => 'Bring the contract, the collection, and the handoff that worries your team. We will identify the smallest useful slice for proving correctness at the boundary.',
	'closeLink'    => 'Discuss your current APIs',
	'closeCta'     => 'Start a Pilot Week',
	'closeHref'    => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
