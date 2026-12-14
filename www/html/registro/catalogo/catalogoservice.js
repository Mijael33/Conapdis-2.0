'use strict';

angular.module('webJbApp.usuarioModule')
	.service('catalogoService', ['$http', 'config', function ($http, config) {
		this.getStatus = function (token) {
			var urlBase = config.host + '/status';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTiposCedulas = function (token) {
			var urlBase = config.host + '/tiposcedulas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoJornada = function (token) {
			var urlBase = config.host + '/tiposjornadas/jornadas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getMotivoReimpresion = function (token) {
			var urlBase = config.host + '/motivoreimpresion';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTiposCedulasEmpresas = function (token) {
			var urlBase = config.host + '/tiposcedulas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getDiscapacidadGeneralByCapacidadGlobalId = function (id, token) {
			var urlBase = config.host + '/tiposdiscapacidad/pordiscapacidadglobal/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getDiscapacidadEspecificaByCapacidadGeneralId = function (id, token) {
			var urlBase = config.host + '/tiposdiscapacidad/pordiscapacidadgeneral/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getAfectacionByCapacidadGeneralId = function (id, token) {
			var urlBase = config.host + '/afectacion/pordiscapacidadgeneral/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		/*this.getCondicionByAfectacionId= function (id,token) {
			var urlBase =  config.host+'/tiposcondicion/porafectacion?id='+ id;
			return $http.get(urlBase,{transformResponse: function(data) {               
					var wrapped = angular.fromJson(data);
					return wrapped;
			}});
		};*/

		this.getCausaEspecificaByCaudaId = function (id, token) {
			var urlBase = config.host + '/causasdiscapacidad/porcausaespecifica/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		/*this.getLocalizacionByCondicionId= function (id,token) {
			var urlBase =  config.host+'/localizacion/porcondicion?id='+ id;
			return $http.get(urlBase,{transformResponse: function(data) {               
					var wrapped = angular.fromJson(data);
					return wrapped;
			}});
		};*/


		this.getLocalizacionByDiscapacidadGeneralId = function (id, token) {
			var urlBase = config.host + '/localizacion/pordiscapacidadgeneral/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};



		this.cargarLocalizacion = function (token) {
			var urlBase = config.host + '/localizacion';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getPais = function (token) {
			var urlBase = config.host + '/pais';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getEstadoByPais = function (id, token) {
			var urlBase = config.host + '/estado/porpais/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getMunicipioByEstado = function (id, token) {
			var urlBase = config.host + '/municipio/porestado/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getParroquiaByMunicipio = function (id, token) {
			var urlBase = config.host + '/parroquia/pormunicipio/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getSectorBySector = function (id, token) {
			var urlBase = config.host + '/sector/porparroquia/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getEstadosCiviles = function (token) {

			var urlBase = config.host + '/estadosciviles';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTiposDiscapacidades = function (token) {
			var urlBase = config.host + '/tiposdiscapacidad';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

	
		this.getGradosDiscapacidades = function (token) {
			var urlBase = config.host + '/gradosdiscapacidades';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getCausasDiscapacidad = function (token) {
			var urlBase = config.host + '/causasdiscapacidad/causas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getNivelDependencia = function (token) {
			var urlBase = config.host + '/nivelesdependencia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getEnfermedades = function (token) {
			var urlBase = config.host + '/enfermedad';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getMedicamentos = function (token) {
			var urlBase = config.host + '/medicamento';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTerapias = function (token) {
			var urlBase = config.host + '/terapia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getIntervencion = function (token) {
			var urlBase = config.host + '/tipointervencion';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getSupervicion = function (token) {
			var urlBase = config.host + '/tiposupervicion';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};



		this.getActividadesLimitadas = function (token) {
			var urlBase = config.host + '/actividadeslimitadas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTipoAyudaTecnica = function (token) {
			var urlBase = config.host + '/ayudatecnica';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getAssistenciaAnimal = function (token) {
			var urlBase = config.host + '/actividadeslimitadas/assitenciaanimal';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTipoMision = function (token) {
			var urlBase = config.host + '/tipomision/misiones';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getLaboralInactivo = function (token) {
			var urlBase = config.host + '/laboralinactivo';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getGradoInstrucciones = function (token) {
			var urlBase = config.host + '/especialidades/gradoinstruccion';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getEspecialidades = function (token, id) {
			var urlBase = config.host + '/especialidades/by_grade_id/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getEspecialidadesAll = function (token) {
			var urlBase = config.host + '/especialidades/all';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getTiposCompetencias = function (token) {
			var urlBase = config.host + '/tiposcompetencia/competencias';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getDominioRangos = function (token) {
			var urlBase = config.host + '/rangosdominios/rangos';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getActividadesEconomicas = function (token) {
			var urlBase = config.host + '/actividadeseconomicas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getCargos = function (token) {
			var urlBase = config.host + '/cargo';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getMotivoRetiro = function (token) {
			var urlBase = config.host + '/motivoretiro/motivos';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getSexos = function (token) {
			var urlBase = config.host + '/sexo';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getGeneros = function (token) {
			var urlBase = config.host + '/genero';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getConsejoComunal = function (token) {
			var urlBase = config.host + '/consejocomunal/consejoscomunales';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getComitesComunitarios = function (token) {
			var urlBase = config.host + '/comitecomunitario/comitescomunitarios';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getComunas = function (token) {
			var urlBase = config.host + '/comuna/comunas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getMedicos = function (token) {
			var urlBase = config.host + '/medicos/list';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getJornadas = function (token) {
			console.log('config.host', config.host)
			var urlBase = config.host + '/jornada/jornadas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getJornadasNotAutenthicade = function (token) {
			var urlBase = config.host + '/jornada/jornadas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					console.log("desde aca", data)
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTiposRif = function (token) {
			var urlBase = config.host + '/tiposrif';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTiposSectorEmpresa = function (token) {
			var urlBase = config.host + '/tipossectorempresa';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTiposEmpresas = function (token) {
			var urlBase = config.host + '/tiposempresas';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getPeriodos = function (token) {
			var urlBase = config.host + '/periodo';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.postDataDatos = function (token, data) {
			var urlBase = config.host + '/' + data.tabla.ruta;
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.putDataDatos = function (token, data) {
			var urlBase = config.host + '/' + data.tabla.rutaactualizar;
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.putChangeStatus = function (token, data) {
			var urlBase = config.host + '/' + data.tabla.rutaactualizar;
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getConsultaGeneral = function (token, ruta) {
			var urlBase = config.host + '/' + ruta;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.delete = function (token, ruta, id) {
			var urlBase = config.host + '/' + ruta + '/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.postDiscapacidadGeneral = function (token, data) {
			var urlBase = config.host + '/tiposdiscapacidad/store_general';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putDiscapacidadGeneral = function (token, data) {
			var urlBase = config.host + '/tiposdiscapacidad/update_general';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.deleteDiscapacidadGeneral = function (token, id) {
			var urlBase = config.host + '/tiposdiscapacidad/delete_general/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};


		this.postDiscapacidadEspecifica = function (token, data) {
			var urlBase = config.host + '/tiposdiscapacidad/store_specific';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putDiscapacidadEspecifica = function (token, data) {
			var urlBase = config.host + '/tiposdiscapacidad/update_specific';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.deleteDiscapacidadEspecifica = function (token, id) {
			var urlBase = config.host + '/tiposdiscapacidad/delete_specific/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};
		this.postCausaEspecifica = function (token, data) {
			var urlBase = config.host + '/causasdiscapacidad/store_specific';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};



		this.putCausaEspecifica = function (token, data) {
			var urlBase = config.host + '/causasdiscapacidad/update_specific';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.deleteCausaEspecifica = function (token, id) {
			var urlBase = config.host + '/causasdiscapacidad/delete_specific/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};
		this.postAfectacion = function (token, data) {
			var urlBase = config.host + '/afectacion/store_afectacion';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putAfectacion = function (token, data) {
			var urlBase = config.host + '/afectacion/update_afectacion';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteAfectacion = function (token, id) {
			var urlBase = config.host + '/afectacion/delete_afectacion/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.postCondicion = function (token, data) {
			var urlBase = config.host + '/tiposcondicion/register';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putCondicion = function (token, data) {
			var urlBase = config.host + '/tiposcondicion/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteCondicion = function (token, id) {
			var urlBase = config.host + '/tiposcondicion/eliminar' + '&id=' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.postLocalizacion = function (token, data) {
			var urlBase = config.host + '/localizacion/store_location';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putLocalizacion = function (token, data) {
			var urlBase = config.host + '/localizacion/update_location';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteLocalizacion = function (token, id) {
			var urlBase = config.host + '/localizacion/delete_location/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};




		this.putEspecialidad = function (token, data) {
			var urlBase = config.host + '/especialidades/update_mencion';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.postEspecialidad = function (token, data) {
			var urlBase = config.host + '/especialidades/store_mencion';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteEspecialidad = function (token, id) {
			var urlBase = config.host + '/especialidades/delete_mencion/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};


		this.postEstado = function (token, data) {
			var urlBase = config.host + '/estado/store';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putEstado = function (token, data) {
			var urlBase = config.host + '/estado/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteEstado = function (token, id) {
			var urlBase = config.host + '/estado/delete/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.postMunicipio = function (token, data) {
			var urlBase = config.host + '/municipio/store';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putMunicipio = function (token, data) {
			var urlBase = config.host + '/municipio/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteMunicipio = function (token, id) {
			var urlBase = config.host + '/municipio/delete/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.postParroquia = function (token, data) {
			var urlBase = config.host + '/parroquia/store';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putParroquia = function (token, data) {
			var urlBase = config.host + '/parroquia/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteParroquia = function (token, id) {
			var urlBase = config.host + '/parroquia/delete/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};


		this.getDiscapacidadGeneralAll = function (id, token) {
			var urlBase = config.host + '/tiposdiscapacidad/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};



		this.getDiscapacidadEspecificaAll = function (id, token) {
			var urlBase = config.host + '/tiposdiscapacidad/listado_especifico';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getAfectacionAll = function (id, token) {
			var urlBase = config.host + '/afectacion/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getCondicionAll = function (id, token) {
			var urlBase = config.host + '/tiposcondicion/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getLocalizacionAll = function (id, token) {
			var urlBase = config.host + '/localizacion/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getEstados = function (token) {
			var urlBase = config.host + '/estado/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getMunicipioAll = function (token) {
			var urlBase = config.host + '/municipio/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getParroquiaAll = function (token) {
			var urlBase = config.host + '/parroquia/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getSectorAll = function (token) {
			var urlBase = config.host + '/sector/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		// Unidad de Registro
		this.getUnidadRegistroAll = function (token) {
			var urlBase = config.host + '/unidadregistro/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getUnidadRegistroByParroquia = function (id, token) {
			var urlBase = config.host + '/unidadregistro/porparroquia/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.postUnidadRegistro = function (token, data) {
			var urlBase = config.host + '/unidadregistro/store';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.putUnidadRegistro = function (token, data) {
			var urlBase = config.host + '/unidadregistro/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.deleteUnidadRegistro = function (token, id) {
			var urlBase = config.host + '/unidadregistro/delete/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.postSector = function (token, data) {
			var urlBase = config.host + '/sector/store';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putSector = function (token, data) {
			var urlBase = config.host + '/sector/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.deleteSector = function (token, id) {
			var urlBase = config.host + '/sector/delete/' + id;
			return $http.delete(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;

				}
			});

		};

		this.getNacionalidades = function (token) {
			var urlBase = config.host + '/nacionalidades/list';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getEspecialidadesMedicas = function (token) {
			var urlBase = config.host + '/especialidadesmedicas/list';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getHospitales = function (token) {
			var urlBase = config.host + '/hospitales/list';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getFenotipo = function (token) {
			var urlBase = config.host + '/fenotipo';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getCarrera = function (token) {
			var urlBase = config.host + '/carrera';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getDeporte = function (token) {
			var urlBase = config.host + '/deporte';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getActividadCultural = function (token) {
			var urlBase = config.host + '/actividadcultural';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getAlergia = function (token) {
			var urlBase = config.host + '/alergia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getBeneficios = function (token) {
			var urlBase = config.host + '/beneficio/list';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoZona = function (token) {
			var urlBase = config.host + '/tipozona';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoVia = function (token) {
			var urlBase = config.host + '/tipovia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getCentroSalud = function (token) {
			var urlBase = config.host + '/centrosalud';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTipoTenencia = function (token) {
			var urlBase = config.host + '/tipotenencia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoVivienda = function (token) {
			var urlBase = config.host + '/tipovivienda';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoProcedenciaAgua = function (token) {
			var urlBase = config.host + '/tipoprocedenciaagua';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoProcedenciaElectricidad = function (token) {
			var urlBase = config.host + '/tipoprocedenciaelectricidad';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getTipoResiduos = function (token) {
			var urlBase = config.host + '/tiporesiduos';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};
		this.getTipoServicio = function (token) {
			var urlBase = config.host + '/tiposervicio';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getEtnias = function (token) {
			var urlBase = config.host + '/etnia';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getRegistroMedicos = function (token) {
			var urlBase = config.host + '/medicos';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getCausaDiscapacidadEspecificaByCausaId = function (id, token) {
			var urlBase = config.host + '/causasdiscapacidad/porcausageneral/' + id;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getCausaDiscapacidadEspecificaAll = function (id, token) {
			var urlBase = config.host + '/causasdiscapacidad/listado';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.postCausaDiscapacidadEspecifica = function (token, data) {
			var urlBase = config.host + '/causasdiscapacidad/register';
			return $http.post(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.putCausaDiscapacidadEspecifica = function (token, data) {
			var urlBase = config.host + '/causasdiscapacidad/update';
			return $http.put(urlBase, data, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


		this.getPresidenteActual = function (token) {
			var urlBase = config.host + '/presidente/presidenteactual';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getPresidenteActualSinAut = function (token) {
			var urlBase = config.host + '/presidente/presidenteactual/sinaut';
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};

		this.getVerificarUsuario = function (user) {
			var urlBase = config.host + '/user/roles/byusername/sinaut?username=' + user;
			return $http.get(urlBase, {
				transformResponse: function (data) {
					var wrapped = angular.fromJson(data);
					return wrapped;
				}
			});
		};


	}]);


