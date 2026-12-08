<?php
/*
Template Name: TestsBuddi
*/
/**
 * TestsBuddi — ServiceBuyingPage port of testsbuddi.tsx.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_img = get_template_directory_uri() . '/assets/images';

$faq = array(
	array(
		'q' => 'Does anything run silently?',
		'a' => 'No. A person approves every case. Scripts from approved steps are read before they run.',
	),
	array(
		'q' => 'Is this a TestsBuddi licence?',
		'a' => 'No. TestsBuddi is built and used in-house by Optimworks. We use it on our engagements.',
	),
	array(
		'q' => 'Which sources do you connect?',
		'a' => 'Jira, GitHub, and the knowledge your team already owns. Manual writing stays when a draft would add noise.',
	),
	array(
		'q' => 'How does theTestRo fit?',
		'a' => 'TestsBuddi governs the case. theTestRo runs the approved steps, with rules-based healing you can inspect.',
	),
	array(
		'q' => 'Who owns the cases when you leave?',
		'a' => 'Your team does. A named owner receives the sources, the review record, and the release signal.',
	),
	array(
		'q' => 'Is there a public product site?',
		'a' => 'No. TestsBuddi has no public site. It is used on Optimworks engagements.',
	),
);

$p = array(
	'crumb'           => 'TestsBuddi',
	'crumbParent'     => array(
		'label' => 'AI Accelerators',
		'href'  => '/accelerators',
	),
	'kicker'          => 'AI Accelerators',
	'title'           => 'AI Test Management Platform with Human Approval and Release Gates',
	'heroTitleHtml'   => 'AI Test Management Platform<br><span>with Human Approval</span><br>and Release Gates',
	'heroDescription' => 'TestsBuddi is an AI test management platform built in-house by Optimworks. It drafts test cases from what you already have. It keeps a living knowledge base. A person moves each case from draft to approved. Scripts never run silently.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See how it works',
	'signalIcon'      => 'i-bot',
	'signal'          => array( 'Intake mapped', 'Human approved', 'Never silent' ),
	'lede'            => 'TestsBuddi is an AI test management platform built in-house by Optimworks. It drafts test cases from what you already have. It keeps a living knowledge base. A person moves each case from draft to approved. Scripts never run silently.',
	'covers'          => array( 'Intake', 'Knowledge', 'Review', 'Gate', 'Signal', 'Handover' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'buddi-scope',
	'image'           => $ow_img . '/testsbuddi-concept.jpg',
	'imageAlt'        => 'Path from intake and draft through approval and gate to a named signal',
	'triggerTitle'    => 'Why a Generated List Is Not a Release Signal',
	'triggerText'     => 'Problems show up in review, knowledge, and unsigned scripts. They show up long before a missed journey becomes a production bug.',
	'triggers'        => array(
		array(
			'icon'  => 'i-bot',
			'title' => 'Cases appear faster than anyone can read them',
			'text'  => 'A generator fills a folder. Nobody can say which drafts were accepted, which were wrong, and which never matched the product.',
		),
		array(
			'icon'  => 'i-book',
			'title' => 'Knowledge lives in chat',
			'text'  => "The next draft is generic. Last week's labels, flows, and business rules never reached a place the platform can reuse.",
		),
		array(
			'icon'  => 'i-shield',
			'title' => 'The gate has no clear criteria',
			'text'  => 'Impact and defects sit in two tools. Nobody can call PASS, WARN, or BLOCK for a release.',
		),
		array(
			'icon'  => 'i-gear',
			'title' => 'Scripts run unsigned',
			'text'  => 'Automation is built from a draft and run because the model sounded sure. No person read the steps.',
		),
	),
	'scopeEyebrow'    => 'What it does',
	'scopeTitle'      => 'What TestsBuddi Does',
	'scopeText'       => 'It starts with what you already have. Then a person decides. This is not a blank prompt. It is not a generator that merges on its own. It is one governed path from intake to a release signal.',
	'scope'           => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'AI Test Case Generation from Jira and GitHub',
			'text'   => 'TestsBuddi drafts cases from Jira, GitHub, and the knowledge your team already owns. Manual writing stays when a draft would only add noise.',
			'output' => 'source map',
		),
		array(
			'icon'   => 'i-book',
			'title'  => 'A Living Test Knowledge Base',
			'text'   => 'Better knowledge in means better tests out. The base grows as your product and suite change. The next draft is less generic than the last.',
			'output' => 'reusable knowledge',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'Test Coverage Review',
			'text'   => 'TestsBuddi scores how complete your coverage is. It suggests missing scenarios and flags duplicates. A person still chooses what enters the pack.',
			'output' => 'review record',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Human-Approved AI Test Generation',
			'text'   => 'Each case moves from draft to ready to approved. A human stays in the loop. Nothing becomes a release check because a model sounded sure.',
			'output' => 'approved cases',
		),
		array(
			'icon'   => 'i-tools',
			'title'  => 'Test Planning and Run Management',
			'text'   => 'You approve a case in the same place where you plan and run it. Pass, fail, and skip all stay visible.',
			'output' => 'planned run',
		),
		array(
			'icon'   => 'i-globe',
			'title'  => 'QA Release Gate: PASS, WARN or BLOCK',
			'text'   => 'TestsBuddi reads impact and defects through GitHub and Jira. It gives a PASS, WARN, or BLOCK signal for the release. Scripts from approved steps are reviewed, stored, and reused.',
			'output' => 'PASS / WARN / BLOCK',
		),
	),
	'boundaryLabel'   => 'What This Is',
	'boundary'        => 'This is our in-house platform. The matching service is <a href="' . ow_home( '/services/ai-assisted-test-case-generation' ) . '">AI-Assisted Test Case Generation</a>. theTestRo runs approved steps when the pack needs automation. There is no public product site.',
	'spotlight'       => function () {
		?>
		<div class="fr-callout reveal">
			<div>
				<h2>Where Approved Steps Run: theTestRo</h2>
				<p>TestsBuddi governs the case. theTestRo runs the signed pack. Healing follows rules you can inspect. A person still signs.</p>
			</div>
		</div>
		<?php
		ow_accelerator_callout(
			array(
				'kicker' => 'Where approved steps run',
				'name'   => 'theTestRo',
				'icon'   => 'i-gear',
				'href'   => ow_home( '/thetestro' ),
				'link'   => 'See the deterministic runner',
				'text'   => 'TestsBuddi governs the case. theTestRo runs the signed pack. Healing follows rules you can inspect. A person still signs.',
				'steps'  => array(
					array(
						'n'     => 'Approve',
						'title' => 'Approve',
						'text'  => 'A human moves the case from draft to ready to approved. Unsigned model output is not a test strategy.',
					),
					array(
						'n'     => 'Run',
						'title' => 'Run',
						'text'  => 'theTestRo runs what was signed. Heals are logged. Failures name a step. Playwright export is available when the repo needs code.',
					),
					array(
						'n'     => 'Gate',
						'title' => 'Gate',
						'text'  => 'The release gets a PASS, WARN, or BLOCK signal that a release owner can read. Green is not safe until a named engineer approves the recommendation.',
					),
				),
				'footer' => 'Both tools are built and used by Optimworks. They are not licensed or rebadged. Nothing runs silently.',
			)
		);
	},
	'deliveryTitle'   => 'How the Work Runs',
	'deliveryText'    => 'Review the draft before it becomes a gate. Each step has a named owner and an output your engineering team can inspect.',
	'delivery'        => array(
		array(
			'phase'  => 'Intake (QA lead and product owner)',
			'owner'  => 'QA lead and product owner',
			'text'   => 'Connect Jira, GitHub, and the knowledge your team already has. Name the coverage that would cost the most if it were missing.',
			'output' => 'intake map',
		),
		array(
			'phase'  => 'Draft (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Create first-pass cases from that material. Drafts stay drafts until review.',
			'output' => 'draft set',
		),
		array(
			'phase'  => 'Approve (experienced QA engineer)',
			'owner'  => 'Experienced QA engineer',
			'text'   => 'Review, revise, or reject each draft. Record why a draft did not enter the pack.',
			'output' => 'approved cases',
		),
		array(
			'phase'  => 'Gate (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Plan and run the pack, then attach a PASS, WARN, or BLOCK signal. Scripts from approved steps are read before they run.',
			'output' => 'release signal',
		),
		array(
			'phase'  => 'Handover (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Leave a named owner who can explain the last approval and the next intake.',
			'output' => 'owned pack',
		),
	),
	'ownershipTitle'  => 'Who Owns the Outcome',
	'ownershipHead'   => 'The next story should not depend on the original drafter.',
	'ownershipText'   => 'A generated folder is not useful if nobody can defend it at the gate. The work is done when the people who inherit it can understand the sources, the review record, and the release signal.',
	'ownershipItems'  => array(
		array( 'Sources', 'Drafts start from Jira, GitHub, and knowledge your team already owns.' ),
		array( 'Review', 'Every case in the pack has a human decision attached.' ),
		array( 'Gate', 'PASS, WARN, or BLOCK is written down. A feeling is not a release signal.' ),
		array( 'Continuity', 'A named owner can explain the last approval and the next gap.' ),
	),
	'ownershipIcon'   => 'i-bot',
	'proofTitle'      => 'What You Receive',
	'proofText'       => 'You get a review record, not a remembered prompt. That means a source map, reviewed coverage, and a release signal your team can own.',
	'proofLeft'       => array(
		'kicker' => 'Intake',
		'title'  => 'Sources you already have',
		'text'   => 'Jira, GitHub, and team knowledge are written down, so drafts cannot invent a parallel product.',
	),
	'proofMid'        => array(
		'from'  => 'Draft',
		'to'    => 'Approve',
		'title' => 'Decisions you can inspect',
		'text'  => 'Accepted, revised, and rejected cases stay visible, so ownership is clear.',
	),
	'proofRight'      => array(
		'kicker' => 'Gate',
		'title'  => 'What still needs a person',
		'text'   => 'You see what entered coverage, what was deferred, and what still needs a human.',
	),
	'ecoTitle'        => 'Tools on the Engagement',
	'ecoText'         => 'Connect where the team already works. Clients file work in Jira and ship from GitHub. TestsBuddi meets them there. We do not open with an import catalog.',
	'tools'           => array(
		array(
			't'     => 'Platform',
			'tools' => array(
				array( 'name' => 'TestsBuddi', 'mark' => 'TB' ),
				ow_tool( 'jira', 'Jira' ),
				ow_tool( 'github', 'GitHub' ),
			),
		),
		array(
			't'     => 'Delivery',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'gitlab', 'GitLab' ),
				ow_tool( 'azuredevops', 'Azure DevOps' ),
			),
		),
		array(
			't'     => 'Runners after approval',
			'tools' => array(
				array( 'name' => 'theTestRo', 'mark' => 'tR' ),
				ow_tool( 'playwright', 'Playwright' ),
				ow_tool( 'selenium', 'Selenium' ),
			),
		),
	),
	'engageTitle'     => 'How to Start',
	'engage'          => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'We draft and review coverage for one critical area in your tools before you commit to a wider program.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded case design',
			'text'  => 'Our engineers work in your cadence. Intake, review, and approved coverage stay current as stories change.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed coverage design',
			'text'  => 'Optimworks runs the agreed drafting and review. Your team keeps the suite and the release decision.',
		),
	),
	'faqTitle'        => 'Frequently Asked Questions',
	'faq'             => $faq,
	'closeEyebrow'    => 'Start with One Area',
	'closeTitle'      => 'Prove one slice of reviewed coverage in your tools.',
	'closeText'       => 'Bring the stories, your existing suite, and the gap that worries your team. We will find the smallest useful slice for drafting that an engineer can stand behind.',
	'closeLink'       => 'Discuss your current suite',
	'closeCta'        => 'Start a Pilot Week',
	'closeHref'       => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
