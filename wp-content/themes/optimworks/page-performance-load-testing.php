<?php
/*
Template Name: Performance Load Testing
*/
/**
 * Performance & Load Testing — ServiceBuyingPage via ow_render_service_buying_page.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$p = array(
	'crumb'           => 'Performance testing',
	'kicker'          => 'Core QA Services',
	'title'           => 'Best AI Performance Testing Services',
	'heroTitleHtml'   => 'Best AI<br><span>Performance Testing</span><br>Services',
	'heroDescription' => 'Optimworks provides performance testing services that show how your system behaves under real demand. We run load, stress, and soak tests against thresholds you agree on in advance. Where AI helps, such as drafting workload models and sorting run results, an engineer reviews every output. You get a named recommendation on whether your system is ready for the traffic you expect.',
	'heroCta'         => 'Talk to an engineer',
	'ghostCta'        => 'See what this covers',
	'signalIcon'      => 'i-gauge',
	'signal'          => array( 'Thresholds agreed', 'Workload-based', 'Evidence returned' ),
	'lede'            => 'Optimworks provides performance testing services that show how your system behaves under real demand. We run load, stress, and soak tests against thresholds you agree on in advance. Where AI helps, such as drafting workload models and sorting run results, an engineer reviews every output. You get a named recommendation on whether your system is ready for the traffic you expect.',
	'covers'          => array( 'Load', 'Stress', 'Soak', 'Spike', 'APIs', 'Web' ),
	'cta'             => 'Talk to an engineer',
	'scopeId'         => 'performance-scope',
	'image'           => 'performance-testing-concept.jpg',
	'imageAlt'        => 'Performance path from baseline and load through stress and soak to a readiness verdict',
	'heroBg'          => 'performance-load-testing-background.jpg',
	'triggerTitle'    => 'When You Need Performance Evidence',
	'triggerText'     => 'Buyers need a realistic workload, agreed thresholds, and proof that links system behavior to capacity limits.',
	'triggers'        => array(
		array(
			'icon'  => 'i-gauge',
			'title' => 'Expected demand is not modeled',
			'text'  => 'Campaigns, launches, and seasonal events are planned with no written traffic profile.',
		),
		array(
			'icon'  => 'i-monitor',
			'title' => 'Quiet environments give misleading results',
			'text'  => 'Functional checks pass when the system is idle. Real traffic then brings delays, errors, and timeouts.',
		),
		array(
			'icon'  => 'i-compass',
			'title' => 'Readiness thresholds are not agreed',
			'text'  => 'Teams argue about slowness with no written limit for response time, errors, or resources.',
		),
		array(
			'icon'  => 'i-users',
			'title' => 'Earlier runs cannot be repeated',
			'text'  => 'Scripts, data, configuration, and evidence from past runs are missing, or hard for another engineer to use.',
		),
	),
	'scopeTitle' => 'What We Cover: Capacity and Stability Under an Agreed Profile',
	'scopeText'  => 'This service proves whether approved behavior still holds under load. Functional Testing still defines what correct behavior is.',
	'scope'      => array(
		array(
			'icon'   => 'i-compass',
			'title'  => 'Workload Design',
			'text'   => 'We model journeys, traffic mix, ramp pattern, peak events, and think time based on how users actually use your product.',
			'output' => 'workload profile',
		),
		array(
			'icon'   => 'i-gauge',
			'title'  => 'Thresholds and Baseline',
			'text'   => 'We agree on response, error, and resource limits before any run starts. A baseline records today\'s behavior, so later runs have something to compare against.',
			'output' => 'agreed thresholds',
		),
		array(
			'icon'   => 'i-users',
			'title'  => 'Load Testing',
			'text'   => 'We apply expected traffic in a controlled way and look for the point where the system starts saturating.',
			'output' => 'load evidence',
		),
		array(
			'icon'   => 'i-pulse',
			'title'  => 'Stress and Soak Testing Services',
			'text'   => 'Our stress and soak testing services push past expected peak to find the breaking point. They then hold sustained load to expose memory leaks, drift, and slow recovery.',
			'output' => 'Stress and soak results',
		),
		array(
			'icon'   => 'i-cloud',
			'title'  => 'API and Backend Performance Testing',
			'text'   => 'API and backend performance testing exercises service boundaries, queues, and data paths below the interface. It shows where backend limits sit, even when the front end looks fine.',
			'output' => 'backend evidence',
		),
		array(
			'icon'   => 'i-tools',
			'title'  => 'Performance Bottleneck Analysis',
			'text'   => 'Performance bottleneck diagnosis ties what we see in the run to a cause. We use graphs, logs, and monitoring data to show what slowed down and where.',
			'output' => 'bottleneck findings',
		),
		array(
			'icon'   => 'i-shield',
			'title'  => 'Evidence and Recommendation',
			'text'   => 'You get graphs, logs, and a plain account of what held, what saturated, and whether the system is ready for the agreed peak.',
			'output' => 'named recommendation',
		),
	),
	'boundaryLabel' => 'Where this service stops',
	'boundary'      => 'This service exercises approved journeys and APIs under load. Defining correct behavior belongs to <a href="' . ow_home( '/services/functional-regression-testing' ) . '">Functional Testing</a>. Repeatable functional runs belong to <a href="' . ow_home( '/services/test-automation-services' ) . '">Automation Testing</a>.',
	'spotlight'     => '<div class="fr-callout reveal"><div><h2>What Is Performance and Load Testing?</h2><p>Functional checks tell you if a feature works. Performance testing tells you if it still works when many people use it at once. Each type of run answers a different question.</p></div></div><div class="fr-callout reveal"><div><h2>Peak Traffic Readiness and Capacity Planning</h2><p>The hardest traffic spike is the one you did not rehearse. We help you test the peak you are worried about before it arrives.</p><h3>Peak Traffic Readiness Testing</h3><p>Peak traffic readiness testing proves whether your system can support a launch, a campaign, or a seasonal event. You get a clear yes or no, with the reasons behind it.</p><h3>Scalability and Capacity Testing</h3><p>Scalability and capacity testing shows how far the system can grow before limits appear. You can plan infrastructure and releases with real numbers from your own runs.</p></div></div><div class="fr-callout reveal"><div><h2>Performance Testing in CI/CD</h2><p>Performance problems are cheaper to fix early. Performance testing in CI/CD runs agreed checks inside your pipeline, so a slowdown appears on the build that caused it. Scripts, data, and configuration live in your repository, and results sit beside your other test evidence.</p></div></div>',
	'deliveryTitle' => 'How the Work Runs',
	'deliveryText'  => 'Agree on the profile before the first peak run. Each phase has a named owner and an output your engineering team can inspect and replay.',
	'delivery'      => array(
		array(
			'phase'  => 'Profile (performance lead and product)',
			'owner'  => 'Performance lead and product',
			'text'   => 'Agree on the journeys, traffic shape, peak events, environments, and the thresholds that will decide readiness.',
			'output' => 'Workload profile',
		),
		array(
			'phase'  => 'Instrument (performance engineer)',
			'owner'  => 'Performance engineer',
			'text'   => 'Prepare scripts, data, monitoring, and stop conditions, so someone who was not in the room can repeat the run.',
			'output' => 'Runnable configuration',
		),
		array(
			'phase'  => 'Baseline (performance engineer)',
			'owner'  => 'Performance engineer',
			'text'   => 'Record current behavior under a known load before the peak profile is applied.',
			'output' => 'Baseline record',
		),
		array(
			'phase'  => 'Exercise (performance team)',
			'owner'  => 'Performance team',
			'text'   => 'Run load, stress, and soak as the profile says. Capture saturation points and recovery as they appear.',
			'output' => 'Run evidence',
		),
		array(
			'phase'  => 'Recommend (named QA owner)',
			'owner'  => 'Named QA owner',
			'text'   => 'Explain what held, what failed, the risk that remains, and whether the agreed peak is supportable.',
			'output' => 'Readiness recommendation',
		),
	),
	'ownershipTitle' => 'What You Receive and Who Owns the Outcome',
	'ownershipHead'  => 'Your team keeps the inputs and evidence needed to repeat each run.',
	'ownershipText'  => 'The workload profile, configuration, evidence, and recommendation stay available after handover, so you can compare with later releases.',
	'ownershipItems' => array(
		array( 'Workload written first', 'Traffic shape, peak events, and thresholds are agreed before a run starts.' ),
		array( 'Runs you can replay', 'Configuration, graphs, and logs let another engineer repeat the exercise.' ),
		array( 'Scripts in your repository', 'Scripts, data and configuration stay in your source control.' ),
		array( 'A named recommendation', 'You see what held, what saturated, and whether the agreed peak is supportable.' ),
		array( 'Continuity', 'A named owner on your team can explain the last result and the next peak.' ),
	),
	'ownershipIcon' => 'i-shield',
	'proofTitle'    => 'What You Receive',
	'proofText'     => 'Your team keeps the inputs and evidence needed to repeat each run.',
	'proofLeft'     => array(
		'kicker' => 'Profile',
		'title'  => 'Workload written first',
		'text'   => 'Traffic shape, peak events, and thresholds are agreed before a run starts.',
	),
	'proofMid' => array(
		'from'  => 'Baseline',
		'to'    => 'Peak',
		'title' => 'Runs you can replay',
		'text'  => 'Configuration, graphs, and logs let another engineer repeat the exercise.',
	),
	'proofRight' => array(
		'kicker' => 'Verdict',
		'title'  => 'A named recommendation',
		'text'   => 'You see what held, what saturated, and whether the agreed peak is supportable.',
	),
	'ecoTitle' => 'Tools on the Engagement',
	'ecoText'  => 'We select runners and monitoring for your environment. We work with the load, monitoring, and CI tools your engineering team already uses and can own.',
	'tools'    => array(
		array(
			't'     => 'Load runners',
			'tools' => array(
				ow_tool( 'jmeter', 'JMeter' ),
				ow_tool( 'k6', 'k6' ),
				ow_tool( 'gatling', 'Gatling' ),
				ow_tool( 'locust', 'Locust' ),
				ow_tool( 'blazemeter', 'BlazeMeter' ),
			),
		),
		array(
			't'     => 'Observability',
			'tools' => array(
				ow_tool( 'grafana', 'Grafana' ),
				ow_tool( 'prometheus', 'Prometheus' ),
				ow_tool( 'influxdb', 'InfluxDB' ),
				ow_tool( 'datadog', 'Datadog' ),
			),
		),
		array(
			't'     => 'Frontend performance',
			'tools' => array(
				ow_tool( 'lighthouse', 'Lighthouse' ),
				ow_tool( 'chrome', 'Chrome' ),
				ow_tool( 'firefox', 'Firefox' ),
				ow_tool( 'edge', 'Edge' ),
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
				ow_tool( 'kubernetes', 'Kubernetes' ),
			),
		),
	),
	'extra' => '<div class="fr-callout reveal"><div><h3>JMeter, k6 and Gatling Performance Testing</h3><p>Our JMeter, k6, and Gatling performance testing uses the runner that fits your stack and your team\'s skills. We write scripts your engineers can read, run, and change.</p></div></div>',
	'engageTitle' => 'How to Start: Performance Testing Outsourcing',
	'engage'      => array(
		array(
			'label' => 'Establish',
			'title' => 'Pilot Week',
			'text'  => 'We prove one critical journey under an agreed profile before you commit to a wider performance program.',
		),
		array(
			'label' => 'Build',
			'title' => 'Embedded performance team',
			'text'  => 'Our engineers work inside your release cadence and keep the profile, scripts, and evidence current as the product changes.',
		),
		array(
			'label' => 'Operate',
			'title' => 'Managed performance',
			'text'  => 'Optimworks runs the agreed tests and reporting. Your team keeps the scripts and the readiness decision.',
		),
	),
	'faqTitle' => 'Frequently Asked Questions',
	'faq'      => array(
		array(
			'q' => 'What are performance testing services?',
			'a' => 'They show how your system behaves under real demand. We run load, stress, and soak tests against thresholds you agree in advance. You get a named recommendation on whether the system is ready.',
		),
		array(
			'q' => 'What is the difference between load, stress, and soak testing?',
			'a' => 'Load testing applies expected traffic. Stress testing pushes past peak to find the breaking point. Soak testing holds sustained load to expose memory leaks and slow recovery.',
		),
		array(
			'q' => 'What is peak traffic readiness testing?',
			'a' => 'It proves whether your system can support a launch, campaign, or seasonal event. You get a clear yes or no, with the reasons behind it.',
		),
		array(
			'q' => 'What is performance bottleneck analysis?',
			'a' => 'It ties what we see in a run to a cause. We use graphs, logs, and monitoring data to show what slowed down and where.',
		),
		array(
			'q' => 'Can you run performance tests in our CI/CD pipeline?',
			'a' => 'Yes. Performance testing in CI/CD runs agreed checks inside your pipeline, so a slowdown shows up on the build that caused it. Scripts and configuration stay in your repository.',
		),
	),
	'closeEyebrow' => 'Start with One Journey',
	'closeTitle'   => 'Prove one critical journey under an agreed profile.',
	'closeText'    => 'Bring the peak you are worried about, your current environment, and any earlier results. We will identify the smallest useful run for proving readiness.',
	'closeLink'    => 'Discuss your next peak',
	'closeCta'     => 'Start a Pilot Week',
	'closeHref'    => '/contact#pilot',
);

get_header();
ow_render_service_buying_page( $p );
get_footer();
