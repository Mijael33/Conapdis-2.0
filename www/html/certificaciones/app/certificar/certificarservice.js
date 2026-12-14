'use strict';

angular.module('webJbApp.certificarModule')
        .service('certificarCrudService', ['$http', 'config', '$q', function ($http, config, $q, personaCrudService) {

                this.getPersonasForAutocomplete = function (token, $search) {
                        var urlBase = config.host + '/personadiscapacidad/autocomplete/' + $search;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });

                };

                this.postDataReenviar = function (token, data) {
                        var urlBase = config.host + '/certificar/reenviar'
                        return $http.post(urlBase, data, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };



                this.putDataCerticar = function (token, data) {
                        var urlBase = config.host + '/certificar/update';
                        return $http.put(urlBase, data, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };

                this.postDataCerticar = function (token, data) {
                        var urlBase = config.host + '/certificar/register';
                        return $http.post(urlBase, data, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };


                this.getDiscapacidadesLimitByIdPersona = function (token, id) {
                        var urlBase = config.host + '/certificar/capacidadeslimitbyidpersona/' + id;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };

                this.getDiscapacidadesLimitByIdPersonaSinAuten = function (id) {
                        var urlBase = config.host + '/certificar/capacidadeslimitbyidpersona/sinautenticar/' + id;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };


                this.getCertificadoByIdPersona = function (token, id) {
                        var urlBase = config.host + '/certificar/personas/certificados/' + id;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };

                this.getCertificadoByIdCertificado = function (token, id) {
                        var urlBase = config.host + '/certificar/personas/byidcertificado/' + id;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };


                this.getCertificadoByIdCertificadoSinAuthenticar = function (id) {
                        var urlBase = config.host + '/certificar/personas/sinautenticar/byidcertificado/' + id;
              
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };


                this.getCertificadoByQrCode = function (token, qrCode) {
                        // Backend expects the QR code as a path param under /certificar/personas/certificados/byqr/{qr}
                        var urlBase = config.host + '/certificar/personas/certificados/byqr/' + encodeURIComponent(qrCode);
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };




                this.getCerfificados = function (token, page, pageSize) {
                        page = page || 1;
                        pageSize = pageSize || 100;
                        var urlBase = config.host + '/certificar/personas/listados?page=' + page + '&pageSize=' + pageSize;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };


                this.getCerfificadosBySearh = function (token, search) {
                        var urlBase = config.host + '/certificar/personas/search/' + search;
                        return $http.get(urlBase, {
                                transformResponse: function (data) {
                                        var wrapped = angular.fromJson(data);
                                        return wrapped;
                                }
                        });
                };

                this.downloadPdf = function (token, id) {
                    if (!id) {
                        
                        return $q.reject(new Error('ID de certificado no proporcionado'));
                    }
                    
                    
                    var urlBase = config.host + '/api/v1/certificar/download-pdf/' + id;
                    
                    return $http({
                        method: 'GET',
                        url: urlBase,
                        responseType: 'arraybuffer',
                        withCredentials: true,
                        headers: {
                            'Authorization': 'Bearer ' + token,
                            'Accept': 'application/pdf',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).then(function(response) {
                        
                        if (!response.data || response.data.byteLength === 0) {
                            
                            return $q.reject(new Error('La respuesta del servidor está vacía'));
                        }
                        return response;
                    }).catch(function(error) {
                        
                        return $q.reject(error);
                    });
                };





        }]);

