'use strict';

/**
 * Route configuration for the RDash module.
 */
angular.module('webextendmodule').config(['$locationProvider','$routeProvider',
    function($locationProvider,$routeProvider) {

            $locationProvider.hashPrefix('!');
            
            $routeProvider.when('/imprimir:id', {
                templateUrl: 'certificar/imprimir.html',    
        
            }).otherwise({redirectTo: '/'});
    }
]);