'use strict';

angular.module('webJbApp.ongModule', ['ngRoute', 'ngMaterial', 'ui.grid', 'ngAnimate', 'ngAria', 'ui.grid.pagination', 'ui.grid.selection'])
.config(['$routeProvider', function($routeProvider) {
    $routeProvider
        .when('/ong', {
            templateUrl: '/ong/ongindex.html',
            controller: 'ongCtrl'
        })
        .when('/ong/editar:id', {
            templateUrl: 'ong/ongver.html',
            controller: 'ongVerCtrl'
        });
}]);