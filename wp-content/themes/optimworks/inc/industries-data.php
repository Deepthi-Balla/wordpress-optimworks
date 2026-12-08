<?php
/**
 * Industry detail data — port of industries.$slug.tsx INDUSTRIES.
 *
 * @package OptimWorks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * All industry detail records keyed by slug.
 *
 * @return array<string,array<string,mixed>>
 */
function ow_industries_data() {
	static $data = null;
	if ( null !== $data ) {
		return $data;
	}

	$data = array(
		'financial-services' => array(
			'crumb'     => 'Financial Services',
			'pageTitle' => 'Financial Services Software Testing | Payments QA',
			'pageDesc'  => 'Financial services software testing for payments, portfolios, reporting and APIs, with traceable evidence and a release recommendation. Free pilot week.',
			'image'     => 'financial-services-concept.jpg',
			'imageAlt'  => 'Payment, portfolio, API and control checks supporting a release review',
			'title'     => 'Software Testing Services for the Financial Industry',
			'lede'      => 'Optimworks provides software testing services for financial industry teams. We test payments, portfolios, reporting, and connected services. We focus on customer outcomes, financial controls, and resilience. Each release ends with clear evidence and a firm recommendation.',
			'heroCtas'  => array(
				array( 'label' => 'Talk to an engineer', 'href' => '/contact#form', 'class' => 'btn btn-brand' ),
				array( 'label' => 'Start a Pilot Week', 'href' => '/contact#pilot', 'class' => 'btn btn-ghost' ),
			),
			'whyTitle'  => 'Why Financial Software Needs Specialist Testing',
			'whyText'   => array(
				'Money moves fast. Errors cost a lot. A wrong balance, a duplicate payment, or a missing audit record hurts customers. It can also affect your regulatory duties.',
				'Our banking software testing services go after those risks first. We rank the work by transaction value, control risk, and change risk.',
			),
			'journeysEyebrow' => 'What we test',
			'journeysTitle'   => 'What We Test: Critical Journeys and Industry Risks',
			'journeys'  => array(
				array(
					't' => 'Payments and Account Journeys',
					'd' => 'We test transfers, cards, mandates, balances, and statements. We cover successful, declined, reversed, or cut-off payments.',
				),
				array(
					't' => 'Financial API and Integration Testing',
					'd' => 'Our financial API and integration testing checks contracts, data mapping, and retries. We cover gateways, banking platforms, identity services, and outside feeds.',
				),
				array(
					't' => 'Financial Transaction Reconciliation Testing',
					'd' => 'Our financial transaction reconciliation testing checks that totals and records match across systems. We find duplicates, drops, and timing gaps before customers do.',
				),
				array(
					't' => 'Identity and Security',
					'd' => 'We test login, access rights, sessions, and data protection. These matter most where products hold money and personal data.',
				),
				array(
					't' => 'Audit Trail and Segregation of Duties Testing',
					'd' => 'Our audit trail and segregation of duties testing checks audit records, approvals, roles, splits, and data retention. We test against the control framework you choose.',
				),
				array(
					't' => 'Wealth and Portfolio Platform Testing',
					'd' => 'Our wealth and portfolio platform testing covers portfolio views, statements, and reports. Figures must stay right after every release.',
				),
				array(
					't' => 'Regression Testing for Financial Applications',
					'd' => 'Our regression testing for financial applications builds repeatable checks across payments, accounts, reports, and integrations. You can ship more often and stay in control.',
				),
				array(
					't' => 'AI-Enabled Features',
					'd' => 'Some products use copilots or generated code. For those, we add checks for facts, access rights, and edge cases. We also check that core financial journeys have not changed.',
				),
			),
			'spotlight' => '<div class="fr-callout reveal"><div><h2>Fintech QA Testing Services for Fast-Moving Teams</h2><p>Fintech teams release often. Our fintech QA testing services keep pace. We start with a ranked scope, so the riskiest journeys get tested first.</p><p>Regression checks then keep each release safe. Your team sees what we tested, what failed, and what risk is left.</p></div></div><div class="fr-callout reveal"><div><h2>Who It Is For: QA for Banks, Asset Managers and Payment Providers</h2><p>We provide QA for banks, asset managers, and payment providers. We also work with fintech teams that are updating products or releasing more often.</p></div></div><div class="fr-callout reveal"><div><h2>Controls and Resilience in Every Release</h2><p>Financial products must stay up and stay correct. We test how your system handles failed, repeated, and late transactions. We also check that controls still work after each change. You get proof, not an assumption.</p></div></div>',
			'breaksTitle' => 'Key delivery risks',
			'breaks'    => 'A wrong balance, a duplicate payment, or a missing audit record hurts customers. It can also affect your regulatory duties.',
			'whoTitle'   => 'Who it is for',
			'who'       => 'We provide QA for banks, asset managers, and payment providers. We also work with fintech teams that are updating products or releasing more often.',
			'principleTitle' => 'How We Work',
			'principleLead'  => 'Core quality assurance comes first.',
			'principle' => 'We start with a ranked scope. Transaction value, control risk, and change risk form the basis for it. We build regression coverage and record defects you can reproduce. Then we give a clear release recommendation. Your team keeps the release decision. At handover, you get the tests, the evidence, and guidance on how to run them.',
			'capsEyebrow' => 'What you receive',
			'capsTitle'   => 'What You Receive: Clear Outputs for an Informed Release Decision',
			'caps'      => array(
				array(
					't' => 'Prioritised Scope',
					'd' => 'Critical journeys and controls, ranked by business and change risk.',
				),
				array(
					't' => 'Regression Coverage',
					'd' => 'Repeatable checks across payments, accounts, reports, and integrations.',
				),
				array(
					't' => 'Defect Evidence',
					'd' => 'Steps to reproduce, transaction context, logs, and expected results.',
				),
				array(
					't' => 'Release Recommendation',
					'd' => 'A short view of results, remaining risk, and open issues for your decision.',
				),
				array(
					't' => 'Handover',
					'd' => 'Test assets, evidence, and guidance passed to your team.',
				),
			),
			'relatedEyebrow' => 'Related services',
			'relatedTitle'   => 'Related Services',
			'relatedIntro'   => 'We pick services for the risks in scope.',
			'related'   => array(
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/functional-regression-testing',
					'title'  => 'Functional and Regression Testing',
					'text'   => 'Coverage for payments, portfolios, and reports across releases.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/api-testing-services',
					'title'  => 'API Testing',
					'text'   => 'Contract, error, and reconciliation checks across connected services.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/security-penetration-testing',
					'title'  => 'Security and Penetration Testing',
					'text'   => 'A structured check of identity, access, session, and data controls.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/performance-load-testing',
					'title'  => 'Performance and Load Testing',
					'text'   => 'Capacity and resilience checks for known peaks and key processing windows.',
				),
				array(
					'pillar' => 'Testing AI Applications',
					'href'   => '/services/ai-generated-code-validation',
					'title'  => 'AI-Generated Code Validation',
					'text'   => 'Independent testing of generated changes that touch financial journeys.',
				),
			),
			'proofTitle' => 'Decision-Ready Evidence',
			'proof'     => 'Results link to requirements, controls, and defects. Stakeholders can see the basis for each recommendation. Our software testing services for financial industry teams leave a clear record, not a guess.',
			'faqTitle'  => 'Frequently Asked Questions',
			'faq'       => array(
				array(
					'q' => 'What do banking software testing services cover?',
					'a' => 'Include transfers, cards, mandates, balances, and statements, as well as payments that fail, reverse, or get interrupted.',
				),
				array(
					'q' => 'How do you catch duplicate or missing transactions?',
					'a' => 'We run reconciliation testing across gateways, banking platforms, and data feeds. This helps us spot duplicates and missing transactions in the data.',
				),
				array(
					'q' => 'Can you test audit trails and segregation of duties?',
					'a' => 'Yes. We test approvals, role splits, audit records, and retention against the control framework you choose.',
				),
				array(
					'q' => 'Do you support fintech teams that release every week?',
					'a' => 'Yes. Our fintech QA testing services use a ranked scope and repeatable regression checks. Each release covers payments, accounts, and APIs.',
				),
			),
			'closeTitle' => 'One Week on Your Systems. No Invoice.',
			'closeText'  => 'One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.',
			'closeCta'   => 'Start a Pilot Week',
			'closeHref'  => '/contact#pilot',
		),
		'healthcare'         => array(
			'crumb'     => 'Healthcare',
			'pageTitle' => 'Healthcare Software Testing Services | Telehealth QA',
			'pageDesc'  => 'Healthcare software testing services for health records, telehealth and patient portals: accuracy, interoperability and privacy. Start a free pilot week.',
			'image'     => 'healthcare-concept.jpg',
			'imageAlt'  => 'Record, integration, privacy and access checks supporting a release review',
			'title'     => 'Healthcare Software Testing Services',
			'lede'      => 'Optimworks provides healthcare software testing services. We test health records, telehealth, patient portals, and medical tech. We check that data is correct. We check that systems connect. We check privacy and access for all users. Each release ends with clear proof. You keep the release call.',
			'heroCtas'  => array(
				array( 'label' => 'Talk to an engineer', 'href' => '/contact#form', 'class' => 'btn btn-brand' ),
				array( 'label' => 'Start a Pilot Week', 'href' => '/contact#pilot', 'class' => 'btn btn-ghost' ),
			),
			'whyTitle'  => 'Why Healthcare Software Needs Careful Testing',
			'whyText'   => array(
				'A wrong record can harm care. A failed link can stop work. A bad access rule can leak private data.',
				'Our medical software testing services look at these risks first. We set the scope with your clinical and tech teams.',
			),
			'journeysEyebrow' => 'What we test',
			'journeysTitle'   => 'What We Test: Key Journeys and Risks',
			'journeys'  => array(
				array(
					't' => 'Care and Admin Journeys (EHR Testing Services)',
					'd' => 'Our EHR testing services cover sign-up, booking, records, results, and bills. We also test what each user may see. That includes patients, doctors, and office staff.',
				),
				array(
					't' => 'Telehealth Application Testing',
					'd' => 'Our telehealth application testing checks the full visit. A patient can book it. A doctor can join it. Notes and next steps are saved.',
				),
				array(
					't' => 'Patient Portal Testing',
					'd' => 'Our patient portal testing covers login, records, results, messages, and bills. Patients see only their own data.',
				),
				array(
					't' => 'Healthcare Interoperability Testing',
					'd' => 'Our healthcare interoperability testing checks data that moves between systems. This covers messages, devices, and partner feeds, such as HL7 and FHIR. We check format, timing, and repeats. We check what happens when a link fails.',
				),
				array(
					't' => 'Healthcare API and Integration Testing',
					'd' => 'Our healthcare API and integration testing checks calls between your systems. We test data maps, retries, and errors. Records stay right as they move.',
				),
				array(
					't' => 'Healthcare Test Data Privacy and Masking',
					'd' => 'Healthcare test data privacy and masking lets us test without real patients. We use masked or fake records. We also check consent rules and audit trails in your product.',
				),
				array(
					't' => 'Security and Healthcare Accessibility Testing',
					'd' => 'We test login, user rights, and data safety. Our healthcare accessibility testing checks that people with disabilities can use your services. This covers patients and staff.',
				),
				array(
					't' => 'AI Features',
					'd' => 'Some products use AI for search, summaries, or chat. We test if answers are right. We test where answers come from. We test who can see what. We test when it should hand off to a person.',
				),
			),
			'spotlight' => '<div class="fr-callout reveal"><div><h2>Why Domain Context Matters</h2><p>A passing test is only a start. A test can pass and still show the wrong data.</p><p>So we test real journeys. We think about each user. A patient needs one view. A nurse needs another.</p><p>We check that each one sees the right data. We check that they see nothing more.</p></div></div><div class="fr-callout reveal"><div><h2>EHR Release Readiness: Upgrades and Changes</h2><p>An EHR release can affect many things at once. It can touch care steps, bills, links, and reports.</p><p>We test what changed. We test what it could touch. Then we test the journeys that matter most.</p><p>Our medical software testing services give you a short view. It shows what passed, what failed, and what risk is left. That helps you decide.</p></div></div><div class="fr-callout reveal"><div><h2>QA for Healthcare Providers and Medtech Companies</h2><p>We provide QA for healthcare providers and medtech companies. We also help teams that build health software. You get sound testing without real patient data.</p></div></div>',
			'breaksTitle' => 'Key Delivery Risks',
			'breaks'    => 'Wrong records can harm care. Failed links can stall work. Blocked services can shut patients out. Too much access can leak private data. Our healthcare software testing services check for each risk.',
			'whoTitle'   => 'Who it is for',
			'who'       => 'We provide QA for healthcare providers and medtech companies. We also help teams that build health software. You get sound testing without real patient data.',
			'principleTitle' => 'How We Work',
			'principleLead'  => 'Core QA comes first.',
			'principle' => 'We start with a ranked scope. Your clinical, ops, and tech teams agree on it. We build regression checks. We record defects you can repeat. Then we give a release view against your goals. Clinical safety calls stay with you. So does the release call. Our healthcare software testing services end with a handover. You get the tests, the proof, and a list of known limits.',
			'capsEyebrow' => 'What you receive',
			'capsTitle'   => 'What You Receive: Clear Outputs for a Sound Release Decision',
			'caps'      => array(
				array(
					't' => 'Ranked Scope',
					'd' => 'Journeys ranked by patient impact and change risk.',
				),
				array(
					't' => 'Regression Checks',
					'd' => 'Repeatable checks across records, flows, links, and access.',
				),
				array(
					't' => 'Defect Proof',
					'd' => 'Steps to repeat, roles hit, data used, and link detail.',
				),
				array(
					't' => 'Release View',
					'd' => 'Results and open risks for your decision.',
				),
				array(
					't' => 'Handover',
					'd' => 'Tests, proof, and limits passed to your teams.',
				),
			),
			'relatedEyebrow' => 'Related services',
			'relatedTitle'   => 'Related Services',
			'relatedIntro'   => 'We pick services for the risks in scope.',
			'related'   => array(
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/functional-regression-testing',
					'title'  => 'Functional and Regression Testing',
					'text'   => 'Checks for booking, login, records, results, and bills.',
				),
				array(
					'pillar' => 'Data and AI Testing',
					'href'   => '/services/test-data-management',
					'title'  => 'Test Data Management',
					'text'   => 'Masked and fake data built around privacy.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/accessibility-testing',
					'title'  => 'Accessibility Testing',
					'text'   => 'Checks of patient and staff services against set standards.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/security-penetration-testing',
					'title'  => 'Security and Penetration Testing',
					'text'   => 'Tests of access and data paths around private data.',
				),
				array(
					'pillar' => 'Testing AI Applications',
					'href'   => '/services/prompt-hallucination-testing',
					'title'  => 'Prompt and Hallucination Testing',
					'text'   => 'Checks where AI answers support care work.',
				),
			),
			'proofTitle' => 'Decision-Ready Proof',
			'proof'     => 'Our proof links to your agreed needs and controls. Optimworks tests the software. We do not certify compliance. We do not judge clinical safety.',
			'faqTitle'  => 'Frequently Asked Questions',
			'faq'       => array(
				array(
					'q' => 'What do EHR testing services cover?',
					'a' => 'Sign-up, booking, records, results and bills, plus what each user may see.',
				),
				array(
					'q' => 'Can you test without real patient data?',
					'a' => 'Yes. We use masked or fake records. We also check consent rules and audit trails.',
				),
				array(
					'q' => 'What is healthcare interoperability testing?',
					'a' => 'It checks that data moves between systems correctly. Messages map well, arrive on time, and avoid repeats.',
				),
				array(
					'q' => 'Do you certify HIPAA compliance or clinical safety?',
					'a' => 'No. We test the software against your goals. Those calls stay with your team.',
				),
			),
			'closeTitle' => 'One Week on Your Systems. No Invoice.',
			'closeText'  => 'One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.',
			'closeCta'   => 'Start a Pilot Week',
			'closeHref'  => '/contact#pilot',
		),
		'ecommerce-retail'   => array(
			'crumb'     => 'eCommerce and Retail',
			'pageTitle' => 'eCommerce Testing Services | Checkout & Retail QA',
			'pageDesc'  => 'eCommerce testing services for catalogue, cart, checkout, payments and promotions, with peak-season performance checks. Start a free pilot week today.',
			'image'     => 'ecommerce-retail-concept.jpg',
			'imageAlt'  => 'Catalogue, cart, payment and peak demand checks supporting a release review',
			'title'     => 'Ecommerce Software Testing Services',
			'lede'      => 'Optimworks provides ecommerce software testing services for retailers, marketplaces, and commerce software teams. We test the catalog, cart, checkout, payments, promotions, and fulfillment across sites, apps, and the services behind them. You get repeatable checks, clear defect proof, and a release recommendation for each trading event.',
			'heroCtas'  => array(
				array( 'label' => 'Start a Pilot Week', 'href' => '/contact#pilot', 'class' => 'btn btn-brand' ),
				array( 'label' => 'Talk to an engineer', 'href' => '/contact#form', 'class' => 'btn btn-ghost' ),
			),
			'journeysEyebrow' => 'What we test',
			'journeysTitle'   => 'What We Test: Retail Software Testing Services',
			'journeysIntro'   => 'Our retail software testing services cover the journeys and risks that matter most to your revenue.',
			'journeys'  => array(
				array(
					't' => 'Catalog and Discovery: eCommerce Search and Catalogue Testing',
					'd' => 'Our eCommerce search and catalogue testing checks search, filters, product variants, stock status, and content. We run it across devices, browsers, regions, and customer states.',
				),
				array(
					't' => 'Cart, Checkout and Payments: Cart and Checkout Regression Testing',
					'd' => 'Cart and checkout regression testing treats the buying path as one connected journey. We cover cart rules, delivery choices, tax, payment methods, failures, retries, refunds, and order confirmation.',
				),
				array(
					't' => 'Promotions and Pricing: Promotion and Pricing Testing',
					'd' => 'Promotion and pricing testing checks who is eligible, how offers stack, regional prices, and final totals. We focus on the combinations most likely to hurt margin or customer trust.',
				),
				array(
					't' => 'Performance and Resilience',
					'd' => 'We measure response times and capacity. We also check how the site fails and recovers under the demand you expect from campaigns and seasonal peaks.',
				),
				array(
					't' => 'Order and Inventory Integration Testing',
					'd' => 'Order and inventory integration testing checks the services behind the shop. We test the links between stock, pricing, payment, and fulfillment, so an order never outruns what you can ship.',
				),
				array(
					't' => 'Customer Assistance',
					'd' => 'If a chatbot or assistant helps shoppers choose products or ask questions, we test it too. We check approved policies, escalation, permissions, and answer accuracy.',
				),
			),
			'spotlight' => '<div class="fr-callout reveal"><div><h2>eCommerce Performance Testing for Peak Season</h2><p>Peak days punish weak spots. Our eCommerce performance testing for peak season models the traffic you plan for and shows where the site slows down. You can then fix problems before shoppers find them.</p><h3>Black Friday Load Testing</h3><p>Black Friday load testing proves your site can handle its busiest day. We run load and stress tests against agreed limits and give a clear readiness recommendation. See our <a href="' . ow_home( '/services/performance-load-testing' ) . '">Performance and Load Testing</a> service for more.</p></div></div><div class="fr-callout reveal"><div><h2>Key Delivery Risks</h2><p>Small errors cost real money in retail. Four risks come up most.</p><h3>Wrong prices</h3><p>A bad price or discount hurts margin and trust.</p><h3>Failed payments</h3><p>A payment error loses a sale and adds support work.</p><h3>Oversold stock</h3><p>Orders you cannot ship raise fulfillment costs and complaints.</p><h3>Slow checkout</h3><p>Shoppers leave when the final step drags.</p></div></div><div class="fr-callout reveal"><div><h2>eCommerce QA for Marketplaces and Retailers</h2><p>Our eCommerce QA for marketplaces and retailers fits teams that release changes all year round. It suits retailers, marketplace teams, and commerce software providers. We test customer-facing and back-office changes through the whole trading calendar.</p></div></div>',
			'breaksTitle' => 'Key Delivery Risks',
			'breaks'    => 'Small errors cost real money in retail. Wrong prices, failed payments, oversold stock, and slow checkout come up most.',
			'whoTitle'   => 'Who it is for',
			'who'       => 'Our eCommerce QA for marketplaces and retailers fits teams that release changes all year round. It suits retailers, marketplace teams, and commerce software providers.',
			'principleTitle' => 'How We Work',
			'principleLead'  => 'Core quality assurance comes first.',
			'principle' => 'Work starts with a ranked scope based on revenue paths, customer impact, and campaign dates.',
			'principleSteps' => array(
				array(
					't' => 'Prioritize',
					'd' => 'We rank journeys and campaign changes by customer and commercial risk.',
				),
				array(
					't' => 'Test',
					'd' => 'We run regression checks and capture reproducible defect evidence.',
				),
				array(
					't' => 'Recommend',
					'd' => 'We give a release recommendation. You make the decision.',
				),
				array(
					't' => 'Hand over',
					'd' => 'You keep the reusable tests, data needs, and guidance for future trading events.',
				),
			),
			'capsEyebrow' => 'What you receive',
			'capsTitle'   => 'What You Receive',
			'capsIntro'   => 'Clear outputs for an informed release decision.',
			'caps'      => array(
				array(
					't' => 'Prioritized scope',
					'd' => 'Revenue journeys and campaign changes, ranked by customer and commercial risk.',
				),
				array(
					't' => 'Regression coverage',
					'd' => 'Repeatable checks across catalog, checkout, payment, and fulfillment.',
				),
				array(
					't' => 'Defect evidence',
					'd' => 'Steps you can repeat, with browser, device, account, and order context.',
				),
				array(
					't' => 'Release recommendation',
					'd' => 'Results, open issues, and trading risks, ready for your review.',
				),
				array(
					't' => 'Handover',
					'd' => 'Reusable tests, data needs, and campaign guidance for your team.',
				),
			),
			'relatedEyebrow' => 'Related services',
			'relatedTitle'   => 'Related Services',
			'relatedIntro'   => 'We pick services for the risks in scope.',
			'related'   => array(
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/functional-regression-testing',
					'title'  => 'Functional and Regression Testing',
					'text'   => 'Coverage for catalog, cart, checkout, and post-purchase journeys.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/performance-load-testing',
					'title'  => 'Performance and Load Testing',
					'text'   => 'Capacity and resilience checks for campaigns and seasonal demand.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/visual-ai-ui-regression-testing',
					'title'  => 'Visual AI and UI Regression Testing',
					'text'   => 'Visual coverage across journeys, devices, and responsive layouts.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/api-testing-services',
					'title'  => 'API Testing',
					'text'   => 'Checks across inventory, pricing, payment, and fulfillment services.',
				),
				array(
					'pillar' => 'Testing AI Applications',
					'href'   => '/services/conversational-ai-testing',
					'title'  => 'Conversational AI Testing',
					'text'   => 'Targeted testing where assistants support shoppers.',
				),
			),
			'proof'     => '',
			'faqTitle'  => 'Frequently Asked Questions',
			'faq'       => array(
				array(
					'q' => 'What do ecommerce software testing services include?',
					'a' => 'They cover catalog and search, cart and checkout, payments, promotions, performance, and order integrations. We test them as connected journeys, not separate parts.',
				),
				array(
					'q' => 'How do you test promotions and pricing?',
					'a' => 'We check eligibility, stacking rules, regional prices, and totals. We focus on the combinations most likely to affect margin.',
				),
				array(
					'q' => 'When should we start peak season testing?',
					'a' => 'Start well before the campaign. That leaves time to fix what the load test finds. We rank scope by revenue paths and campaign dates.',
				),
				array(
					'q' => 'Can you test our marketplace or commerce platform?',
					'a' => 'Yes. We test retailers, marketplace tech, and commerce software providers, including the services behind the storefront.',
				),
				array(
					'q' => 'What do we get at the end?',
					'a' => 'You get a ranked scope, regression coverage, defect proof, a release recommendation, and reusable tests for the next trading event.',
				),
			),
			'closeTitle' => 'Start a Pilot Week',
			'closeText'  => 'One week on your systems. No invoice. One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.',
			'closeCta'   => 'Start a Pilot Week',
			'closeHref'  => '/contact#pilot',
			'closeLink'  => 'Talk to an engineer',
			'closeLinkHref' => '/contact#form',
		),
		'supply-chain'       => array(
			'crumb'     => 'Supply Chain',
			'pageTitle' => 'Supply Chain Software Testing | WMS & EDI QA',
			'pageDesc'  => 'Supply chain software testing for orders, inventory, warehouse and transport integrations, with traceable evidence. Start a free pilot week with us today.',
			'image'     => 'supply-chain-concept.jpg',
			'imageAlt'  => 'Order, inventory, integration and routing checks supporting a release review',
			'title'     => 'Software Testing Services for Supply Chain',
			'lede'      => 'Optimworks offers software testing services for supply chain teams. We test orders, inventory, warehouse processes, transportation, and partner integrations. You get checks you can repeat. You get proof for every defect. You also get clear release advice. You decide when to deploy.',
			'heroCtas'  => array(
				array( 'label' => 'Start a Pilot Week', 'href' => '/contact#pilot', 'class' => 'btn btn-brand' ),
				array( 'label' => 'Talk to an engineer', 'href' => '/contact#form', 'class' => 'btn btn-ghost' ),
			),
			'journeysEyebrow' => 'What we test',
			'journeysTitle'   => 'What We Test: Logistics Software Testing Services',
			'journeysIntro'   => 'Our logistics software testing services cover the steps that keep goods moving.',
			'journeys'  => array(
				array(
					't' => 'Orders and Events: Event-Driven Order Testing',
					'd' => 'Event-driven order testing verifies the order and timing of events. We look for repeats and lost messages. We test new, changed, and cancelled orders. We also check how the system recovers.',
				),
				array(
					't' => 'Order Management System Testing',
					'd' => 'Our order management system testing follows an order from start to end. Each update must reach the right system. It must arrive in the right order.',
				),
				array(
					't' => 'EDI and Integration Testing',
					'd' => 'EDI and integration testing checks the files and messages between your systems. This covers warehouse, transport, carrier, stock, and shop systems. We also test slow replies and retries.',
				),
				array(
					't' => 'TMS and Carrier Integration Testing',
					'd' => 'TMS and carrier integration testing checks the link between your transport system and your carriers. We test bookings, status updates, and failed messages.',
				),
				array(
					't' => 'Inventory Accuracy Testing',
					'd' => 'Inventory accuracy testing checks stock counts, locations, and holds. We check them in every system and every sales channel.',
				),
				array(
					't' => 'Warehouse Workflow Testing',
					'd' => 'Warehouse workflow testing covers the steps that move goods in and out. We test the normal path. We also test the problems staff meet every day.',
				),
				array(
					't' => 'Operational Volume',
					'd' => 'We test busy waves and backlogs. We see how fast the system recovers. You learn your limits before demand grows.',
				),
				array(
					't' => 'Automated Decisions',
					'd' => 'Some software uses AI to book or route goods. We test what it may do and what limits it must follow. We test how it handles errors. We also check when a person must step in.',
				),
			),
			'spotlight' => '<div class="fr-callout reveal"><div><h2>Key Delivery Risks</h2><p>Small software faults can cause big delays. Four risks come up most.</p><h3>Late events</h3><p>A late message leaves staff with old facts.</p><h3>Duplicated orders</h3><p>The same order arrives twice. Stock and cost are then wrong.</p><h3>Inaccurate inventory</h3><p>Stock numbers do not match the shelf. Orders cannot be filled.</p><h3>Failed partner messages</h3><p>A partner never gets a message. Pickups are missed. Deliveries run late.</p></div></div><div class="fr-callout reveal"><div><h2>QA for Logistics and Operations Platforms</h2><p>Our QA for logistics and operations platforms fits software that sits in the path of physical work. That includes logistics, stock, and operations platforms. These systems were rarely built to work together. We test the points where they meet.</p></div></div>',
			'breaksTitle' => 'Key Delivery Risks',
			'breaks'    => 'Small software faults can cause big delays. Late events, duplicated orders, inaccurate inventory, and failed partner messages come up most.',
			'whoTitle'   => 'Who it is for',
			'who'       => 'Our QA for logistics and operations platforms fits software that sits in the path of physical work. That includes logistics, stock, and operations platforms.',
			'principleTitle' => 'How We Work',
			'principleLead'  => 'Quality testing comes first.',
			'principle' => 'We start with a ranked scope. We rank by how much work depends on each part, how much is changing, and what a failure costs.',
			'principleSteps' => array(
				array(
					't' => 'Prioritize',
					'd' => 'We rank journeys and links by dependency and cost of failure.',
				),
				array(
					't' => 'Test',
					'd' => 'We run checks you can repeat. We record proof, such as messages, times, and data.',
				),
				array(
					't' => 'Recommend',
					'd' => 'We give release advice. You keep the deployment decision.',
				),
				array(
					't' => 'Hand over',
					'd' => 'You keep the tests, the data setups, and the proof. Your team can own them.',
				),
			),
			'capsEyebrow' => 'What you receive',
			'capsTitle'   => 'What You Receive',
			'capsIntro'   => 'Clear results to help you decide on a release.',
			'caps'      => array(
				array(
					't' => 'Prioritized scope',
					'd' => 'Journeys and links, ranked by dependency and cost of failure.',
				),
				array(
					't' => 'Regression coverage',
					'd' => 'Checks you can repeat across orders, stock, warehouse, and transport steps.',
				),
				array(
					't' => 'Defect evidence',
					'd' => 'Steps you can repeat, with messages, timestamps, and data.',
				),
				array(
					't' => 'Release recommendation',
					'd' => 'Results and risks, ready for your review.',
				),
				array(
					't' => 'Handover',
					'd' => 'Tests, data setups, and proof, passed to your team.',
				),
			),
			'relatedEyebrow' => 'Related services',
			'relatedTitle'   => 'Related Services',
			'relatedIntro'   => 'We pick services for the risks in scope.',
			'related'   => array(
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/api-testing-services',
					'title'  => 'API Testing',
					'text'   => 'Checks for contracts, timeouts, retries, and recovery.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/functional-regression-testing',
					'title'  => 'Functional and Regression Testing',
					'text'   => 'Coverage for the steps and exceptions that staff use.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/performance-load-testing',
					'title'  => 'Performance and Load Testing',
					'text'   => 'Volume and recovery tests for busy periods.',
				),
				array(
					'pillar' => 'Data and AI Testing',
					'href'   => '/services/etl-data-pipeline-testing',
					'title'  => 'ETL and Data Pipeline Testing',
					'text'   => 'Checks on the data feeds behind stock and reports.',
				),
				array(
					'pillar' => 'Testing AI Applications',
					'href'   => '/services/ai-agent-testing',
					'title'  => 'AI Agent Testing',
					'text'   => 'Tests for AI that books or routes goods.',
				),
			),
			'proofTitle' => 'Decision-Ready Evidence',
			'proof'     => 'Our proof follows each transaction across systems. Your team can see where a failure began. They can see what it hit.',
			'faqTitle'  => 'Frequently Asked Questions',
			'faq'       => array(
				array(
					'q' => 'What do supply chain software testing services include?',
					'a' => 'They cover orders, links between systems, stock, warehouse steps, transport, and volume. We test them together, so you see where a failure starts.',
				),
				array(
					'q' => 'How do you test EDI and partner links?',
					'a' => 'We check the files and messages between your systems and your partners. We also test slow replies, retrievals, and recovery.',
				),
				array(
					'q' => 'How do you test inventory accuracy?',
					'a' => 'We check stock counts, locations, and holds in each system and channel. We look for places where the numbers drift apart.',
				),
				array(
					'q' => 'Can you test event-driven order flows?',
					'a' => 'Yes. We check the order of events and their timing. We look for repeats and lost messages. We confirm that the system recovers.',
				),
				array(
					'q' => 'What do we get at the end?',
					'a' => 'You get a ranked scope, repeat checks, defect proof, release advice, and tests your team can reuse.',
				),
			),
			'closeTitle' => 'Start a Pilot Week',
			'closeText'  => 'One week on your systems. No invoice. One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.',
			'closeCta'   => 'Start a Pilot Week',
			'closeHref'  => '/contact#pilot',
			'closeLink'  => 'Talk to an engineer',
			'closeLinkHref' => '/contact#form',
		),
		'education'          => array(
			'crumb'     => 'Education',
			'pageTitle' => 'Education Software Testing Services | LMS & eLearning',
			'pageDesc'  => 'Education software testing services for learning platforms: enrolment, access, content, assessments and accessibility. Start a free pilot week with us.',
			'image'     => 'education-concept.jpg',
			'imageAlt'  => 'Identity, content, assessment and access checks supporting a release review',
			'title'     => 'Software Testing Services for the Education Industry',
			'lede'      => 'Optimworks provides education software testing services for learners, teachers, and administrators. We test enrolment, sign-in, learning content, assessments, and access. You get checks you can repeat, proof for every defect, and clear release advice. You keep the release decision.',
			'heroCtas'  => array(
				array( 'label' => 'Start a Pilot Week', 'href' => '/contact#pilot', 'class' => 'btn btn-brand' ),
				array( 'label' => 'Talk to an engineer', 'href' => '/contact#form', 'class' => 'btn btn-ghost' ),
			),
			'journeysEyebrow' => 'What we test',
			'journeysTitle'   => 'What We Test: Edtech QA Services',
			'journeysIntro'   => 'Our edtech QA services cover the journeys and risks that keep learning on track.',
			'journeys'  => array(
				array(
					't' => 'Student Enrolment and Access Testing',
					'd' => 'Student enrolment and access testing checks sign-in, roles, and permissions. We test enrolment and access to courses, results, and records for each user group.',
				),
				array(
					't' => 'LMS Testing Services',
					'd' => 'Our LMS testing services follow a learner through the platform. We check each step, from first sign-in to final result. We test the views that teachers and admins use too.',
				),
				array(
					't' => 'eLearning Platform Testing: Content Integrity',
					'd' => 'Every piece of published content must be right. Our eLearning platform testing checks content, versions, media, and progress tracking. We test in different browsers, on different devices, and on slow networks.',
				),
				array(
					't' => 'Online Assessment Testing',
					'd' => 'Online assessment testing covers how questions are delivered and timed. We check submissions, marking rules, and results. We also check who can see test material.',
				),
				array(
					't' => 'Education Accessibility Testing (WCAG)',
					'd' => 'Education accessibility testing (WCAG) checks key journeys against agreed standards. Every learner should be able to take part. See our Accessibility Testing service for more.',
				),
				array(
					't' => 'Learning Platform Performance Testing',
					'd' => 'Term starts, exam windows, and live sessions bring a rush of users. Learning platform performance testing shows if your platform can cope. You see the limits before the rush.',
				),
				array(
					't' => 'AI Tutor and Educational Copilot Testing',
					'd' => 'Some platforms use AI tutors or copilots. Our AI tutor and educational copilot testing checks answers against approved material. We check limits, user age rules, and when a person must step in.',
				),
			),
			'spotlight' => '<div class="fr-callout reveal"><div><h2>Key Delivery Risks</h2><p>Small faults can disrupt learning and shake trust. Four risks come up most.</p><h3>Failed access</h3><p>Learners cannot sign in or see the wrong course.</p><h3>Unavailable content</h3><p>Lessons, media, or files do not load when needed.</p><h3>Incorrect results</h3><p>Marks and grades are wrong or missing.</p><h3>Exposed assessment material</h3><p>Test content reaches people who should not see it.</p></div></div><div class="fr-callout reveal"><div><h2>QA for Education Providers and Learning Platform Teams</h2><p>Our QA for education providers and learning platform teams fits schools, universities, professional learning, and international learners. We work with education providers, learning platform teams, and software suppliers.</p></div></div>',
			'breaksTitle' => 'Key Delivery Risks',
			'breaks'    => 'Small faults can disrupt learning and shake trust. Failed access, unavailable content, incorrect results, and exposed assessment material come up most.',
			'whoTitle'   => 'Who it is for',
			'who'       => 'Our QA for education providers and learning platform teams fits schools, universities, professional learning, and international learners. We work with education providers, learning platform teams, and software suppliers.',
			'principleTitle' => 'How We Work',
			'principleLead'  => 'Quality testing comes first.',
			'principle' => 'We start with a ranked scope. We rank by learner impact, the academic calendar, and the risk of each change.',
			'principleSteps' => array(
				array(
					't' => 'Prioritize',
					'd' => 'We rank learner and staff journeys by calendar, audience, and change risk.',
				),
				array(
					't' => 'Test',
					'd' => 'We run checks you can repeat. We record proof, including user role, device, content, and timing.',
				),
				array(
					't' => 'Recommend',
					'd' => 'We give release advice. You keep the release decision.',
				),
				array(
					't' => 'Hand over',
					'd' => 'You keep the tests, the data needs, and our advice for future busy periods.',
				),
			),
			'capsEyebrow' => 'What you receive',
			'capsTitle'   => 'What You Receive',
			'capsIntro'   => 'Clear results to help you decide on a release.',
			'caps'      => array(
				array(
					't' => 'Prioritized scope',
					'd' => 'Learner and staff journeys, ranked by calendar, audience and change risk.',
				),
				array(
					't' => 'Regression coverage',
					'd' => 'Checks you can repeat across enrolment, content, assessment and access.',
				),
				array(
					't' => 'Defect evidence',
					'd' => 'Steps you can repeat, with user role, device, content and timing.',
				),
				array(
					't' => 'Release recommendation',
					'd' => 'Results, open issues and learner impact, ready for your decision.',
				),
				array(
					't' => 'Handover',
					'd' => 'Tests, data needs, and peak period advice, passed to your team.',
				),
			),
			'relatedEyebrow' => 'Related services',
			'relatedTitle'   => 'Related Services',
			'relatedIntro'   => 'We pick services for the risks in scope.',
			'related'   => array(
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/functional-regression-testing',
					'title'  => 'Functional and Regression Testing',
					'text'   => 'Coverage for enrolment, access, learning, and assessment journeys.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/performance-load-testing',
					'title'  => 'Performance and Load Testing',
					'text'   => 'Capacity and recovery checks for term starts and exam windows.',
				),
				array(
					'pillar' => 'Core QA Services',
					'href'   => '/services/accessibility-testing',
					'title'  => 'Accessibility Testing',
					'text'   => 'Checks of learner and staff journeys against agreed standards.',
				),
				array(
					'pillar' => 'Testing AI Applications',
					'href'   => '/services/genai-llm-application-testing',
					'title'  => 'GenAI and LLM Application Testing',
					'text'   => 'Tests where tutors or copilots support learning.',
				),
			),
			'proofTitle' => 'Decision-Ready Evidence',
			'proof'     => 'Our proof is organized around user roles, learning journeys, and calendar pressure. Your team can judge the impact before release.',
			'faqTitle'  => 'Frequently Asked Questions',
			'faq'       => array(
				array(
					'q' => 'What do education software testing services include?',
					'a' => 'They cover enrolment, access, content, assessments, busy periods, and accessibility. We test them as connected journeys, so you see the real learner experience.',
				),
				array(
					'q' => 'How do you test online assessments?',
					'a' => 'We check how questions are delivered and timed. We check submissions, marking, and results. We also check who can access test material.',
				),
				array(
					'q' => 'Can you test for busy periods like term starts?',
					'a' => 'Yes. We model the load you expect and run tests against agreed limits. You get a clear view of capacity and recovery.',
				),
				array(
					'q' => 'Do you test AI tutors and copilots?',
					'a' => 'Yes. We test answers against approved material and set limits. We also check user age rules and when a person must step in.',
				),
				array(
					'q' => 'What do we get at the end?',
					'a' => 'You get a ranked scope, repeat checks, defect proof, release advice, and tests your team can reuse.',
				),
			),
			'closeTitle' => 'Start a Pilot Week',
			'closeText'  => 'One week on your systems. No invoice. One experienced engineer. Real test work in your tools. A written summary at the end. You keep the work either way.',
			'closeCta'   => 'Start a Pilot Week',
			'closeHref'  => '/contact#pilot',
			'closeLink'  => 'Talk to an engineer',
			'closeLinkHref' => '/contact#form',
		),
	);

	return $data;
}

/**
 * Hub cards for the industries index (from industries.index.tsx).
 *
 * @return array<int,array{n:string,href:string,title:string,text:string,image:string,imageAlt:string}>
 */
function ow_industries_hub() {
	return array(
		array(
			'n'        => '01',
			'href'     => '/industries/financial-services',
			'title'    => 'Financial Services',
			'text'     => 'Our financial services software testing covers payments, portfolios, reporting, and integrations against financial controls and customer expectations.',
			'image'    => 'financial-services-concept.jpg',
			'imageAlt' => 'Payment and control gates on a money path',
		),
		array(
			'n'        => '02',
			'href'     => '/industries/healthcare',
			'title'    => 'Healthcare',
			'text'     => 'Our healthcare software testing services cover health records, telehealth, and patient services for accuracy, privacy, accessibility, and reliable integration.',
			'image'    => 'healthcare-concept.jpg',
			'imageAlt' => 'Record and access gates on a care path',
		),
		array(
			'n'        => '03',
			'href'     => '/industries/ecommerce-retail',
			'title'    => 'eCommerce and Retail',
			'text'     => 'Our eCommerce testing services follow the shopper from catalog to checkout, including promotions and fulfillment on peak days.',
			'image'    => 'ecommerce-retail-concept.jpg',
			'imageAlt' => 'Catalogue to checkout checks on a retail path',
		),
		array(
			'n'        => '04',
			'href'     => '/industries/supply-chain',
			'title'    => 'Supply Chain',
			'text'     => 'Our supply chain software testing covers orders, inventory, warehouse workflows, and partner integrations where systems meet.',
			'image'    => 'supply-chain-concept.jpg',
			'imageAlt' => 'Event and inventory nodes on a logistics path',
		),
		array(
			'n'        => '05',
			'href'     => '/industries/education',
			'title'    => 'Education',
			'text'     => 'Our education software testing services cover enrolment, learning content, assessments, and access across institutions and regions.',
			'image'    => 'education-concept.jpg',
			'imageAlt' => 'Identity and assessment gates on a learning path',
		),
	);
}

/**
 * Lookup a single industry by slug.
 *
 * @param string $slug Post slug / route param.
 * @return array<string,mixed>|null
 */
function ow_get_industry( $slug ) {
	$all = ow_industries_data();
	$slug = (string) $slug;
	return isset( $all[ $slug ] ) ? $all[ $slug ] : null;
}
