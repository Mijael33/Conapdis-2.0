'use strict';

angular.module('webJbApp.reenviarModule').controller('reenviarCtrl',['$timeout','$auth','$location','$rootScope','$scope','$cookieStore','$filter','messageBoxComunService','certificarCrudService',function($timeout,$auth,$location,$rootScope,$scope,$cookieStore,$filter,messageBoxComunService,certificarCrudService){
        $scope.modelo={};    
	    $scope.reenviar= function(){
			certificarCrudService.postDataReenviar($auth.getToken(),$scope.modelo).then(function(response){
	            var msg= angular.fromJson(response); 
	            SuccesSend(msg.data);
	        }, function(data) {
	       
	            var error= angular.fromJson(data); 
	            ErrorSend(error.data);
	        });             
   		} 
	    function SuccesSend(result){
	            messageBoxComunService.showDialog(null, null,result,null,'alert');
	            $scope.botonSuccesVisible=false;
	    }

	    function ErrorSend(error){
	            var cadenaMensaje="<ul class='list-group'>"
	            cadenaMensaje+="</ul>"
	            messageBoxComunService.showDialog(null, null,error,null,'alert');        
	    }

       
}]);
