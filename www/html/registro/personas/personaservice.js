'use strict';

angular.module('webJbApp.personaModule')
    .service('personaCrudService', ['$http', 'config', '$q', function ($http, config, $q) {

        this.getRolesAll = function (token) {
            var urlBase = config.host + '/roles/list';
            return $http.get(urlBase);
        };


        this.postDataInformacionBasica = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getModuloBySearch = function (token, search) {
            var urlBase = config.host + '/admodulos/search/' + search;
            return $http.get(urlBase, {
                transformResponse: function (data) {

                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.verSiNoesCalificado = function (id, token) {
            var urlBase = config.host + '/personadiscapacidad/versinocalifica/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };


        /* this.getPersonasBySearch = function (token, search) {
            var urlBase = config.host + '/personadiscapacidad/search/' + search;
            return $http.get(urlBase, {
                transformResponse: function (data) {

                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        }; */

        this.getPersonasBySearch  = function (token, search, newPage, pageSize) {
            var urlBase = config.host + '/personadiscapacidad/search?search=' + encodeURIComponent(search) + '&page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase, {
                transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getPersonasPaginate = function (newPage, pageSize) {
            var urlBase =  config.host+'/personadiscapacidad' + '?page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase,{transformResponse: function(data) {    
                    var wrapped = angular.fromJson(data);
                    return wrapped;           
            }}).catch(function(err){
                defered.reject(err);
            }); 
        };


        this.getModuloById = function (token, id) {
            var urlBase = config.host + '/admodulos/byid/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {

                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.getModuloPadre = function (token) {
            var urlBase = config.host + '/admodulos/padre';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.getPersonas = function (token) {
            var urlBase = config.host + '/personadiscapacidad';
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };

        this.getJgh = function (cedula, token) {
            var urlBase = config.host + '/personadiscapacidad/buscarenjosegregorio/' + cedula;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };


        this.getJghSoloNumero = function (id, token) {
            var urlBase = config.host + '/personadiscapacidad/buscarenjosegregoriosolonumero/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });

        };




        this.putDataInformacionBasica = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/update';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDatosCaracteristicas = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/datosycaracteristicas';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataDireccion = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/direccion';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.putDataRepresentante = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/representante';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.putDataDiscapacidades = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/discapacidades';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getDiscapacidadesByIdPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/discapacidadesbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getCapacidadesByIdPersonal = function (token, idpersona) {
            var urlBase = config.host + '/personadiscapacidad/capacidadesbyidpersona/' + idpersona;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getDataInformacionBasicaById = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/informacionbasica/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.deletePersona = function (id) {
            var urlBase = config.host + '/personadiscapacidad/' + id;
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.deleteDiscapacidad = function (id, iddiscapacidad, token) {
            var urlBase = config.host + '/personadiscapacidad/discapacidad/' + id + '/iddiscapacidad/' + iddiscapacidad;
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataActividadLimitada = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/actividadeslimitadas';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getActividadesLimitadasByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/actividadeslimitadasbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };



        this.getAyudaTecnicaQueRequiereByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/ayudatecnicaquerequierebypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getAyudaTecnicaByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/ayudatecnicabypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getAsistenciaAnimalByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/asistenciaanimalbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getEnfermedadesByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/enfermedadesbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getAlergiasByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/alergiasbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getTipoViaByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/tipoviabypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getTiposCentroSaludByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/tipocentrosaludbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getTipoServicioByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/tiposerviciobypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getProcedenciaAguaByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/procedenciaaguabypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getProcedenciaElectricidadByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/procedenciaelectricidadbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getTipoResiduosByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/tiporesiduosbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getBeneficioByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/beneficiosbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getTerapiasByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/terapiabypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getTerapiasQueNecesitaByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/terapiaquenecesitabypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.getMedicamentosByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/medicamentosbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };



        /*this.deleteActividadesLimitadasByPersona = function (id,idactividades,token) {
            var urlBase =  config.host+'/personadiscapacidad/actividadeslimitadasbypersona'+token+'&id='+id+'&idactividades='+idactividades;
            return $http.delete(urlBase,{transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
            }});
        };*/



        this.getMisionesByPersona = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/misionesbypersona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.putDataAtencionMedica = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/atencionmedica';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.putDataParticipacion = function (token, data) {
            var urlBase = config.host + '/personadiscapacidad/participacion';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.postDataDatosLaborales = function (token, data) {
            var urlBase = config.host + '/datoslaborales/register';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataDatosEducativos = function (token, data) {
            var urlBase = config.host + '/datoslaborales/dataeducativos';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataCapacitacionLaboral = function (token, data) {
            var urlBase = config.host + '/datoslaborales/capacidades';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.postDataExperienciaLaboral = function (token, data) {
            var urlBase = config.host + '/datoslaborales/experiencialaboral';
            return $http.post(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };


        this.putDataGrupoFamiliar = function (token, data) {
            var urlBase = config.host + '/datoslaborales/grupofamiliar';
            return $http.put(urlBase, data, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };



        this.getDataLaboral = function (token, id) {
            var urlBase = config.host + '/personadiscapacidad/datoslaborales/persona/' + id;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getDataLaboralCompetencias = function (token, idlaboral) {
            var urlBase = config.host + '/datoslaborales/competencias/' + idlaboral;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
        this.getDataLaboralCompetenciasCertificar = function (token, idlaboral) {
            var urlBase = config.host + '/datoslaborales/competencias/certificar/' + idlaboral;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getDataExperienciaLaboral = function (token, idlaboral) {
            var urlBase = config.host + '/datoslaborales/experiencialaboral/' + idlaboral;
            return $http.get(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.deleteExperienciaLaboral = function (idexperiencia, token) {
            var urlBase = config.host + '/datoslaborales/experiencialaboral/' + idexperiencia;
            return $http.delete(urlBase, {
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        


        /*        this.deleteData = function (id,role,token) {
                    var urlBase =  config.host+'/admodulos/role'+token+'&id='+id+'&role='+role;
                    return $http.delete(urlBase,{transformResponse: function(data) {
                            var wrapped = angular.fromJson(data);
                            return wrapped;
                    }});
                };
                
                this.deleteModulo = function (id,token) {
                    var urlBase =  config.host+'/admodulos/delete'+token+'&id='+id;
                    return $http.delete(urlBase,{transformResponse: function(data) {
                            var wrapped = angular.fromJson(data);
                            return wrapped;
                    }});
                };*/


        this.cargarDiscapacidadGeneral = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getDiscapacidadGeneralByCapacidadGlobalId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };


        this.cargarCausa = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getDiscapacidadGeneralByCapacidadGlobalId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };


        this.cargarDiscapacidadEspecifica = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getDiscapacidadEspecificaByCapacidadGeneralId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        this.cargarAfectacion = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getAfectacionByCapacidadGeneralId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        this.cargarCausaEspecifica = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getCausaEspecificaByCaudaId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };

        /*this.cargarCondicion=function(id,catalogoService,token){
                var defered = $q.defer();
                var promise = defered.promise;
                catalogoService.getCondicionByAfectacionId(id,token).then(function(response){
                     defered.resolve(response.data);
                }).catch(function(err) {
                    defered.reject(err);
                });
                return promise;        
        };*/

        this.cargarLocalizacion = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            catalogoService.getLocalizacionByDiscapacidadGeneralId(id, token).then(function (response) {
                defered.resolve(response.data);
            }).catch(function (err) {
                defered.reject(err);
            });
            return promise;
        };



        this.cargarEstados = function (id, catalogoService, token) {
            var defered = $q.defer();
            var promise = defered.promise;
            if (id) {
                catalogoService.getEstadoByPais(id, token).then(function (response) {
                    if (!response.data.error) {
                        defered.resolve(response.data);
                    }
                }).catch(function (err) {
                    defered.reject(err);
                });
            }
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


        this.getPersonaByCedula = function (cedula, tipocedula, token) {
            var urlBase = config.host + '/personadiscapacidad/personadiscapacidadbycedula/' + cedula + '/tipocedula/' + tipocedula;
            return $http.get(urlBase, {
                headers: { 'Authorization': 'Bearer ' + token },
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.getCertificacionByBasicosIdCedula = function (cedula, idempresa, token) {
            var urlBase = config.host + '/personadiscapacidad/certificacionbybasicosidcedula/' + cedula + '/idempresa/' + idempresa;
            return $http.get(urlBase, {
                headers: { 'Authorization': 'Bearer ' + token },
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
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


        this.deleteCapacidad = function (idcapacidad, token) {
            var urlBase = config.host + '/personadiscapacidad/capacidades/' + idcapacidad;
            return $http.delete(urlBase, {
                headers: { 'Authorization': 'Bearer ' + token },
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };



        this.getPersonaByEmail = function (token, email) {
            var urlBase = config.host + '/personadiscapacidad/byemail/' + email;
            return $http.get(urlBase, {
                headers: { 'Authorization': 'Bearer ' + token }
            });
        };


        this.postDocumentosPcd = function (token, formData) {
            var urlBase = config.host + '/personadiscapacidad/documentos';
            return $http.post(urlBase, formData, {
                transformRequest: angular.identity,
                headers: { 
                    'Content-Type': undefined,
                    'Authorization': 'Bearer ' + token
                }
            });
        };

        this.getDocumentosPcd = function (token, personaId) {
            var urlBase = config.host + '/personadiscapacidad/documentos/' + personaId;
            return $http.get(urlBase, {
                headers: { 'Authorization': 'Bearer ' + token },
                transformResponse: function (data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };

        this.downloadDocumentoPcd = function (token, documentoId) {
            var urlBase = config.host + '/personadiscapacidad/documentos/download/' + documentoId;
            return urlBase;
        };



    }]);

