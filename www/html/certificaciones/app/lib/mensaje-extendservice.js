/**
* @fileOverview Servicio messageBoxComunService
* @author Juan Blanco
* @version 0.1
*/
'use strict';
angular.module('webextendmodule').service('messageBoxComunService' ,['$mdDialog','$translate',function($mdDialog,$translate){
    /**
    * @function showCallBack
    * @param {string} evento que dispara el alert
    * @param {string} titulo del msgbox
    * @param {string} message del msgbox
    * @param {string} contenedor del msgbox
    * @param {json} titulos de los botones de la ventana de dialogo
    */
   function showCallBack (ev, title, message,container,tipo,messageButton,arialLabel){
        var response;
        switch (tipo){
            case "alert":  
                var alert = $mdDialog.alert()
                    .parent(angular.element(document.querySelector(container)))
                    .clickOutsideToClose(!(messageButton && messageButton.clickOutsideToClose === false))
                    .title(title)
                    .htmlContent(message)
                    .ariaLabel(arialLabel)
                    .ok((messageButton && messageButton.okMessage) ? messageButton.okMessage : 'OK!')
                    .targetEvent(ev);
                return $mdDialog.show(alert).then(function () {
                    return {result:true};
                });
                break;
            case "confirm":  
                var confirm = $mdDialog.confirm()
                    .title(title)
                    .htmlContent(message)
                    .ariaLabel(arialLabel)
                    .targetEvent(ev)
                    .ok(messageButton.okMessage)
                    .cancel(messageButton.cancelMessage);
                  
                response =$mdDialog.show(confirm).then(function() {   
                   return {result:true};
                }, function() {
                   return {result:false};
                });   
                break;    
        }
        return response;
    }
    /**
    * @function showAlert
    * @param {string} evento que dispara el alert
    * @param {string} titulo del msgbox
    * @param {string} message del msgbox
    * @param {string} contenedor del msgbox
    * @param {json} titulos de los botones de la ventana de dialogo
    */
    this.showDialog = function (ev, title, message,container,tipo,messageButton,arialLabel) {
        var respuesta = $translate(message).then(function(value){
           return showCallBack(ev, title, value,container,tipo,messageButton,arialLabel);
        },function(){
           return showCallBack(ev, title,message,container,tipo,messageButton,arialLabel);
        });
        return respuesta;
    }
}]);
