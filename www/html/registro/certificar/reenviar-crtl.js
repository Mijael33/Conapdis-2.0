'use strict';

angular.module('webJbApp.reenviarModule').controller('reenviarCtrl',['$timeout','$auth','$location','$rootScope','$scope','$cookieStore','$filter','messageBoxComunService','certificarCrudService',function($timeout,$auth,$location,$rootScope,$scope,$cookieStore,$filter,messageBoxComunService,certificarCrudService){
	$scope.modelo={};
	 $scope.showOverlay = false;
	$scope.botonSuccesVisible = true;
	$scope.reenviar = function(){
		if ($scope.reenviarBloqueado) {
			ErrorSend('Debe esperar 3 minutos antes de reenviar el correo nuevamente.');
			return;
		}
		 $scope.showOverlay = true;
		$scope.botonSuccesVisible = false;
		certificarCrudService.postDataReenviar($auth.getToken(),$scope.modelo).then(function(response){
			var msg = response && response.data ? response.data : response;
			if (Array.isArray(msg) && msg.length > 0 && msg[0].mensaje && msg[0].mensaje.msg) {
				SuccesSend(msg[0].mensaje.msg);
			} else {
				SuccesSend(JSON.stringify(msg));
			}
			$scope.reenviarBloqueado = true;
			$timeout(function(){
				$scope.reenviarBloqueado = false;
				$scope.botonSuccesVisible = true;
			}, 180000); // 3 minutos
		}, function(data) {
			var error = data && data.data ? data.data : data;
			if (Array.isArray(error) && error.length > 0 && error[0].mensaje && error[0].mensaje.msg) {
				ErrorSend(error[0].mensaje.msg);
			} else {
				ErrorSend(JSON.stringify(error));
			}
			$scope.botonSuccesVisible = true;
		}).finally(function(){
			$scope.showOverlay = false;
		});
	}
	function SuccesSend(msg){
		messageBoxComunService.showDialog(null, null, msg, null, 'alert');
		$scope.botonSuccesVisible = false;
	}

	function ErrorSend(msg){
		messageBoxComunService.showDialog(null, null, msg, null, 'alert');
	}

	   
}]);
