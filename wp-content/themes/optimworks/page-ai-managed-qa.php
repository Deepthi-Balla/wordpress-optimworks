<?php
/*
Template Name: AI Managed QA
*/
/**
 * AI Managed QA — ServiceBuyingPage port of ai-managed-qa.tsx.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_img = get_template_directory_uri() . '/assets/images';

$faq = array(
	array(
		'q' => 'Do we lose the repositories?',
		'a' => 'No. Git, pipelines, and test assets stay yours from the first day.',
	),
	array(
		'q' => 'Is this a tool licence?',
		'a' => 'No. It is an engagement model. Our tools sit on the work, but you do not buy a seat.',
	),
	array(
		'q' => 'Can AI just replace this?',
		'a' => 'AI speeds up drafting. It does not own the outcome. A named engineer still owns the release recommendation.',
	),
	array(
		'q' => 'How is this different from an embedded team?',
		'a' => 'An embedded team joins your sprints with scoped work. In managed QA, we own planning, running, and sign-off for an agreed scope.',
	),
	array(
		'q' => 'Is Pilot Week still the door?',
		'a' => 'Yes. One experienced engineer works on your systems for one week. You get a written readout, and you keep everything.',
	),
	array(
		'q' => 'Who signs the release?',
		'a' => 'A named, experienced engineer approves the recommendation. Your authorized owner makes the final decision.',
	),
);

$p = array(
	'crumb'           => 'AI Managed QA',
	'crumbParent'     => array(
		'label' => 'AI Accelerators',
		'href'  => '/accelerators',
	),
	'kicker'          => 'AI Accelerators',
	'title'           => 'Managed QA Services: We Run the QA Cadence, You Keep the Repos',
	'heroTitleHtml'   => 'Managed QA Services:<br><span>We Run the QA Cadence,</span><br>You Keep the Repos',
	'heroDescription' => 'Optimworks provides managed QA services. We own an agreed QA cadence on your product. Your Git repos stay yours. A named, experienced engineer still owns the release recommendation.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See the loop we run',
	'signalIcon'      => 'i-users',
	'signal'          => array( 'Cadence owned', 'Git yours', 'Named sign-off' ),
	'lede'            => 'Optimworks provides managed QA services. We own an agreed QA cadence on your product. Your Git repos stay yours. A named, experienced engineer still owns the release recommendation.',
	'covers'          => array( 'Cadence', 'Heals', 'CI', 'Ledger', 'Sign-off', 'You keep' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'mqa-scope',
	'image'           => $ow_img . '/managed-qa-concept.jpg',
	'imageAlt'        => 'Path from a named pod and cadence through gate and weekly report to assets you keep',
	'triggerTitle'    => 'Why Teams Need a Managed QA Team',
	'triggerText'     => 'Drafting got faster. Accountable quality ownership did not. Problems show up in queues, unsigned greens, and a missing owner. They show up long before an untested release ships.',
	'triggers'        => array(
		array(
			'icon'  => 'i-users',
			'title' => 'The QA line is being cut because AI can draft',
			'text'  => 'Drafts got faster, but ownership did not. Nobody is accountable for whether the product is still correct.',
		),
		array(
			'icon'  => 'i-book',
			'title' => 'Quality is a ticket queue',
			'text'  => 'Work arrives as stray requests. There is no cadence, no weekly report, and no named person on the release.',
		),
		array(
			'icon'  => 'i-shield',
			'title' => 'Green CI that nobody trusts',
			'text'  => 'The badge is green. A failure does not point to a step you can repeat. Stakeholders cannot see what was tested and what is still open.',
		),
		array(
			'icon'  => 'i-compass',
			'title' => 'You want the function, not a seat',
			'text'  => 'A licence does not plan the week. It does not file the defect. It does not own the release recommendation.',
		),
	),
	'scopeEyebrow'    => 'The loop we run',
	'scopeTitle'      => 'The Managed Quality Function: The Loop We Run',
	'scopeText'       => 'This engagement covers the whole managed QA cycle: understand, generate, review, automate, run, verify, file, and sign. Tools speed up the work. Humans still decide. Nothing merges on its own.',
	'scope'           => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'Understand',
			'text'   => 'TestsBuddi reads the product and the suite you already have.',
			'output' => 'intake map',
		),
		array(
			'icon'   => 'i-bot',
			'title'  => 'Generate and Review',
			'text'   => 'We draft cases and gaps, including the paths a checklist skips. An experienced engineer reviews, revises, or rejects the noise.',
			'output' => 'approved cases',
		),
		array(
			'icon'   => 'i-gear',
			'title'  => 'Managed Test Automation Services',
			'text'   => 'theTestRo turns signed cases into scripts. They heal by rules you can inspect.',
			'output' => 'runnable pack',
		),
		array(
			'icon'   => 'i-tools',
			'title'  => 'Execute in Your CI',
			'text'   => 'We use your pipelines. A failure names a step, not a mystery.',
			'output' => 'CI evidence',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Verify',
			'text'   => 'A human reads the evidence. Green is not enough to call it safe.',
			'output' => 'read evidence',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'File and Sign',
			'text'   => 'We file bugs with steps, data, and an owner, and we retest. Then a named engineer approves the recommendation.',
			'output' => 'signed release',
		),
	),
	'boundaryLabel'   => 'What This Is',
	'boundary'        => 'This is an engagement model, not a product licence. <a href="' . ow_home( '/how-we-work' ) . '">How We Work</a> explains Pilot Week and Embedded Team. theTestRo and TestsBuddi sit on the work. You do not have to staff around them.',
	'spotlight'       => function () {
		?>
		<div class="fr-callout reveal">
			<div>
				<h2>AI Managed QA: The Tools in the Loop</h2>
				<p>TestsBuddi drafts from what you already have. theTestRo keeps locators alive with heals you can inspect. A named engineer still signs.</p>
			</div>
		</div>
		<?php
		ow_accelerator_callout(
			array(
				'kicker' => 'The tools in the loop',
				'name'   => 'TestsBuddi and theTestRo',
				'icon'   => 'i-tools',
				'href'   => ow_home( '/accelerators' ),
				'link'   => 'See the two accelerators',
				'text'   => 'TestsBuddi drafts from what you already have. theTestRo keeps locators alive with heals you can inspect. A named engineer still signs.',
				'steps'  => array(
					array(
						'n'     => 'Draft',
						'title' => 'Draft',
						'text'  => 'TestsBuddi proposes coverage from Jira, GitHub, and knowledge you own. Nothing enters the pack on confidence alone.',
					),
					array(
						'n'     => 'Heal',
						'title' => 'Heal',
						'text'  => 'theTestRo keeps the suite alive with rules you can audit. A log shows what changed. Playwright stays first-class.',
					),
					array(
						'n'     => 'Sign',
						'title' => 'Sign',
						'text'  => 'A named engineer approves the recommendation. The function owns the cadence. You keep the repos.',
					),
				),
				'footer' => 'Both tools are built and used by Optimworks. They are not licensed or rebadged. Nothing merges on its own.',
			)
		);
	},
	'deliveryTitle'   => 'How the Work Runs',
	'deliveryText'    => 'Run the week before anyone treats a copilot as the owner. Each step has a named owner and an output a release owner can inspect.',
	'delivery'        => array(
		array(
			'phase'  => 'Understand (named pod lead)',
			'owner'  => 'Named pod lead',
			'text'   => 'Read the product, the board, and the suite you already have.',
			'output' => 'week brief',
		),
		array(
			'phase'  => 'Generate and Review (experienced QA engineer)',
			'owner'  => 'Experienced QA engineer',
			'text'   => 'Draft the gaps. Review, revise, or reject. Record the coverage risk that remains.',
			'output' => 'approved pack',
		),
		array(
			'phase'  => 'Automate (QA engineer)',
			'owner'  => 'QA engineer',
			'text'   => 'Use theTestRo on locators. Use Playwright in the repo when the suite should live as code.',
			'output' => 'healed pack',
		),
		array(
			'phase'  => 'Execute and Verify (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Run in your CI. A human reads the evidence. A failure names a step.',
			'output' => 'read evidence',
		),
		array(
			'phase'  => 'File and Sign (named experienced engineer)',
			'owner'  => 'Named experienced engineer',
			'text'   => 'File defects with owners. Send a weekly quality report and a named recommendation on the release.',
			'output' => 'weekly report',
		),
	),
	'ownershipTitle'  => 'Who Owns the Outcome: You Keep the Repos',
	'ownershipHead'   => 'The next release should not depend on a ticket queue.',
	'ownershipText'   => 'You keep the repos. We keep the cadence honest. The work is done when the people who inherit it can understand the weekly report, the evidence, and the risk that remains, even if we step away.',
	'ownershipItems'  => array(
		array( 'Repos', 'Git, pipelines, and test assets stay yours from day one.' ),
		array( 'Cadence', 'Understand, generate, review, automate, run, verify, file, and recommend.' ),
		array( 'Weekly QA Quality Report', 'A weekly summary that stakeholders can read without help.' ),
		array( 'Continuity', 'A named engineer can explain the last recommendation and the next risk.' ),
	),
	'ownershipIcon'   => 'i-users',
	'proofTitle'      => 'What You Receive',
	'proofText'       => 'You get a weekly report you can read, not a remembered stand-up. That means a named cadence, repair logs you can inspect, and a recommendation a release owner can defend.',
	'proofLeft'       => array(
		'kicker' => 'You keep',
		'title'  => 'Repos and the right to run',
		'text'   => 'Pipelines, assets, and the suite stay yours if we step away.',
	),
	'proofMid'        => array(
		'from'  => 'Cadence',
		'to'    => 'Report',
		'title' => 'A week a VP can read',
		'text'  => 'What ran, what failed, what healed, and what still needs a human.',
	),
	'proofRight'      => array(
		'kicker' => 'Sign',
		'title'  => 'Named Engineer Release Sign-Off',
		'text'   => 'A named, experienced engineer approves the recommendation. Green is not the decision.',
	),
	'ecoTitle'        => 'Tools on the Engagement',
	'ecoText'         => 'The function runs in your tools. We join the board and the pipeline you already have. Our in-house tools sit on the work. They are not a rewrite.',
	'tools'           => array(
		array(
			't'     => 'On the work',
			'tools' => array(
				array( 'name' => 'theTestRo', 'mark' => 'tR' ),
				array( 'name' => 'TestsBuddi', 'mark' => 'TB' ),
				ow_tool( 'playwright', 'Playwright' ),
				ow_tool( 'selenium', 'Selenium' ),
			),
		),
		array(
			't'     => 'Your CI',
			'tools' => array(
				ow_tool( 'githubactions', 'GitHub Actions' ),
				ow_tool( 'jenkins', 'Jenkins' ),
				ow_tool( 'gitlab', 'GitLab' ),
			),
		),
		array(
			't'     => 'Source',
			'tools' => array(
				ow_tool( 'github', 'GitHub' ),
				ow_tool( 'jira', 'Jira' ),
			),
		),
	),
	'extra'           => function () {
		?>
		<aside class="acc-ext reveal">
			<h2>Pilot Week Is Still the Door</h2>
			<p>
				One experienced engineer. Your systems. One week of real work, with a written readout. You keep everything. How We Work explains Pilot, Embedded, and Managed as three shapes of the same standard.
			</p>
			<a href="<?php echo ow_home( '/how-we-work' ); ?>">How We Work</a>
		</aside>
		<?php
	},
	'engageTitle'     => 'How to Start',
	'engage'          => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'One experienced engineer. One week. Real output on your systems. It is free, with no contract.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded Team',
			'text'  => 'Named engineers join your sprints with scoped work. This is not an open hourly line that the next budget review can cut.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed Quality Function',
			'text'  => 'We own planning, running, and release sign-off. Your developers keep shipping. Git stays yours.',
		),
	),
	'faqTitle'        => 'Frequently Asked Questions',
	'faq'             => $faq,
	'closeEyebrow'    => 'Start with Proof',
	'closeTitle'      => 'See the function work on your own codebase first.',
	'closeText'       => 'Bring the board, the pipeline, and the last unsigned green. We will find the smallest useful week, for a cadence a named engineer can stand behind.',
	'closeLink'       => 'Discuss your current QA line',
	'closeCta'        => 'Start a Pilot Week',
	'closeHref'       => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
