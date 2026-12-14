/**
 * Extend Controller
 */
'use strict';
angular.module('webextendmodule')
    .controller('ExtendCtrl', ['$auth','$scope', '$cookieStore','$rootScope','$location', ExtendCtrl]).run(function ($rootScope, $location) {

    var history = [];

    $rootScope.$on('$routeChangeSuccess', function() {
        history.push($location.$$path);
    });



});;

function ExtendCtrl($auth,$scope, $cookieStore,$rootScope,$location) {
    /**
     * Sidebar Toggle & Cookie Control
     */

    var mobileView = 992;
    $rootScope.volver=false;
    $scope.getWidth = function() {
        return window.innerWidth;
    };

    $scope.$watch($scope.getWidth, function(newValue, oldValue) {
        if (newValue >= mobileView) {
            if (angular.isDefined($cookieStore.get('toggle'))) {
                $scope.toggle = ! $cookieStore.get('toggle') ? false : true;
            } else {
                $scope.toggle = true;
            }
        } else {
            $scope.toggle = false;
        }

    });

    $scope.toggleSidebar = function() {
        $scope.toggle = !$scope.toggle;
        $cookieStore.put('toggle', $scope.toggle);
    };

    window.onresize = function() {
        $scope.$apply();
    };
    
     
    
}