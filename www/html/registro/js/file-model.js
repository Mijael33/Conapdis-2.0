angular.module('webJbApp.ongModule')
.directive('fileModel', ['$parse', function ($parse) {
    console.log('dentro de la directiva')
    return {
        restrict: 'A',
        link: function(scope, element, attrs) {
            var model = $parse(attrs.fileModel);
            element.bind('change', function(){
                scope.$apply(function(){
                    model.assign(scope, element[0].files[0]);
                });
            });
        }
    };
}]);