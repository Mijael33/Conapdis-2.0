'use strict';
angular.module('webJbApp.usuarioModule')
  .factory('APIInterceptor', function ($q, $rootScope, $location) {
    return {
      /*request: function (config) {
        if(config.url.indexOf("/api/") !== -1){
            isLogged=$localStorage.get('logged');
            if(isLogged){
                 user=$localStorage.getObject('user');
                 config.headers['Authorization'] = 'Basic ' + user.encode;
            }else{
                $location.path('/login');
            }
       }
        return config || $q.when(config);
      },*/

      responseError: function (response) {
        // Unauthorized
        if (response.status == 401) {
          $location.path('/login');
          localStorage.removeItem('satellizer__csrf_token');
          localStorage.removeItem('result_user');
          $rootScope.$broadcast('auth:loginRequired');

        }

        return $q.reject(response);
      }
    };
  });