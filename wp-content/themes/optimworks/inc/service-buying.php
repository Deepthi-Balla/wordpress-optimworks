<?php
/**
 * Service buying page stack — PHP port of ServiceBuyingPage / ServiceFlow / ServiceVisual.
 *
 * @package OptimWorks
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SVG icon use markup matching IconSprite symbols.
 *
 * @param string $id Icon id, e.g. i-arrow or #i-arrow.
 * @return string
 */
function ow_icon( $id ) {
	$id = ltrim( (string) $id, '#' );
	return '<svg aria-hidden="true"><use href="#' . esc_attr( $id ) . '"></use></svg>';
}

/**
 * Escaped home_url helper.
 *
 * @param string $path Path relative to home.
 * @return string
 */
function ow_home( $path = '/' ) {
	return esc_url( home_url( $path ) );
}

/**
 * Tool logo entry for LogoBench.
 *
 * Expects theme assets at assets/tools/. If that folder is missing at runtime,
 * paths still point there (copy from React public/tools when provisioning).
 *
 * @param string $file Filename with or without extension.
 * @param string $name Display name.
 * @return array{src:string,name:string}
 */
function ow_tool( $file, $name ) {
	$file = (string) $file;
	if ( false === strpos( $file, '.' ) ) {
		$file .= '.svg';
	}
	return array(
		'src'  => get_template_directory_uri() . '/assets/tools/' . $file,
		'name' => $name,
	);
}

/**
 * Open ServiceFrame equivalent (main only — header/footer/sprite live in theme chrome).
 */
function ow_service_frame_start() {
	echo "<main>\n";
}

/**
 * Close ServiceFrame equivalent.
 */
function ow_service_frame_end() {
	echo "</main>\n";
}

/**
 * FlowHead — section heading block.
 *
 * @param string      $step    Step number, e.g. 01.
 * @param string      $eyebrow Eyebrow label after step.
 * @param string      $title   Heading (HTML allowed via wp_kses_post).
 * @param string|null $text    Optional supporting paragraph.
 */
function ow_flow_head( $step, $eyebrow, $title, $text = null ) {
	?>
	<div class="sec-head reveal">
		<span class="eyebrow"><?php echo esc_html( $step ); ?> · <?php echo esc_html( $eyebrow ); ?></span>
		<h2><?php echo wp_kses_post( $title ); ?></h2>
		<?php if ( null !== $text && '' !== $text ) : ?>
			<p><?php echo wp_kses_post( $text ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * ServiceFaq accordion — matches ServiceFlow markup for site.js / native details.
 *
 * @param array<int,array{q:string,a:string}> $items FAQ items.
 */
function ow_service_faq( $items ) {
	?>
	<div class="fr-faq reveal">
		<?php foreach ( $items as $item ) : ?>
			<details>
				<summary>
					<?php echo esc_html( $item['q'] ); ?>
					<?php echo ow_icon( 'i-chev' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</summary>
				<p><?php echo esc_html( $item['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Tools pipeline (ac-pipeline) — global service card layout.
 *
 * @param array<int,array{t:string,tools:array<int,array{src?:string,name:string,mark?:string}>}> $groups
 */
function ow_tool_pipeline( $groups ) {
	$count = count( $groups );
	?>
	<div class="ac-pipeline">
		<?php
		foreach ( $groups as $i => $group ) :
			$n = str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT );
			?>
			<div class="ac-tool-stage reveal">
				<h3><span><?php echo esc_html( $n ); ?> / </span><?php echo esc_html( $group['t'] ); ?></h3>
				<ul>
					<?php foreach ( $group['tools'] as $item ) : ?>
						<li>
							<?php if ( ! empty( $item['src'] ) ) : ?>
								<img src="<?php echo esc_url( $item['src'] ); ?>" alt="" loading="lazy" />
							<?php else : ?>
								<b class="flow-bench-own"><?php echo esc_html( isset( $item['mark'] ) ? $item['mark'] : 'tR' ); ?></b>
							<?php endif; ?>
							<span><?php echo esc_html( $item['name'] ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( $i < $count - 1 ) : ?>
					<span class="ac-pipeline-arrow" aria-hidden="true"><?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * LogoBench — alias of ow_tool_pipeline for existing callers.
 *
 * @param array<int,array{t:string,tools:array<int,array{src?:string,name:string,mark?:string}>}> $groups
 */
function ow_logo_bench( $groups ) {
	ow_tool_pipeline( $groups );
}

/**
 * ServiceVisual — hero / card image.
 *
 * @param string $src     Image URL.
 * @param string $label   Alt text.
 * @param bool   $compact Use indcard-art + lazy.
 */
function ow_service_visual( $src, $label = '', $compact = false ) {
	if ( '' === (string) $src ) {
		return;
	}
	$class = $compact ? ' class="indcard-art"' : '';
	$loading = $compact ? 'lazy' : 'eager';
	printf(
		'<img%s src="%s" alt="%s" loading="%s" />',
		$class, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static class attr.
		esc_url( $src ),
		esc_attr( $label ),
		esc_attr( $loading )
	);
}

/**
 * AcceleratorCallout aside (fr-ai-governance).
 *
 * @param array $c Keys: kicker, name, text, href, link, icon, steps[{n,title,text}], footer.
 */
function ow_accelerator_callout( $c ) {
	$name     = isset( $c['name'] ) ? (string) $c['name'] : '';
	$title_id = sanitize_title( $name ) . '-title';
	?>
	<aside class="fr-ai-governance reveal" aria-labelledby="<?php echo esc_attr( $title_id ); ?>">
		<div class="fr-ai-product">
			<div class="fr-ai-product-top">
				<span class="fr-ai-icon" aria-hidden="true">
					<?php echo ow_icon( isset( $c['icon'] ) ? $c['icon'] : 'i-tools' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
				<span><?php echo esc_html( isset( $c['kicker'] ) ? $c['kicker'] : '' ); ?></span>
			</div>
			<h3 id="<?php echo esc_attr( $title_id ); ?>"><?php echo esc_html( $name ); ?></h3>
			<p><?php echo esc_html( isset( $c['text'] ) ? $c['text'] : '' ); ?></p>
			<a href="<?php echo esc_url( isset( $c['href'] ) ? $c['href'] : '#' ); ?>">
				<?php echo esc_html( isset( $c['link'] ) ? $c['link'] : '' ); ?>
				<?php echo ow_icon( 'i-arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
		</div>
		<div class="fr-ai-flow">
			<span class="fr-ai-eyebrow">Where it sits in this service</span>
			<ol>
				<?php foreach ( ( isset( $c['steps'] ) ? $c['steps'] : array() ) as $step ) : ?>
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
				<?php echo esc_html( isset( $c['footer'] ) ? $c['footer'] : '' ); ?>
			</footer>
		</div>
	</aside>
	<?php
}

/**
 * Trigger cards (ac-triggers).
 *
 * @param array<int,array{icon:string,title:string,text:string}> $items
 */
function ow_triggers_grid( $items ) {
	?>
	<div class="ac-triggers stag reveal">
		<?php foreach ( $items as $item ) : ?>
			<article>
				<span class="fr-trigger-mark" aria-hidden="true">
					<?php echo ow_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
				<p><?php echo esc_html( $item['text'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Scope grid (ac-scope card layout).
 *
 * @param array<int,array{icon:string,title:string,text:string,output:string}> $items
 */
function ow_scope_grid( $items ) {
	?>
	<div class="ac-scope stag reveal">
		<?php foreach ( $items as $item ) : ?>
			<article>
				<span class="ac-card-icon">
					<?php echo ow_icon( $item['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</span>
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
				<p><?php echo esc_html( $item['text'] ); ?></p>
				<b><?php echo esc_html( $item['output'] ); ?></b>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Delivery model (ac-delivery cards, no index column).
 *
 * @param array<int,array{phase:string,owner:string,text:string,output:string}> $items
 */
function ow_delivery_model( $items ) {
	?>
	<ol class="ac-delivery">
		<?php foreach ( $items as $item ) : ?>
			<li class="reveal">
				<div class="au-delivery-copy">
					<span><?php echo esc_html( $item['owner'] ); ?></span>
					<h3><?php echo esc_html( $item['phase'] ); ?></h3>
					<p><?php echo esc_html( $item['text'] ); ?></p>
				</div>
				<div class="au-delivery-output">
					<span>Output</span>
					<b><?php echo esc_html( $item['output'] ); ?></b>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php
}

/**
 * Engagement option cards (ac-engage).
 *
 * @param array<int,array{label:string,title:string,text:string}> $items
 */
function ow_engage_cards( $items ) {
	?>
	<div class="au-engage ac-engage reveal">
		<?php foreach ( $items as $item ) : ?>
			<article>
				<span><?php echo esc_html( $item['label'] ); ?></span>
				<h3><?php echo esc_html( $item['title'] ); ?></h3>
				<p><?php echo esc_html( $item['text'] ); ?></p>
			</article>
		<?php endforeach; ?>
	</div>
	<?php
}

/**
 * Resolve hero background image URI for a service buying page.
 *
 * Prefers $p['heroBg'] (filename or absolute URL). Falls back to
 * {post-slug}-background.png, then the AITC reference background.
 *
 * @param array $p Buying page props.
 * @return string Absolute image URI.
 */
function ow_service_hero_bg_uri( $p ) {
	$theme_uri = get_template_directory_uri() . '/assets/images/';
	$theme_dir = get_template_directory() . '/assets/images/';
	$fallback  = $theme_uri . 'ai-assisted-test-case-generation-background.png';

	$candidates = array();
	if ( ! empty( $p['heroBg'] ) ) {
		$candidates[] = (string) $p['heroBg'];
	}
	$slug = '';
	if ( isset( $GLOBALS['post']->post_name ) ) {
		$slug = (string) $GLOBALS['post']->post_name;
	}
	if ( $slug ) {
		$candidates[] = $slug . '-background.png';
	}
	if ( ! empty( $p['image'] ) ) {
		$img = (string) $p['image'];
		// Prefer basename if ow_get_service already resolved to a URI.
		$candidates[] = basename( preg_replace( '/\?.*$/', '', $img ) );
	}

	foreach ( $candidates as $file ) {
		$file = (string) $file;
		if ( 0 === strpos( $file, 'http://' ) || 0 === strpos( $file, 'https://' ) ) {
			return $file;
		}
		$base = basename( preg_replace( '/\?.*$/', '', $file ) );
		if ( '' !== $base && is_file( $theme_dir . $base ) ) {
			return $theme_uri . $base;
		}
	}

	return $fallback;
}

/**
 * Format a service title for the OW hero (line breaks + orange span).
 *
 * @param string $title Plain title.
 * @return string Safe HTML.
 */
function ow_format_service_hero_title( $title ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	if ( '' === $title ) {
		return '';
	}
	$words = preg_split( '/\s+/', $title );
	$n     = count( $words );
	if ( 1 === $n ) {
		return '<span>' . esc_html( $words[0] ) . '</span>';
	}
	if ( 2 === $n ) {
		return esc_html( $words[0] ) . '<br><span>' . esc_html( $words[1] ) . '</span>';
	}
	$start  = (int) floor( $n / 3 );
	$len    = max( 1, (int) ceil( $n / 3 ) );
	$before = array_slice( $words, 0, $start );
	$mid    = array_slice( $words, $start, $len );
	$after  = array_slice( $words, $start + $len );
	$html   = '';
	if ( $before ) {
		$html .= esc_html( implode( ' ', $before ) ) . '<br>';
	}
	$html .= '<span>' . esc_html( implode( ' ', $mid ) ) . '</span>';
	if ( $after ) {
		$html .= '<br>' . esc_html( implode( ' ', $after ) );
	}
	return $html;
}

/**
 * Soft-break a short card title for OW problem/scope cards.
 *
 * @param string $title   Title text.
 * @param bool   $accent  When true, wrap the middle segment in <span> for brand accent.
 * @return string Safe HTML with optional <br>/<span>.
 */
function ow_soft_break_title( $title, $accent = false ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	$words = preg_split( '/\s+/', $title );
	$n     = count( $words );
	if ( $n < 3 ) {
		return $accent ? '<span>' . esc_html( $title ) . '</span>' : esc_html( $title );
	}
	if ( $accent ) {
		$start  = (int) floor( $n / 3 );
		$len    = max( 1, (int) ceil( $n / 3 ) );
		$before = array_slice( $words, 0, $start );
		$mid    = array_slice( $words, $start, $len );
		$after  = array_slice( $words, $start + $len );
		$html   = '';
		if ( $before ) {
			$html .= esc_html( implode( ' ', $before ) ) . '<br>';
		}
		$html .= '<span>' . esc_html( implode( ' ', $mid ) ) . '</span>';
		if ( $after ) {
			$html .= ' ' . esc_html( implode( ' ', $after ) );
		}
		return $html;
	}
	$mid = (int) ceil( $n / 2 );
	return esc_html( implode( ' ', array_slice( $words, 0, $mid ) ) ) . '<br>' . esc_html( implode( ' ', array_slice( $words, $mid ) ) );
}

/**
 * Decorative SVG icon for OW ownership rows (cycles by index).
 *
 * @param int $index Row index.
 * @return string SVG markup.
 */
function ow_ow_ownership_icon_svg( $index ) {
	$icons = array(
		'<svg viewBox="0 0 40 40" fill="none"><path d="M20 4 36 12 20 20 4 12 20 4Z"/><path d="m4 19 16 8 16-8M4 26 20 34l16-8"/></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><path d="M13 8H8.5A2.5 2.5 0 0 0 6 10.5v23A2.5 2.5 0 0 0 8.5 36h23a2.5 2.5 0 0 0 2.5-2.5v-23A2.5 2.5 0 0 0 31.5 8H27"/><path d="M14 5h12v7H14zM13 19h4M13 25h4M22 19h6M22 25h6M22 31h6"/><path d="m17 16 2 2 4-4"/></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><path d="M8 5h16l8 8v11M24 5v8h8M8 5v28a2 2 0 0 0 2 2h11"/><circle cx="29" cy="29" r="8"/><path d="m26 26 6 6m0-6-6 6"/></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><path d="M20 20 13.5 13.5a7 7 0 1 0 0 13.0L20 20Zm0 0 6.5-6.5a7 7 0 1 1 0 13L20 20Z"/></svg>',
	);
	return $icons[ $index % count( $icons ) ];
}

/**
 * Decorative SVG for OW problem cards (cycles by index).
 *
 * @param int $index Item index.
 * @return string SVG markup.
 */
function ow_ow_problem_icon_svg( $index ) {
	$icons = array(
		'<svg viewBox="0 0 40 40" fill="none"><path d="M20 4 35 11.5 20 19 5 11.5 20 4Z" /><path d="m5 19.5 15 7.5 15-7.5M5 27.5 20 35l15-7.5" /></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><path d="m15.2 24.8-3.1 3.1a6.2 6.2 0 0 1-8.8-8.8l7.2-7.2a6.2 6.2 0 0 1 8.8 0" /><path d="m24.8 15.2 3.1-3.1a6.2 6.2 0 0 1 8.8 8.8l-7.2 7.2a6.2 6.2 0 0 1-8.8 0" /><path d="m14.5 25.5 11-11" /></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><circle cx="20" cy="11" r="6" /><path d="M8.5 34v-3.5A11.5 11.5 0 0 1 20 19a11.5 11.5 0 0 1 11.5 11.5V34" /><path d="M8.5 16a5.5 5.5 0 0 0-5.5 5.5V29M31.5 16a5.5 5.5 0 0 1 5.5 5.5V29" /></svg>',
		'<svg viewBox="0 0 40 40" fill="none"><path d="M20 4 35 11.5 20 19 5 11.5 20 4Z" /><path d="m5 19.5 15 7.5 15-7.5M5 27.5 20 35l15-7.5" /></svg>',
	);
	return $icons[ $index % count( $icons ) ];
}

/**
 * Decorative SVG for OW scope steps (cycles by index).
 *
 * @param int $index Step index.
 * @return string SVG markup.
 */
function ow_ow_scope_icon_svg( $index ) {
	$icons = array(
		'<svg viewBox="0 0 32 32" fill="none"><path d="M8 3.5h11l6 6V27a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 7 27V5a1.5 1.5 0 0 1 1-1.5Z"/><path d="M19 3.8V10h6M11 15l1.5 1.5L15 14M17.5 16h4M11 21l1.5 1.5L15 20M17.5 22h4"/></svg>',
		'<svg viewBox="0 0 32 32" fill="none"><path d="m15.8 3 2.1 7.1L25 12.2l-7.1 2.1-2.1 7.1-2.1-7.1-7.1-2.1 7.1-2.1L15.8 3Z"/><path d="m25.5 3 .9 3.1 3.1.9-3.1.9-.9 3.1-.9-3.1-3.1-.9 3.1-.9.9-3.1Z"/><path d="m7 22 .7 2.3L10 25l-2.3.7L7 28l-.7-2.3L4 25l2.3-.7L7 22Z"/></svg>',
		'<svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="9" r="4"/><path d="M8.5 25v-2.2a7.5 7.5 0 0 1 15 0V25M5.5 13a3.3 3.3 0 1 0 0 6.6M26.5 13a3.3 3.3 0 1 1 0 6.6M3.5 27v-1.8a5.2 5.2 0 0 1 4.2-5.1M28.5 27v-1.8a5.2 5.2 0 0 0-4.2-5.1"/></svg>',
		'<svg viewBox="0 0 32 32" fill="none"><path d="M16 3 27 7v8.2c0 6.4-4.6 10.8-11 14-6.4-3.2-11-7.6-11-14V7l11-4Z"/><path d="m11.5 15.5 3 3 6-6"/></svg>',
		'<svg viewBox="0 0 32 32" fill="none"><circle cx="16" cy="5.5" r="3"/><circle cx="6" cy="24.5" r="3"/><circle cx="26" cy="24.5" r="3"/><path d="m14.5 8.2-7 13.5M17.5 8.2l7 13.5M9 24.5h14"/></svg>',
		'<svg viewBox="0 0 32 32" fill="none"><path d="M3 10h24M22 5l5 5-5 5M29 22H5m5-5-5 5 5 5"/></svg>',
	);
	return $icons[ $index % count( $icons ) ];
}

/**
 * Engagement card icon SVG by stage index.
 *
 * @param int $index Card index.
 * @return string SVG markup.
 */
function ow_ow_engage_icon_svg( $index ) {
	$icons = array(
		'<svg viewBox="0 0 64 64" fill="none"><circle cx="29" cy="35" r="23" stroke="currentColor" stroke-width="1.6"/><circle cx="29" cy="35" r="14" stroke="currentColor" stroke-width="1.6"/><circle cx="29" cy="35" r="5" fill="currentColor"/><path d="M29 35 54 10m-13 1 13-1-1 13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'<svg viewBox="0 0 64 64" fill="none"><path d="m32 5 25 13-25 13L7 18 32 5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m8 31 24 13 24-13M8 43l24 13 24-13" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'<svg viewBox="0 0 64 64" fill="none"><path d="M26 5h12l2 7a22 22 0 0 1 5 2l6-3 8 9-4 6a22 22 0 0 1 1 6l5 5-5 11-7-1a22 22 0 0 1-5 3l-2 8H25l-2-8a22 22 0 0 1-5-3l-7 1-5-11 5-5a22 22 0 0 1 1-6l-4-6 8-9 6 3a22 22 0 0 1 5-2l2-7Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="32" cy="32" r="9" stroke="currentColor" stroke-width="1.6"/></svg>',
	);
	return $icons[ $index % count( $icons ) ];
}

/**
 * Full ServiceBuyingPage render using the OW (AITC) design system.
 *
 * Notable keys: title / boundary / spotlight / extra / heroTitleHtml may contain
 * trusted HTML (use wp_kses_post). spotlight/extra may also be callables.
 *
 * @param array $p Buying page props.
 */
function ow_render_service_buying_page( $p ) {
	$ghost_cta      = isset( $p['ghostCta'] ) ? $p['ghostCta'] : 'See what this covers';
	$close_cta      = isset( $p['closeCta'] ) ? $p['closeCta'] : 'Start a Pilot Week';
	$close_href     = isset( $p['closeHref'] ) ? $p['closeHref'] : '/contact#pilot';
	$scope_id       = isset( $p['scopeId'] ) ? $p['scopeId'] : '';
	$hero_bg        = ow_service_hero_bg_uri( $p );
	$hero_cta       = isset( $p['heroCta'] ) ? $p['heroCta'] : ( isset( $p['cta'] ) ? $p['cta'] : 'Talk to an Expert' );
	$hero_desc      = isset( $p['heroDescription'] ) ? $p['heroDescription'] : ( isset( $p['lede'] ) ? $p['lede'] : '' );
	if ( ! empty( $p['heroTitleHtml'] ) ) {
		$hero_title = wp_kses_post( $p['heroTitleHtml'] );
	} else {
		$hero_title = ow_format_service_hero_title( isset( $p['title'] ) ? $p['title'] : '' );
	}

	$triggers = isset( $p['triggers'] ) ? $p['triggers'] : array();
	$scope    = isset( $p['scope'] ) ? $p['scope'] : array();
	$delivery = isset( $p['delivery'] ) ? $p['delivery'] : array();
	$own_items = isset( $p['ownershipItems'] ) ? $p['ownershipItems'] : array();
	$tools    = isset( $p['tools'] ) ? $p['tools'] : array();
	$engage   = isset( $p['engage'] ) ? $p['engage'] : array();
	$faq      = isset( $p['faq'] ) ? $p['faq'] : array();

	$pl = isset( $p['proofLeft'] ) ? $p['proofLeft'] : array( 'kicker' => '', 'title' => '', 'text' => '' );
	$pm = isset( $p['proofMid'] ) ? $p['proofMid'] : array( 'from' => '', 'to' => '', 'title' => '', 'text' => '' );
	$pr = isset( $p['proofRight'] ) ? $p['proofRight'] : array( 'kicker' => '', 'title' => '', 'text' => '' );

	$trigger_title = isset( $p['triggerTitle'] ) ? $p['triggerTitle'] : '';
	$trigger_text  = isset( $p['triggerText'] ) ? $p['triggerText'] : '';
	$scope_title   = isset( $p['scopeTitle'] ) ? $p['scopeTitle'] : '';
	$scope_text    = isset( $p['scopeText'] ) ? $p['scopeText'] : '';
	$delivery_title = isset( $p['deliveryTitle'] ) ? $p['deliveryTitle'] : '';
	$delivery_text  = isset( $p['deliveryText'] ) ? $p['deliveryText'] : '';
	$ownership_title = isset( $p['ownershipTitle'] ) ? $p['ownershipTitle'] : '';
	$ownership_head  = isset( $p['ownershipHead'] ) ? $p['ownershipHead'] : '';
	$ownership_text  = isset( $p['ownershipText'] ) ? $p['ownershipText'] : '';
	$proof_title     = isset( $p['proofTitle'] ) ? $p['proofTitle'] : '';
	$proof_text      = isset( $p['proofText'] ) ? $p['proofText'] : '';
	$eco_title       = isset( $p['ecoTitle'] ) ? $p['ecoTitle'] : '';
	$eco_text        = isset( $p['ecoText'] ) ? $p['ecoText'] : '';
	$engage_title    = isset( $p['engageTitle'] ) ? $p['engageTitle'] : 'Engagement options';
	$close_eyebrow   = isset( $p['closeEyebrow'] ) ? $p['closeEyebrow'] : 'Start with one area';
	$close_title     = isset( $p['closeTitle'] ) ? $p['closeTitle'] : '';
	$close_text      = isset( $p['closeText'] ) ? $p['closeText'] : '';
	$close_link      = isset( $p['closeLink'] ) ? $p['closeLink'] : 'Or discuss the current suite';

	ow_service_frame_start();
	?>
	<div class="service-page fr-enterprise au-enterprise ac-page ow-aitc-design-system">
		<section class="fr-hero ow-aitc-hero" aria-labelledby="ow-aitc-hero-title">
			<div class="ow-aitc-hero-art" aria-hidden="true" style="background-image:url('<?php echo esc_url( $hero_bg ); ?>');"></div>
			<div class="ow-aitc-hero__inner">
				<div class="ow-aitc-hero-copy">
					<p class="ow-aitc-hero-eyebrow">SERVICES</p>
					<h1 id="ow-aitc-hero-title"><?php echo $hero_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in formatter / kses. ?></h1>
					<p class="ow-aitc-hero-description"><?php echo esc_html( $hero_desc ); ?></p>
					<div class="ow-aitc-hero-actions">
						<a class="ow-aitc-hero-button ow-aitc-hero-button--primary" href="<?php echo esc_url( ow_home( '/contact#form' ) ); ?>"><?php echo esc_html( $hero_cta ); ?> <span aria-hidden="true">→</span></a>
						<a class="ow-aitc-hero-button ow-aitc-hero-button--secondary" href="#<?php echo esc_attr( $scope_id ); ?>"><?php echo esc_html( $ghost_cta ); ?> <span aria-hidden="true">↓</span></a>
					</div>
				</div>
			</div>
		</section>

		<section class="band ow-problem" aria-labelledby="ow-problem-title">
			<div class="ow-problem__architecture" aria-hidden="true"></div>
			<div class="wrap ow-problem__inner">
				<div class="ow-problem__intro">
					<p class="ow-problem__eyebrow">01 · THE PROBLEM THIS SERVICE SOLVES</p>
					<h2 id="ow-problem-title"><?php echo ow_soft_break_title( $trigger_title, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
					<p class="ow-problem__description"><?php echo esc_html( $trigger_text ); ?></p>
				</div>
				<div class="ow-problem__list" aria-label="Common testing challenges">
					<?php foreach ( $triggers as $ti => $item ) : ?>
						<article class="ow-problem__item">
							<span class="ow-problem__icon" aria-hidden="true"><?php echo ow_ow_problem_icon_svg( $ti ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3><?php echo ow_soft_break_title( isset( $item['title'] ) ? $item['title'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="ow-scope" id="<?php echo esc_attr( $scope_id ); ?>" aria-labelledby="ow-scope-title">
			<div class="ow-scope__content">
				<header class="ow-scope__header">
					<p class="ow-scope__eyebrow">02 · WHAT WE COVER</p>
					<h2 id="ow-scope-title"><?php
					// Highlight trailing word(s) when title has "and" / multi-word pattern like AITC "Scope and deliverables".
					$st = trim( wp_strip_all_tags( $scope_title ) );
					if ( preg_match( '/^(.*?)\s+(and\s+.+)$/i', $st, $m ) ) {
						echo esc_html( $m[1] ) . ' <span>' . esc_html( $m[2] ) . '</span>';
					} else {
						$sw = preg_split( '/\s+/', $st );
						if ( count( $sw ) > 1 ) {
							$last = array_pop( $sw );
							echo esc_html( implode( ' ', $sw ) ) . ' <span>' . esc_html( $last ) . '</span>';
						} else {
							echo esc_html( $st );
						}
					}
					?></h2>
					<p class="ow-scope__description"><?php echo esc_html( $scope_text ); ?></p>
				</header>
				<div class="ow-scope__steps" aria-label="Scope and deliverables">
					<?php foreach ( $scope as $si => $item ) : ?>
						<article class="ow-scope__step">
							<span class="ow-scope__icon" aria-hidden="true"><?php echo ow_ow_scope_icon_svg( $si ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<h3><?php echo ow_soft_break_title( isset( $item['title'] ) ? $item['title'] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
							<span class="ow-scope__underline"></span>
						</article>
					<?php endforeach; ?>
				</div>
				<?php if ( ! empty( $p['boundary'] ) && empty( $p['hideBoundary'] ) ) : ?>
					<div class="au-boundary reveal ow-scope__boundary">
						<span><?php echo esc_html( isset( $p['boundaryLabel'] ) ? $p['boundaryLabel'] : 'Where this service stops' ); ?></span>
						<p><?php echo wp_kses_post( $p['boundary'] ); ?></p>
					</div>
				<?php endif; ?>
				<?php
				if ( isset( $p['spotlight'] ) ) {
					if ( is_callable( $p['spotlight'] ) ) {
						call_user_func( $p['spotlight'] );
					} elseif ( is_string( $p['spotlight'] ) && '' !== $p['spotlight'] ) {
						echo wp_kses_post( $p['spotlight'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- kses.
					}
				}
				?>
			</div>
		</section>

		<section class="band ow-delivery" aria-labelledby="ow-delivery-title">
			<div class="ow-delivery__architecture" aria-hidden="true"></div>
			<div class="ow-delivery__intro">
				<p class="ow-delivery__eyebrow">03 · HOW THE WORK RUNS</p>
				<h2 id="ow-delivery-title"><?php
				$dt = trim( wp_strip_all_tags( $delivery_title ) );
				if ( preg_match( '/^(.*?)\s+(and\s+.+)$/i', $dt, $m ) ) {
					echo esc_html( $m[1] ) . '<br><span>' . esc_html( $m[2] ) . '</span>';
				} else {
					echo ow_soft_break_title( $dt ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?></h2>
				<p class="ow-delivery__description"><?php echo esc_html( $delivery_text ); ?></p>
			</div>
			<div class="ow-delivery__card" aria-label="Delivery phases and outputs">
				<?php foreach ( $delivery as $index => $phase ) : ?>
					<article class="ow-delivery__row">
						<div class="ow-delivery__number"><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></div>
						<div class="ow-delivery__phase">
							<h3><?php echo esc_html( $phase['phase'] ); ?></h3>
							<p><?php echo esc_html( $phase['text'] ); ?></p>
						</div>
						<div class="ow-delivery__output">
							<span>OUTPUT</span>
							<strong><?php echo esc_html( $phase['output'] ); ?></strong>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="band ow-ownership" aria-labelledby="ow-ownership-title">
			<div class="ow-ownership__dark-panel" aria-hidden="true"></div>
			<div class="ow-ownership__left">
				<p class="ow-ownership__eyebrow">04 · WHO OWNS THE OUTCOME</p>
				<h2 id="ow-ownership-title"><?php
				$ot = trim( wp_strip_all_tags( $ownership_title ) );
				if ( preg_match( '/^(.*?)\s+(and\s+.+)$/i', $ot, $m ) ) {
					echo esc_html( $m[1] ) . '<br>and <span>' . esc_html( preg_replace( '/^and\s+/i', '', $m[2] ) ) . '</span>';
				} else {
					echo ow_soft_break_title( $ot ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?></h2>
				<span class="ow-ownership__accent-line" aria-hidden="true"></span>
				<p class="ow-ownership__principle-label">OWNERSHIP PRINCIPLE</p>
				<h3 class="ow-ownership__principle"><?php echo ow_soft_break_title( $ownership_head ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h3>
				<p class="ow-ownership__description"><?php echo esc_html( $ownership_text ); ?></p>
			</div>
			<div class="ow-ownership__right" aria-label="Ownership responsibilities">
				<?php foreach ( $own_items as $oi => $pair ) : ?>
					<article class="ow-ownership__item">
						<span class="ow-ownership__icon" aria-hidden="true"><?php echo ow_ow_ownership_icon_svg( $oi ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<div class="ow-ownership__copy">
							<h3><?php echo esc_html( $pair[0] ); ?></h3>
							<p><?php echo esc_html( $pair[1] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="ow-evidence" aria-labelledby="ow-evidence-title">
			<svg class="ow-evidence__ornament ow-evidence__ornament--top" viewBox="0 0 520 260" aria-hidden="true"><path d="M250 -20 C330 20 420 105 535 250"/><path d="M264 -25 C345 15 434 101 548 246"/><path d="M278 -30 C360 10 448 96 561 242"/><path d="M292 -35 C375 5 462 91 574 238"/><path d="M306 -40 C390 0 476 86 587 234"/><path d="M320 -45 C405 -5 490 81 600 230"/><path d="M334 -50 C420 -10 504 76 613 226"/><path d="M348 -55 C435 -15 518 71 626 222"/><path d="M362 -60 C450 -20 532 66 639 218"/><path d="M376 -65 C465 -25 546 61 652 214"/><path d="M390 -70 C480 -30 560 56 665 210"/><path d="M404 -75 C495 -35 574 51 678 206"/></svg>
			<svg class="ow-evidence__ornament ow-evidence__ornament--bottom" viewBox="0 0 520 300" aria-hidden="true"><path d="M-30 -20 C65 95 175 205 360 330"/><path d="M-43 -12 C55 104 165 215 350 340"/><path d="M-56 -4 C45 113 155 225 340 350"/><path d="M-69 4 C35 122 145 235 330 360"/><path d="M-82 12 C25 131 135 245 320 370"/><path d="M-95 20 C15 140 125 255 310 380"/><path d="M-108 28 C5 149 115 265 300 390"/><path d="M-121 36 C-5 158 105 275 290 400"/><path d="M-134 44 C-15 167 95 285 280 410"/><path d="M-147 52 C-25 176 85 295 270 420"/></svg>
			<div class="ow-evidence__intro">
				<p class="ow-evidence__eyebrow">05 – WHAT YOU RECEIVE</p>
				<h2 id="ow-evidence-title"><?php echo esc_html( $proof_title ); ?></h2>
				<p class="ow-evidence__description"><?php echo esc_html( $proof_text ); ?></p>
			</div>
			<div class="ow-evidence__visual" aria-hidden="true">
				<div class="ow-evidence__sheet ow-evidence__sheet--back"><span class="ow-evidence__sheet-line ow-evidence__sheet-line--long"></span><span class="ow-evidence__sheet-line"></span><span class="ow-evidence__sheet-line ow-evidence__sheet-line--short"></span></div>
				<div class="ow-evidence__sheet ow-evidence__sheet--middle"><span class="ow-evidence__sheet-line ow-evidence__sheet-line--long"></span><span class="ow-evidence__sheet-line"></span><span class="ow-evidence__sheet-line ow-evidence__sheet-line--short"></span></div>
				<div class="ow-evidence__sheet ow-evidence__sheet--front"><div class="ow-evidence__check-row"><span class="ow-evidence__check">✓</span><i></i></div><div class="ow-evidence__check-row"><span class="ow-evidence__check">✓</span><i></i></div><div class="ow-evidence__check-row"><span class="ow-evidence__check">✓</span><i></i></div></div>
				<span class="ow-evidence__glow"></span>
			</div>
			<div class="ow-evidence__flow" aria-label="Evidence and delivery workflow">
				<article class="ow-evidence__card ow-evidence__card--intake">
					<div class="ow-evidence__card-heading"><span class="ow-evidence__card-icon" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none"><path d="m24 5 19 10-19 10L5 15 24 5Z"/><path d="m5 23 19 10 19-10M5 31l19 10 19-10"/></svg></span><span class="ow-evidence__card-divider"></span><h3><?php echo esc_html( $pl['kicker'] ); ?></h3></div>
					<h4><?php echo esc_html( $pl['title'] ); ?></h4>
					<p><?php echo esc_html( isset( $pl['text'] ) ? $pl['text'] : '' ); ?></p>
				</article>
				<span class="ow-evidence__connector ow-evidence__connector--one" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m8 4 8 8-8 8"/></svg></span>
				<article class="ow-evidence__card ow-evidence__card--review">
					<div class="ow-evidence__card-heading"><span class="ow-evidence__card-icon ow-evidence__card-icon--document" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none"><path d="M11 5h18l9 9v29H11V5Z"/><path d="M29 5v10h9M17 22l2.5 2.5L24 20M27 23h6M17 31h16M17 36h10"/><path d="m28 5 10 9"/></svg></span><span class="ow-evidence__card-divider"></span><h3><?php echo esc_html( $pm['from'] ); ?> <em>→</em> <?php echo esc_html( $pm['to'] ); ?></h3></div>
					<h4><?php echo esc_html( $pm['title'] ); ?></h4>
					<p><?php echo esc_html( isset( $pm['text'] ) ? $pm['text'] : '' ); ?></p>
				</article>
				<span class="ow-evidence__connector ow-evidence__connector--two" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m8 4 8 8-8 8"/></svg></span>
				<article class="ow-evidence__card ow-evidence__card--suite">
					<div class="ow-evidence__card-heading"><span class="ow-evidence__card-icon ow-evidence__card-icon--grid" aria-hidden="true"><svg viewBox="0 0 48 48" fill="none"><rect x="5" y="5" width="16" height="16" rx="1"/><rect x="27" y="5" width="16" height="16" rx="1"/><rect x="5" y="27" width="16" height="16" rx="1"/><rect x="27" y="27" width="16" height="16" rx="1"/></svg></span><span class="ow-evidence__card-divider"></span><h3><?php echo esc_html( $pr['kicker'] ); ?></h3></div>
					<h4><?php echo esc_html( $pr['title'] ); ?></h4>
					<p><?php echo esc_html( isset( $pr['text'] ) ? $pr['text'] : '' ); ?></p>
				</article>
			</div>
		</section>

		<section class="ow-tools" aria-labelledby="ow-tools-title">
			<div class="ow-tools__architecture" aria-hidden="true">
				<span class="ow-tools__arch-glow"></span>
				<?php for ( $arch_line = 1; $arch_line <= 10; $arch_line++ ) : ?>
					<span class="ow-tools__arch-line ow-tools__arch-line--<?php echo esc_attr( (string) $arch_line ); ?>"></span>
				<?php endfor; ?>
			</div>
			<header class="ow-tools__intro">
				<p class="ow-tools__eyebrow">06 – TOOLS ON THE ENGAGEMENT</p>
				<h2 id="ow-tools-title"><?php
				$et = trim( wp_strip_all_tags( $eco_title ) );
				// Highlight last clause after period or last few words.
				if ( preg_match( '/^(.*?)\s+(\S+\s+\S+\.?)$/', $et, $m ) && strlen( $et ) > 24 ) {
					echo esc_html( rtrim( $m[1] ) ) . ' <span>' . esc_html( $m[2] ) . '</span>';
				} else {
					echo esc_html( $et );
				}
				?></h2>
				<p class="ow-tools__description"><?php echo esc_html( $eco_text ); ?></p>
			</header>
			<div class="ow-tools__workflow" aria-label="Tools used throughout the engagement">
				<?php
				$tool_count = count( $tools );
				$arrow_mods = array( 'one', 'two', 'three', 'four', 'five' );
				foreach ( $tools as $gi => $group ) :
					$n          = str_pad( (string) ( $gi + 1 ), 2, '0', STR_PAD_LEFT );
					$panel_slug = sanitize_title( isset( $group['t'] ) ? $group['t'] : 'stage-' . $gi );
					?>
					<article class="ow-tools__panel ow-tools__panel--<?php echo esc_attr( $panel_slug ); ?>">
						<h3><span><?php echo esc_html( $n ); ?> /</span> <?php echo esc_html( strtoupper( isset( $group['t'] ) ? $group['t'] : '' ) ); ?></h3>
						<ul class="ow-tools__tool-list">
							<?php foreach ( ( isset( $group['tools'] ) ? $group['tools'] : array() ) as $tool_item ) : ?>
								<li>
									<?php if ( ! empty( $tool_item['src'] ) ) : ?>
										<span class="ow-tools__brand" aria-hidden="true"><img src="<?php echo esc_url( $tool_item['src'] ); ?>" alt="" loading="lazy" width="28" height="28" /></span>
									<?php else : ?>
										<span class="ow-tools__brand" aria-hidden="true"><b class="flow-bench-own"><?php echo esc_html( isset( $tool_item['mark'] ) ? $tool_item['mark'] : 'tR' ); ?></b></span>
									<?php endif; ?>
									<span class="ow-tools__tool-name"><?php echo esc_html( $tool_item['name'] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</article>
					<?php if ( $gi < $tool_count - 1 ) : ?>
						<span class="ow-tools__flow-arrow ow-tools__flow-arrow--<?php echo esc_attr( $arrow_mods[ min( $gi, count( $arrow_mods ) - 1 ) ] ); ?>" aria-hidden="true"><svg viewBox="0 0 28 28" focusable="false"><path d="M2 4 L10 14 L2 24 M14 4 L22 14 L14 24"/></svg></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php
			if ( isset( $p['extra'] ) ) {
				if ( is_callable( $p['extra'] ) ) {
					call_user_func( $p['extra'] );
				} elseif ( is_string( $p['extra'] ) && '' !== $p['extra'] ) {
					echo wp_kses_post( $p['extra'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
			}
			?>
		</section>

		<section class="ow-engagement" aria-labelledby="ow-engagement-title">
			<div class="ow-engagement__inner">
				<p class="ow-engagement__eyebrow">07 - HOW TO START</p>
				<h1 class="ow-engagement__title" id="ow-engagement-title"><?php
				$eg = trim( wp_strip_all_tags( $engage_title ) );
				$egw = preg_split( '/\s+/', $eg );
				if ( count( $egw ) > 1 ) {
					$elast = array_pop( $egw );
					echo esc_html( implode( ' ', $egw ) ) . ' <span>' . esc_html( $elast ) . '</span>';
				} else {
					echo esc_html( $eg );
				}
				?></h1>
				<div class="ow-engagement__cards">
					<?php foreach ( $engage as $ei => $item ) : ?>
						<article class="ow-engagement-card">
							<div class="ow-engagement-card__top">
								<div class="ow-engagement-card__icon" aria-hidden="true"><?php echo ow_ow_engage_icon_svg( $ei ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
								<span class="ow-engagement-card__divider"></span>
								<p class="ow-engagement-card__stage"><?php echo esc_html( strtoupper( isset( $item['label'] ) ? $item['label'] : '' ) ); ?></p>
							</div>
							<h2><?php echo esc_html( $item['title'] ); ?></h2>
							<p class="ow-engagement-card__description"><?php echo esc_html( $item['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="ow-faq" aria-labelledby="ow-faq-title">
			<div class="ow-faq__layout">
				<div class="ow-faq__intro">
					<p class="ow-faq__eyebrow">08 – QUESTIONS BEFORE YOU BUY</p>
					<h1 class="ow-faq__title" id="ow-faq-title">Common <span>questions</span></h1>
					<div class="ow-faq__art" aria-hidden="true"></div>
				</div>
				<div class="ow-faq__list">
					<?php foreach ( $faq as $index => $item ) : ?>
						<details class="ow-faq-item"<?php echo 0 === $index ? ' open' : ''; ?>>
							<summary>
								<span class="ow-faq-item__question"><?php echo esc_html( $item['q'] ); ?></span>
								<span class="ow-faq-item__toggle" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 14 7-7 7 7"/></svg></span>
							</summary>
							<div class="ow-faq-item__answer"><?php echo esc_html( $item['a'] ); ?></div>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="ow-pilot" aria-labelledby="ow-pilot-title">
			<img class="ow-pilot__architecture" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/optimworks-pilot-week-reference-facade.png' ); ?>" alt="" aria-hidden="true" />
			<div class="ow-pilot__inner">
				<div class="ow-pilot__copy">
					<p class="ow-pilot__eyebrow">09 – <?php echo esc_html( strtoupper( $close_eyebrow ) ); ?></p>
					<h2 class="ow-pilot__title" id="ow-pilot-title"><?php
					$ct = trim( wp_strip_all_tags( $close_title ) );
					if ( preg_match( '/^(.*?)([.!?])$/', $ct, $m ) ) {
						$base = $m[1];
						$punct = $m[2];
						$cw = preg_split( '/\s+/', $base );
						if ( count( $cw ) > 1 ) {
							$clast = array_pop( $cw );
							echo esc_html( implode( ' ', $cw ) ) . ' <span>' . esc_html( $clast ) . $punct . '</span>';
						} else {
							echo esc_html( $ct );
						}
					} else {
						echo esc_html( $ct );
					}
					?></h2>
					<p class="ow-pilot__description"><?php echo esc_html( $close_text ); ?></p>
				</div>
				<div class="ow-pilot__chevrons" aria-hidden="true">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/optimworks-pilot-week-reference-chevrons.png' ); ?>" alt="" />
				</div>
				<div class="ow-pilot__actions">
					<a class="ow-pilot__button" href="<?php echo esc_url( ow_home( $close_href ) ); ?>">
						<span><?php echo esc_html( $close_cta ); ?></span>
						<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 5l7 7-7 7" /></svg>
					</a>
					<a class="ow-pilot__secondary" href="<?php echo esc_url( ow_home( '/contact#form' ) ); ?>"><?php echo esc_html( $close_link ); ?></a>
				</div>
			</div>
		</section>
	</div>
	<?php
	ow_service_frame_end();
}
