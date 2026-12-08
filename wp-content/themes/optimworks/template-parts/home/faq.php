<?php
/**
 * FAQ section — homepage frequently asked questions.
 *
 * @package OptimWorks
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ow_home_faqs = array(
	array(
		'q' => 'What does an AI software testing company do?',
		'a' => 'It uses AI to speed up test design, prioritization, and repeated execution. It also tests AI features like LLMs and agents. At Optimworks, an experienced engineer still reviews the output and signs off on each release.',
	),
	array(
		'q' => 'What QA testing services does Optimworks offer?',
		'a' => 'We offer functional and regression testing. We provide test automation services. We perform performance testing. We deliver API testing services. We offer mobile app testing services. We provide data and ETL testing. We offer LLM testing services.',
	),
	array(
		'q' => 'Can you test our LLM or AI agent features?',
		'a' => 'Yes. Our AI application testing uses evaluation sets, drift checks, and guardrail tests. These give a more reliable signal than a plain pass or fail result.',
	),
	array(
		'q' => 'Why use a QA outsourcing company instead of hiring in-house?',
		'a' => 'You can start small and scale as your roadmap grows, with no new statement of work. You also get ISTQB-certified engineers who own the quality plan from day one.',
	),
	array(
		'q' => 'How does the free pilot work?',
		'a' => 'One experienced engineer works on your systems for one week and delivers real output. There is no contract and no commitment.',
	),
);
?>
<section class="band band--alt" id="faq">
	<div class="wrap">
		<div class="sec-head reveal">
			<span class="eyebrow">FAQ</span>
			<h2>Frequently Asked Questions</h2>
		</div>
		<div class="faq reveal">
			<?php foreach ( $ow_home_faqs as $i => $f ) : ?>
			<details<?php echo 0 === $i ? ' open' : ''; ?>>
				<summary>
					<?php echo esc_html( $f['q'] ); ?>
					<svg aria-hidden="true"><use href="#i-chev"></use></svg>
				</summary>
				<p><?php echo esc_html( $f['a'] ); ?></p>
			</details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
