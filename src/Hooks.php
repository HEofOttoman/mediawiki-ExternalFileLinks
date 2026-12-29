<?php
/**
 * @license GPL-2.0-or-later
 *
 * @file
 */

namespace MediaWiki\Extension\ExternalFileLinks;

use MediaWiki\Hook\BeforePageDisplayHook;
use MediaWiki\Hook\InternalParseBeforeLinksHook;
// use MediaWiki\Hook\InternalParse; or something
use MediaWiki\Html\Html;

// with https://www.mediawiki.org/wiki/Manual:Hooks/ParserBeforeInternalParse or https://www.mediawiki.org/wiki/Manual:Hooks/InternalParseBeforeLinks

class Hooks implements BeforePageDisplayHook, InternalParseBeforeLinksHook {

	/** @inheritDoc */
	public function onBeforePageDisplay( $out, $skin ): void {
		$config = $out->getConfig();
		if ( $config->get( 'BoilerPlateVandalizeEachPage' ) ) {
			$out->addModules( 'oojs-ui-core' );
			$out->addHTML( Html::element( 'p', [], 'BoilerPlate was here' ) );
		}
	}
// }
// class Hooks implements ExternalFileSyntaxHooks {
	public function onInternalParseBeforeLinks( $parser, &$text, $stripState ) {
	// public static function onParserBeforeInternalParse( Parser $parser, &$text, StripState $stripState ) {
		// Match [[File:http(s)://...]] or [[Image:http(s)://...]]
		$pattern = '/\[\[(?:File|Image):(https?:\/\/[^|\]]+)((?:\|[^\]]*)?)\]\]/i';

		$text = preg_replace_callback( $pattern, static function ( $matches ) use ( $parser ) {
			$url = $matches[1];
			$rawParams = isset( $matches[2] ) ? ltrim( $matches[2], '|' ) : '';
			$parts = $rawParams !== '' ? explode( '|', $rawParams ) : [];

			$width = null;
			$height = null;
			$align = null;
			$isThumb = false;
			$alt = '';
			$caption = '';

			foreach ( $parts as $part ) {
				$trimmed = trim( $part );
				$lower = strtolower( $trimmed );

				if ( in_array( $lower, [ 'thumb', 'thumbnail', 'frame', 'framed' ], true ) ) {
					$isThumb = true;
				} elseif ( in_array( $lower, [ 'left', 'right', 'center', 'none' ], true ) ) {
					$align = $lower;
				} elseif ( str_starts_with( $lower, 'alt=' ) ) {
					$alt = substr( $trimmed, 4 );
				} elseif ( preg_match( '/^(\d+)(?:x(\d+))?px$/i', $trimmed, $dim ) ) {
					$width = $dim[1];
					if ( !empty( $dim[2] ) ) {
						$height = $dim[2];
					}
				} elseif ( $trimmed !== '' ) {
					// Treat the last unrecognized pipe segment as the caption
					$caption = $trimmed;
				}
			}

			$imgAttribs = [
				'src' => $url,
				'alt' => $alt !== '' ? $alt : $caption,
				'class' => 'mw-file-element',
			];
			if ( $width !== null ) {
				$imgAttribs['width'] = $width;
			}
			if ( $height !== null ) {
				$imgAttribs['height'] = $height;
			}

			$imgHtml = Html::element( 'img', $imgAttribs );

			// If thumb/frame or alignment is specified, wrap in MediaWiki's <figure> structure
			if ( $isThumb || $align !== null ) {
				$figureClasses = [];
				if ( $isThumb ) {
					$figureClasses[] = 'mw-default-size';
				}
				if ( $align === 'right' ) {
					$figureClasses[] = 'mw-halign-right';
				} elseif ( $align === 'left' ) {
					$figureClasses[] = 'mw-halign-left';
				} elseif ( $align === 'center' ) {
					$figureClasses[] = 'mw-halign-center';
				}

				$figCaption = $caption !== ''
					? Html::rawElement( 'figcaption', [], htmlspecialchars( $caption ) )
					: '';

				$html = Html::rawElement(
					'figure',
					[ 'class' => implode( ' ', $figureClasses ), 'typeof' => $isThumb ? 'mw:File/Thumb' : 'mw:File' ],
					$imgHtml . $figCaption
				);
			} else {
				$html = $imgHtml;
			}

			// Insert via parser strip item so MediaWiki's sanitizer doesn't strip <img>
			return $parser->insertStripItem( $html );
		}, $text );
	}
}

