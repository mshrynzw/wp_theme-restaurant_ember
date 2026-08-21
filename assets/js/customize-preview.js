/**
 * カスタマイザープレビュー: カラー / 煙パラメータのライブ反映。
 */
( function () {
	'use strict';

	var colorConfig = window.emberColorPreview || null;
	if ( colorConfig && colorConfig.roles ) {
		Object.keys( colorConfig.roles ).forEach( function ( role ) {
			var meta = colorConfig.roles[ role ];
			wp.customize( meta.setting, function ( setting ) {
				setting.bind( function ( value ) {
					var hex = value || meta.default;
					( meta.css || [] ).forEach( function ( cssVar ) {
						document.documentElement.style.setProperty( cssVar, hex );
					} );
				} );
			} );
		} );
	}

	function applySmokeParams( partial ) {
		if ( window.__emberSmoke && typeof window.__emberSmoke.setParams === 'function' ) {
			window.__emberSmoke.setParams( partial );
			return;
		}
		window.emberThemeColors = Object.assign( {}, window.emberThemeColors || {}, partial );
	}

	if ( colorConfig && colorConfig.smokeParams ) {
		Object.keys( colorConfig.smokeParams ).forEach( function ( key ) {
			var meta = colorConfig.smokeParams[ key ];
			wp.customize( meta.setting, function ( setting ) {
				setting.bind( function ( value ) {
					var payload = {};
					payload[ key ] = value;
					applySmokeParams( payload );
				} );
			} );
		} );
	}
} )();
