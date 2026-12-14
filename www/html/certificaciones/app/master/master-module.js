'use strict';
angular.module('webJbApp', ['ui.bootstrap','ngRoute','satellizer','pascalprecht.translate','ngFileUpload',
                            'ngCookies','ngSanitize','webJbApp.loginModule','webJbApp.aplicacionesModule',
                            'webJbApp.usuarioModule','webJbApp.moduloModule','webJbApp.roleModule','webJbApp.personaModule',
                            'webJbApp.certificarModule','base64','webJbApp.empresaModule','webJbApp.vincularModule',
                            'webJbApp.declaracionModule','webJbApp.catalogoModule','webJbApp.discapacidadGeneralModule'
                            ,'webJbApp.discapacidadEspecificaModule','webJbApp.afectacionModule','webJbApp.condicionModule',
                            'webJbApp.localizacionModule','ngMask','webJbApp.estadoModule','webJbApp.municipioModule','webJbApp.jornadaModule',
                            'webJbApp.parroquiaModule','webJbApp.especialidadModule',
                            'webJbApp.sectorModule','webJbApp.unidadRegistroModule','vtex.ngCurrencyMask',/*'chart.js',*/'webJbApp.dashboardModule','webJbApp.medicoModule','webJbApp.causaEspecificaModule',
                            'webJbApp.personaReporte','webJbApp.imprimirModule','webJbApp.reenviarModule','ui.select','selectize',
                            'webJbApp.reimpresionModule','webJbApp.seguimientoModule','webJbApp.personaReportePd','webJbApp.empresaReporte','webJbApp.ongModule'])
	.config(['$authProvider', 'config', function ($authProvider, config) {
		// Satellizer defaults to POST /auth/login relative to the current host.
		// Our API exposes login at /api/v1/login (Laravel).
		$authProvider.loginUrl = (config && config.host ? (config.host + '/login') : '/api/v1/login');
	}]);
