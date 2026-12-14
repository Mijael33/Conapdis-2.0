'use strict';
angular.module('webJbApp').constant('config', {
    host: '201.249.209.237/pwsbackend/web/app.php',
    //host: 'pwsbackend',
    host1: '201.249.209.237/pwsbackend/web/bundles/pwsbackend',
    //host1: 'pwsbackend',
    //host: 'localhost/pwsbackend/web/app_dev.php',
    host1: '201.249.209.237/pwsbackend/web/bundles/pwsbackend',
    //host1: 'localhots/pwsbackend/web/app_dev.php',
    enviroment:'',
    ipbackend:'http://201.249.209.237',
    //ipbackend:'http://localhost',
    moduloUrlUploadSeguridad : '/pwsbackend/seguridad/image',
}).config(
    ['$routeProvider','$authProvider','config','$translateProvider','$httpProvider','$mdDateLocaleProvider',function($routeProvider,$authProvider,config,$translateProvider,$httpProvider,$mdDateLocaleProvider) {
        $translateProvider.translations('es', {
          'Bad credentials': 'Datos de Autenticación Invalidos'
        });
        $mdDateLocaleProvider.formatDate = function(date) { return date ? moment(date).format('DD/MM/YYYY') : null; }; $mdDateLocaleProvider.parseDate = function(dateString) { var m = moment(dateString, 'DD/MM/YYYY', true); return m.isValid() ? m.toDate() : new Date(NaN); };
         
        /*$mdDateLocaleProvider.formatDate = function(date) {
            if(angular.isDate(date)){
                return moment(date).format('DD/MM/YYYY');
            }
            return '';
        };*/
        $translateProvider.preferredLanguage('es');
        $authProvider.loginUrl = "http://"+config.host+config.enviroment+"/login";
        $authProvider.signupUrl = "http://api.com/auth/signup";
        $authProvider.tokenName = "_csrf_token";
        $httpProvider.interceptors.push('APIInterceptor');
       $translateProvider.preferredLanguage('es');
    }
    //Prueba 2
]).run(
        ['$rootScope','i18nService','$mdDateLocale','$filter',function($rootScope,i18nService,$mdDateLocale,$filter) {
            i18nService.setCurrentLang('es');
        }             
]);
