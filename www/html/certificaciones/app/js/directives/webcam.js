'use strict';
/* Simple wrapper directive for WebcamJS global */
angular.module('webJbApp').directive('webcamCapture', function() {
  return {
    restrict: 'E',
    scope: {
      onCapture: '&',     // callback when snapshot taken
      onError: '&?',      // optional error callback
      width: '@?',
      height: '@?',
      imageFormat: '@?',  // jpeg|png
      quality: '@?'       // only jpeg
    },
    template: '<div class="webcam-container"><div class="live" ></div><canvas class="hidden" style="display:none"></canvas><button type="button" class="btn btn-default btn-xs" ng-click="snap()">Foto</button></div>',
    link: function(scope, element) {
      if(!window.Webcam){
        if(scope.onError){ scope.onError({err: 'WebcamJS no cargado'}); }
        return;
      }
      var liveEl = element[0].querySelector('.live');
      var settings = {
        width: parseInt(scope.width || 320, 10),
        height: parseInt(scope.height || 240, 10),
        image_format: scope.imageFormat || 'jpeg',
        jpeg_quality: parseInt(scope.quality || 90, 10)
      };
      try {
        Webcam.set(settings);
        Webcam.attach(liveEl);
      } catch(e){
        if(scope.onError){ scope.onError({err: e}); }
      }
      scope.snap = function(){
        Webcam.snap(function(dataUri){
          if(scope.onCapture){ scope.onCapture({data: dataUri}); }
        });
      };
      scope.$on('$destroy', function(){
        try { Webcam.reset(); } catch(e){}
      });
    }
  };
});
