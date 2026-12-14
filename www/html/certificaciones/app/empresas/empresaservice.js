

'use strict';

angular.module('webJbApp.empresaModule')
    .service('empresaCrudService', ['$http', 'config', '$q', function ($http, config, $q) {


        this.cargarEstados = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getEstadoByPais(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        this.cargarMunicipios = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getMunicipioByEstado(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        this.cargarParroquias = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getParroquiaByMunicipio(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };



        this.cargarSectores = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getSectorBySector(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        this.getEmpresas = function (token) {
            var urlBase = config.host + '/busines/get_empresas';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            }).catch(function (err) {
                defered.reject(err);
            });
        };

        this.getEmpresasPaginate = function (newPage, pageSize) {
            var urlBase = config.host + '/busines/get_empresas' + '?page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            }).catch(function (err) {
                defered.reject(err);
            });
        };


        this.postActivarEmpresa = function (token, data) {
            var urlBase = config.host + '/busines/activar_empresa';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDesActivarEmpresa = function (token, data) {
            var urlBase = config.host + '/busines/desactivar_empresa';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postCeseEmpresa = function (token, data) {
            var urlBase = config.host + '/busines/cese_empresa';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataInformacionBasica = function (token, data) {
            var urlBase = config.host + '/busines/store_step1';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataInformacionBasica = function (token, data) {
            var urlBase = config.host + '/busines/update_busine';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getEmpresaByRif = function (rif) {
            var urlBase = config.host + '/busines/validate_rif/' + rif;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    console.log("al retornar la respuesta")
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataUser = function (token, data) {
            var urlBase = config.host + '/busines/store_step2';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.putDataDireccion = function (token, data) {
            var urlBase = config.host + '/busines/store_step3';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataRepresentante = function (token, data) {
            var urlBase = config.host + '/busines/store_step4';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataAccesibilidad = function (token, data) {
            var urlBase = config.host + '/busines/store_step5';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataOtros = function (token, data) {
            var urlBase = config.host + '/busines/store_step6';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getDataInformacionBasicaById = function (token, id) {
            var urlBase = config.host + '/busines/informacionbasica/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    console.log("al retornar la respuesta", wrapped);
                    return wrapped;
                }
            });
        };

        this.deleteEmpresa = function (id, token) {
            var urlBase = config.host + '/busines/' + id + '/eliminar';
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getEmpresaBySearch = function (token, search, newPage, pageSize) {
            var urlBase = config.host + '/busines/search?search=' + encodeURIComponent(search) + '&page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };



        // Obtener documentos requeridos para una empresa específica
        this.getDocumentosRequeridos = function (busine_id) {
            var urlBase = config.host + '/documentos-requeridos/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.documents;
                }
            });
        };

        // Aprobar documento requerido
        // document_id aquí es el document_bussine_id
        this.aprobarDocumento = function (document_id) {
            var urlBase = config.host + '/document-bussines/' + document_id + '/approve';
            return $http.post(urlBase, {}, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        // Rechazar/Denegar documento requerido con motivo
        // document_id aquí es el document_bussine_id
        this.denegarDocumento = function (document_id, motivo) {
            var urlBase = config.host + '/document-bussines/' + document_id + '/reject';
            return $http.post(urlBase, { reason: motivo }, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        // Obtener mantenimiento y reparación para una empresa específica
        this.getMantenimientoReparacion = function (busine_id) {
            var urlBase = config.host + '/get-workshops-technical-help/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

        // Obtener ortesis y prótesis para una empresa específica
        this.getOrtesisProtesis = function (busine_id) {
            var urlBase = config.host + '/get-ortesis-protesis/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

        // Obtener laboratorios de ortesis para una empresa específica
        this.getOrtesisLaboratories = function (busine_id) {
            var urlBase = config.host + '/get-ortesis-laboratories/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

        // Obtener intérpretes para una empresa específica
        this.getInterpretes = function (busine_id) {
            var urlBase = config.host + '/get-lsv-interpreter/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

        // Obtener certificados para una empresa específica
        this.getCertificados = function (busine_id) {
            var urlBase = config.host + '/certificados/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

        // Obtener centro educativo para una empresa específica
        this.getCentroEducativo = function (busine_id) {
            var urlBase = config.host + '/get-children-with-disabilities/' + busine_id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped.data;
                }
            });
        };

    }]);



