/**
* @fileOverview Servicio messageBoxComunService
* @author Juan Blanco
* @version 0.1
*/
'use strict';
angular.module('webextendmodule').service('broadCastComunService' ,['$rootScope',function($rootScope){
        var msgBus = {};
        msgBus.emitMsg = function(msg,data) {
            $rootScope.$emit(msg,data);
        };
        msgBus.onMsg = function(msg, scope,  func) {
            console.log(func);
            var unbind = $rootScope.$on(msg, func);
            scope.$on('$destroy', unbind);
        };
        return msgBus;
}]);
