'use strict';

angular.module('webJbApp.unidadRegistroModule', [
  'ngRoute',
  'ngMaterial',
  'ngAnimate',
  'ngAria',
  'ui.grid',
  'ui.grid.pagination',
  'ui.grid.selection',
  // 'webcam',
  'base64'
])

.config(['$routeProvider', function($routeProvider) {
  $routeProvider.when('/catalogo/unidad-registro', {
    templateUrl: 'app/catalogo/unidadRegistro.html',
    controller: 'unidadRegistroCtrl'
  });
}]).run(function () {
});


