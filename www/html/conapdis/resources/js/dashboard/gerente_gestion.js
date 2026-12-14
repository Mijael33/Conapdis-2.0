// Gerente Gestión dashboard scripts extracted from Blade
(function () {
  // Export resumen via SheetJS
  var sheetjsexportElement = document.getElementById('sheetjsexport');
  if (sheetjsexportElement) {
    sheetjsexportElement.addEventListener('click', function () {
      var tableResumenElement = document.getElementById('table-resumen');
      if (tableResumenElement && window.XLSX) {
        var wb = XLSX.utils.table_to_book(tableResumenElement);
        XLSX.writeFile(wb, 'Resumen.xlsx');
      }
    });
  }

  // Tablas certificadas y no certificadas
  $(document).ready(function () {
    function cargarTablas(startDate = null, endDate = null) {
      $('#tabla-certificadas').DataTable({
        destroy: true,
        serverSide: true,
        processing: true,
        ajax: {
          url: '/admin/getPcdCertificadas',
          data: function (d) {
            d.start_date = startDate;
            d.end_date = endDate;
          }
        },
        columns: [
          { data: 'fecha_certificacion', name: 'fecha_certificacion', title: 'Fecha Certificación' },
          { data: 'nombres', name: 'nombres', title: 'Nombres' },
          { data: 'cedula', name: 'cedula', title: 'Cédula' },
        ],
        pageLength: 50,
        responsive: true,
      });

      $('#tabla-no-certificadas').DataTable({
        destroy: true,
        ajax: { url: '/admin/getPcdNoCertificadas', data: { start_date: startDate, end_date: endDate } },
        columns: [
          { data: 'fecha_registro', name: 'fecha_registro', title: 'Fecha Registro' },
          { data: 'nombres', name: 'nombres', title: 'Nombres' },
          { data: 'cedula', name: 'cedula', title: 'Cédula' },
        ],
        responsive: true,
      });
    }

    cargarTablas();

    $('#filtrar_tabs').on('click', function () {
      const startDate = $('#start_date').val();
      const endDate = $('#end_date').val();
      if (startDate && endDate) cargarTablas(startDate, endDate);
    });
  });

  // Conteo básico si existe elemento
  var contadorElement = document.getElementById('contador');
  if (contadorElement && typeof CountUp !== 'undefined') {
    const contador = new CountUp('contador', 0, 12345, 0, 2.5, { useEasing: true, useGrouping: true });
    contador.start();
  }

  // Gráfica ECharts (encapsulada)
  (function () {
    if (typeof echarts === 'undefined') return;
    var graficaElement = document.getElementById('grafica');
    if (!graficaElement) { console.warn('No se encontró grafica'); return; }
    var myChart = echarts.init(graficaElement);

    function loadChart() {
      $.get('/admin/get_training_request_by_workshop', function (data) {
        var option = {
          renderer: 'canvas', useDirtyRect: false, autoResize: true,
          title: { text: 'Gráfico Formaciones por Taller', left: 'center' },
          legend: { top: 'bottom' },
          toolbox: { show: true, feature: { mark: { show: true }, dataView: { show: true, readOnly: false }, restore: { show: true }, saveAsImage: { show: true } } },
          series: [{ type: 'pie', data: data }]
        };
        myChart.setOption(option);
      });
    }

    loadChart();
    window.addEventListener('resize', function () { myChart.resize(); });
  })();

  // KPIs de gestión
  function _contador(id, value) {
    var element = document.getElementById(id);
    if (element && typeof CountUp !== 'undefined') {
      $('#' + id).text(value);
      const contador = new CountUp(id, 0, value, 0, 2.5, { useEasing: true, useGrouping: true });
      contador.start();
    }
  }

  function datagestion() {
    $.get('/admin/get_data_gestion', function (data) {
      _contador('atenciones', data.atenciones);
      _contador('formaciones', data.formaciones);
      _contador('interpretes', data.interpretes);
      _contador('ong', data.ong);
    });
  }

  datagestion();

  // Resumen gestión
  function cargarDatosTabla(fechaInicio = null, fechaFin = null) {
    let url = '/admin/get_resumen_gestion';
    if (fechaInicio && fechaFin) url += `?from=${fechaInicio}&to=${fechaFin}`;
    fetch(url)
      .then(r => r.json())
      .then(data => {
        var braileEl = document.getElementById('braile'); if (braileEl) braileEl.textContent = data.alphabetic_systems || 0;
        var guiaInterpreteEl = document.getElementById('guia_interprete_'); if (guiaInterpreteEl) guiaInterpreteEl.textContent = data.trades_performed || 0;
        var totalMasculinosEl = document.getElementById('total_masculinos_consolidados'); if (totalMasculinosEl) totalMasculinosEl.textContent = data.masculinos || 0;
        var totalFemeninosEl = document.getElementById('total_femeninos_consolidados'); if (totalFemeninosEl) totalFemeninosEl.textContent = data.femeninos || 0;
        var conDiscapacidadEl = document.getElementById('con_discapacidad'); if (conDiscapacidadEl) conDiscapacidadEl.textContent = data.con_discapacidad || 0;
        var sinDiscapacidadEl = document.getElementById('sin_discapacidad'); if (sinDiscapacidadEl) sinDiscapacidadEl.textContent = data.sin_discapacidad || 0;
      })
      .catch(e => console.error('Error al cargar estadísticas:', e));
  }

  cargarDatosTabla();

  // Interpretes DataTable
  (function () {
    const columns = [
      { data: 'id', name: 'id', title: 'id' },
      { data: 'first_name', name: 'first_name', title: 'Nombre' },
      { data: 'last_name', name: 'last_name', title: 'Apellido' },
      { data: 'identity_card', name: 'identity_card', title: 'Cédula' },
      { data: 'email', name: 'email', title: 'Correo' },
      { data: 'type_interpreter.name', name: 'type_interpreter.name', title: 'Tipo de Interprete' },
      { data: 'estado.nombre', name: 'estado.nombre', title: 'Estado' },
      { data: 'municipio.nombre', name: 'municipio.nombre', title: 'Municipio' },
      { data: 'parroquia.nombre', name: 'parroquia.nombre', title: 'Parroquia' },
      {
        title: 'Status', searchable: false, data: 'approved', className: 'text-center',
        render: function (data) {
          if (data == 0) return '<span class="badge badge-warning">Por Aprobar</span>';
          if (data == 1) return '<span class="badge badge-success">Aprobado</span>';
          if (data == 2) return '<span class="badge badge-danger">Rechazado</span>';
        }
      }
    ];

    $(document).ready(function () {
      getInterpretesRegister();
    });

    function getInterpretesRegister(fechaInicio = null, fechaFin = null) {
      let url = '/admin/get_interpretes_register';
      if (fechaInicio && fechaFin) url += `?from=${fechaInicio}&to=${fechaFin}`;
      $('#table-interpretes').DataTable({
        destroy: true,
        ajax: url,
        columns: columns,
        responsive: true,
        dom: 'Bfrtip',
        buttons: ['excelHtml5', 'pdfHtml5']
      });
    }

    $('#filtrar').on('click', function () {
      var from = $('#from').val();
      var to = $('#to').val();
      if (from && to) cargarDatosTabla(from, to);
    });

    $('#filtrar_empresa').on('click', function () {
      var from = $('#from_empresa').val();
      var to = $('#to_empresa').val();
      if (from && to) getInterpretesRegister(from, to);
    });
  })();
})();
