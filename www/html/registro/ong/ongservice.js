'use strict';

angular.module('webJbApp.ongModule')
.service('ongCrudService', ['$http', 'config', function($http, config) {
    this.getAll = function (page, pageSize) {
        var urlBase = config.host + '/ong?page=' + page + '&per_page=' + pageSize;
        return $http.get(urlBase, {
            transformResponse: function (data) {
                var wrapped = angular.fromJson(data);
                return wrapped;
            }
        });
    };

     this.getOngBySearch  = function (token, search, newPage, pageSize) {
            var urlBase = config.host + '/ong/search?search=' + encodeURIComponent(search) + '&page=' + newPage + '&per_page=' + pageSize;
            return $http.get(urlBase, {
                transformResponse: function(data) {
                    var wrapped = angular.fromJson(data);
                    return wrapped;
                }
            });
        };
    /* this.getAll = function(page, pageSize) {
        return $http.get(config.host + '/ong?page=' + page + '&per_page=' + pageSize);
    }; */
    this.getById = function(id) {
        return $http.get(config.host + '/ong/' + id);
    };
    this.create = function(data) {
        return $http.post(config.host + '/ong', data);
    };
    this.update = function(id, data) {
        return $http.put(config.host + '/ong/' + id, data);
    };
    this.updateOng = function(token, id, data) {
        return $http.put(config.host + '/ong/' + id, data, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
    };

    this.updateResponsable = function(token, id, data) {
        return $http.put(config.host + '/ong/' + id + '/responsable', data, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
    };

    this.storeBeneficiary = function(token, id, data) {
        return $http.post(config.host + '/ong/' + id + '/beneficiary', data, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
    };

    this.delete = function(id) {
        return $http.delete(config.host + '/ong/' + id);
    };

    this.updateBeneficiary = function(token, beneficiaryId, data) {
        return $http.put(config.host + '/beneficiaries/' + beneficiaryId, data, {
            headers: { Authorization: 'Bearer ' + token }
        });
    }

    this.getResponsable = function(token, id) {
        return $http.get(config.host + '/ong/' + id + '/responsable', {
            headers: { Authorization: 'Bearer ' + token }
        });
    }

    this.getAyudasAsignadas = function(token, ongId) {
        return $http.get(config.host + '/ong/' + ongId + '/ayudas', {
            headers: { Authorization: 'Bearer ' + token }
        });
    },
    this.agregarAyuda = function(token, ongId, tipoAyudaTecnicaId) {
        return $http.post(config.host + '/ong/' + ongId + '/ayudas', 
            { tipo_ayuda_tecnica_id: tipoAyudaTecnicaId }, 
            { headers: { Authorization: 'Bearer ' + token } }
        );
    };
    this.actualizarAyuda = function(token, ongId, ayudaAsignadaId, tipoAyudaTecnicaId) {
    return $http.put(
        config.host + '/ong/' + ongId + '/ayudas/' + ayudaAsignadaId,
        { tipo_ayuda_tecnica_id: tipoAyudaTecnicaId }, // <--- nombre correcto
        { headers: { Authorization: 'Bearer ' + token } }
    );
};
    this.eliminarAyuda = function(token, ayudaAsignadaId) {
        return $http.delete(config.host + '/ong/ayudas/' + ayudaAsignadaId, {
            headers: { Authorization: 'Bearer ' + token }
        });
    }

    this.getDataInformacion = function (token, id) {
        var urlBase =  config.host+'/ong/informacionbasica/'+ id;
        return $http.get(urlBase,{transformResponse: function(data) {   
                var wrapped = angular.fromJson(data);
                return wrapped;
        }});
    };

    this.buscarPersonaPorCedula = function(token, identity_card) {
        return $http.get(config.host + '/personas-discapacidades/buscar?identity_card=' + identity_card, {
            headers: { Authorization: 'Bearer ' + token }
        });
    };

    this.getDocumentacion = function(token, ongId) {
        return $http.get(config.host + '/ong/' + ongId + '/documentacion', {
            headers: { Authorization: 'Bearer ' + token }
        });
    };

    this.guardarDocumentacion = function(token, ongId, data) {
        return $http.post(config.host + '/ong/' + ongId + '/documentacion', data, {
            headers: {
                Authorization: 'Bearer ' + token,
                'Content-Type': undefined // Para enviar FormData
            },
            transformRequest: angular.identity
        });
    };

    this.getTechnicalHelps = function (token, ong_id) {
			var urlBase = config.host + '/ong/' + ong_id + '/gettechnicalhelps';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
    this.getBeneficiaries = function(token, ong_id) {
            return $http.get(config.host + '/ong/' + ong_id + '/beneficiaries', {
                headers: { Authorization: 'Bearer ' + token }
            });
    }
    this.deleteBeneficiary = function(token, beneficiaryId) {
        return $http.delete(config.host + '/beneficiaries/' + beneficiaryId, {
            headers: { Authorization: 'Bearer ' + token }
    });

    
}

}]);

