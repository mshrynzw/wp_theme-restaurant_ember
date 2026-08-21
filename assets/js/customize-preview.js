/**
 * カスタマイザープレビュー: カラーのライブ反映。
 */
( function () {
	'use strict';

	var colorConfig = window.emberColorPreview || null;
	if ( ! colorConfig || ! colorConfig.roles ) {
		return;
	}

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
} )();
