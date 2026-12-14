const btnVer = (id, url, name = 'Ver') => `
<a  class="btn btn-info btn-xs" href="${url}/${id}">
    ${name}
</a>`

const btnEditar = (id, url, name = 'Editar') => `
<a  class="btn btn-warning btn-xs" href="${url}/${id}/edit">
    ${name}
</a>`

const btnBorrar = (id, url, token, name = "Borrar") => `
<a style="border-radius: 0px 5px 5px 0px;"  class="btn btn-danger btn-xs click-btn" id="${id}" href="#">${name}</a>
<form action="${url}/${id} " method="post">
    <input type="hidden" name="_method" value="DELETE">            
    <input type="hidden" name="_token" value="${token}">
    <a  class="delete-btn " style="display:none;" id="delete-btn-${id}" href="#">Borrar</a>
</form>
`
$(document).on('click', '.click-btn', function () {
    let val = $(this).attr('id')
    $(`#delete-btn-${val}`).trigger('click')
})

const pdf = () => {
    const table = $('.table').DataTable()
}

const datatables = ({ columns, url, excel = false }) => {

    // Verificar que el elemento existe antes de inicializar DataTables
    const $table = $('.table');
    if (!$table.length) {
        console.warn('No se encontró elemento .table para inicializar DataTables');
        return null;
    }

    // Verificar que el elemento está visible y tiene dimensiones
    if (!$table.is(':visible') || $table.width() === 0) {
        // Esperar un poco y reintentar
        setTimeout(function () {
            if ($table.is(':visible') && $table.width() > 0) {
                datatables({ columns, url, excel });
            }
        }, 100);
        return null;
    }

    const dom = excel === true ? 'Bfrtip' : 'frtip'

    try {
        $table.DataTable({
            destroy: true,
            lengthMenu: [[10, 25, 50,], [10, 25, 50]],
            pageLength: 10,
            dom: 'Blfrtpi',
            buttons: [

                { extend: 'pdf', className: 'btn green btn-outline' },
                { extend: 'excel', className: 'btn yellow btn-outline ' },
                { extend: 'csv', className: 'btn purple btn-outline ' }
            ],
            processing: false,
            serverSide: true,
            stateSave: false,
            responsive: true,
            searchDelay: 2000, // Latencia de 2 segundos antes de buscar después de teclear
            "ajax": {
                url: url,
                dataSrc: function (json) {
                    // Si hay un error en la respuesta, retornar array vacío
                    if (json && json.error) {
                        console.warn('Error en respuesta del servidor:', json.error);
                        return [];
                    }
                    // Retornar los datos - soporta tanto 'data' como 'aaData' (formato antiguo de DataTables)
                    // Prioridad: data > aaData > array directo
                    if (json) {
                        if (json.data) {
                            return json.data;
                        }
                        if (json.aaData) {
                            return json.aaData;
                        }
                        // Si es un array directo, retornarlo
                        if (Array.isArray(json)) {
                            return json;
                        }
                    }
                    // Si no hay estructura de datos, retornar array vacío
                    return [];
                },
                // Permite enviar filtros adicionales desde páginas específicas sin romper otras tablas
                data: function (d) {
                    if (window._permModPrefix) {
                        d.module_prefix = window._permModPrefix;
                    }
                },
                beforeSend: function () {
                    /* $.LoadingOverlaySetup({
                        background      : "rgba(0, 0, 0, 0.5)",
                        image           : $urlBase + "/assets/img/CF-02.png",
                        imageAnimation  : "1.5s fadein",      
                    }); */
                    $.LoadingOverlay("show");
                },
                complete: function () {
                    $.LoadingOverlay("hide");
                },
                error: function (xhr, error, thrown) {
                    $.LoadingOverlay("hide");
                    console.error('Error en DataTables:', error, thrown);

                    // Si el servidor retornó un JSON con error, mostrarlo
                    if (xhr.responseJSON && xhr.responseJSON.error) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Error al cargar datos',
                                text: xhr.responseJSON.error,
                                confirmButtonText: 'Aceptar'
                            });
                        } else {
                            alert(xhr.responseJSON.error);
                        }
                    } else {
                        // Mostrar mensaje genérico
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Error al cargar datos',
                                text: 'Ocurrió un error al realizar la búsqueda. Por favor, intente nuevamente.',
                                confirmButtonText: 'Aceptar'
                            });
                        } else {
                            alert('Ocurrió un error al realizar la búsqueda. Por favor, intente nuevamente.');
                        }
                    }
                }
            },
            language: {
                sProcessing: "Procesando...",
                sLengthMenu: "Mostrar _MENU_ registros",
                sZeroRecords: "No se encontraron resultados",
                sEmptyTable: "Ningún dato disponible en esta tabla",
                sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
                sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
                sInfoPostFix: "",
                sSearch: "Buscar:",
                sUrl: "",
                sInfoThousands: ",",
                sLoadingRecords: "Cargando...",
                oPaginate: {
                    sFirst: "Primero",
                    sLast: "Último",
                    sNext: "Siguiente",
                    sPrevious: "Anterior"
                },
                oAria: {
                    sSortAscending: ": Activar para ordenar la columna de manera ascendente",
                    sSortDescending: ": Activar para ordenar la columna de manera descendente"
                }
            },
            columns: columns,
            "bStateSave": true,
            scrollY: "350vh",
            deferRender: true,
            scrollCollapse: true,
            order: [[0, 'desc']],

        });
    } catch (error) {
        console.error('Error al inicializar DataTables:', error);
        // Intentar destruir la tabla si existe
        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().destroy();
        }
        return null;
    }
}

// Resolve CSRF token from various globals/meta
const csrfToken = () => {
    if (typeof token_ !== 'undefined' && token_) return token_;
    if (typeof token !== 'undefined' && token) return token;
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
};

// Impersonation button for super admins
const btnImpersonate = (id, name = 'Login In...') => {
    const isSA = (typeof window.isSuperAdmin !== 'undefined') && (window.isSuperAdmin === true || window.isSuperAdmin === 'true');
    if (!(isSA || canRole(['super_admin']))) return '';
    if (typeof window.currentUserId !== 'undefined' && window.currentUserId && String(window.currentUserId) === String(id)) return '';
    return `
    <form action="/admin/users/${id}/impersonate" method="POST" style="display:inline-block;">
        <input type="hidden" name="_token" value="${csrfToken()}">
        <button type="submit" class="btn btn-xs impersonate-btn" style="border-radius:0px;" data-id="${id}">${name}</button>
    </form>`;
}


// Impersonation button for Vue.js frontend (super admins only, empresa users only)
const btnImpersonateVue = (id, isBusine) => {
    const isSA = (typeof window.isSuperAdmin !== 'undefined') && (window.isSuperAdmin === true || window.isSuperAdmin === 'true');
    if (!(isSA || canRole(['super_admin']))) return '';
    if (!isBusine) return '';
    return `
    <form action="/admin/users/${id}/impersonate-vue" method="POST" style="display:inline-block;">
        <input type="hidden" name="_token" value="${csrfToken()}">
        <button type="submit" class="btn btn-xs btn-info impersonate-btn" style="border-radius:0px;" data-id="${id}" title="Ver como empresa en Vue">
            <i class="fa fa-external-link-alt"></i> Vue
        </button>
    </form>`;
}

const customDatatables = ({ element, columns, url, excel = false }) => {
    const dom = excel === true ? 'Bfrtip' : 'frtip'

    $(element).DataTable({
        destroy: true,
        lengthMenu: [[10, 25, 50,], [10, 25, 50]],
        pageLength: 5,
        dom: 'Blfrtpi',
        buttons: [

            { extend: 'pdf', className: 'btn green btn-outline' },
            { extend: 'excel', className: 'btn yellow btn-outline ' },
            { extend: 'csv', className: 'btn purple btn-outline ' }
        ],
        processing: false,
        serverSide: true,
        stateSave: false,
        responsive: true,
        "ajax": {
            url: url,
            dataSrc: "data",
            beforeSend: function () {
                $.LoadingOverlay("show");
            }, complete: function () {
                $.LoadingOverlay("hide");
            },
        },
        language: {
            sProcessing: "Procesando...",
            sLengthMenu: "Mostrar _MENU_ registros",
            sZeroRecords: "No se encontraron resultados",
            sEmptyTable: "Ningún dato disponible en esta tabla",
            sInfo: "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
            sInfoFiltered: "(filtrado de un total de _MAX_ registros)",
            sInfoPostFix: "",
            sSearch: "Buscar:",
            sUrl: "",
            sInfoThousands: ",",
            sLoadingRecords: "Cargando...",
            oPaginate: {
                sFirst: "Primero",
                sLast: "Último",
                sNext: "Siguiente",
                sPrevious: "Anterior"
            },
            oAria: {
                sSortAscending: ": Activar para ordenar la columna de manera ascendente",
                sSortDescending: ": Activar para ordenar la columna de manera descendente"
            }
        },
        columns: columns,
        "bStateSave": true,
        scrollY: "350vh",
        deferRender: true,
        scrollCollapse: true,
        order: [[0, 'desc']],

    });
}

const normalizePermissionsUser = () => {
    const pu = window.permissionsUser;
    if (Array.isArray(pu)) {
        if (pu.length && typeof pu[0] === 'string') return pu.map(x => ({ name: x }));
        return pu.map(p => {
            if (typeof p === 'string') return { name: p };
            if (p && typeof p === 'object') return { name: p.name || p.slug || '' };
            return { name: '' };
        });
    }
    if (typeof pu === 'string') {
        return pu.split(',').map(s => s.trim()).filter(Boolean).map(x => ({ name: x }));
    }
    return [];
};

const normalizeRolesUser = () => {
    const ru = window.rolesUser;
    if (Array.isArray(ru)) {
        if (ru.length && typeof ru[0] === 'string') return ru.map(x => ({ name: x }));
        return ru.map(r => {
            if (typeof r === 'string') return { name: r };
            if (r && typeof r === 'object') return { name: r.name || r.slug || r.title || '' };
            return { name: '' };
        });
    }
    if (typeof ru === 'string') {
        return ru.split(',').map(s => s.trim()).filter(Boolean).map(x => ({ name: x }));
    }
    if (typeof window.currentUserRoleSlug === 'string' && window.currentUserRoleSlug) {
        return [{ name: window.currentUserRoleSlug }];
    }
    return [];
};

const canPermission = (payload) => {
    const list = Array.isArray(payload) ? payload : [payload];
    const lowerList = list.map(x => String(x).toLowerCase());
    const perms = normalizePermissionsUser();
    return perms.some(permission => lowerList.includes(String(permission.name).toLowerCase()));
}

// Verificación por slug (title de permissions)
const canPermissionSlug = (payload) => {
    try {
        if (!Array.isArray(window.permissionsUserSlugs)) return false;
        return window.permissionsUserSlugs.some(slug => payload.includes(slug));
    } catch (e) {
        return false;
    }
}

const canRole = (payload) => {
    const list = Array.isArray(payload) ? payload : [payload];
    const lowerList = list.map(x => String(x).toLowerCase());
    const roles = normalizeRolesUser();
    return roles.some(role => lowerList.includes(String(role.name).toLowerCase()));
}

const barChart = (id) => {
    const myChart = new Chart(
        document.getElementById(id),
        {
            type: 'bar',
            data: data,
            options: {}
        }
    );
}


function validHora(hora) {
    const regex = /^(0[0-9]|1[0-9]|2[0-3]):[0-5][0-9]$/;
    return regex.test(hora);
}

function generateValidationData(formId) {
    const form = $(formId);
    const rules = {};
    const messages = {};

    form.find('input, select, textarea, label').each(function () {
        const element = $(this);
        const $element = $(element);

        const name = element.attr('name');
        const type = element.attr('type');
        const labelValue = element[0].innerText;

        rules[name] = {};
        messages[name] = {};

        if (element.prop('required')) {
            rules[name].required = true;
            messages[name].required = `El campo  es requerido.`;
        }
        switch (type) {
            case 'text':
                if (element.attr('minlength')) {
                    rules[name].minlength = element.attr('minlength');
                    messages[name].min = `El campo debe ser mayor o igual a ${element.attr('min')}.`;
                }
                if (element.attr('maxlength')) {
                    rules[name].maxlength = element.attr('maxlength');
                    messages[name].max = `El campo  debe ser menor o igual a ${element.attr('max')}.`;
                }
                if (element.attr('pattern')) {
                    rules[name].pattern = element.attr('pattern');
                    messages[name].pattern = `El campo debe cumplir el formato: ${element.attr('pattern')}`;
                }
                break;
            case 'password':
                if (element.attr('minlength')) {
                    rules[name].minlength = element.attr('minlength');
                    messages[name].min = `El campo  debe ser mayor o igual a ${element.attr('min')}.`;
                }
                if (element.attr('maxlength')) {
                    rules[name].maxlength = element.attr('maxlength');
                    messages[name].max = `El campo  debe ser menor o igual a ${element.attr('max')}.`;
                }
                break;
            case 'email':
                rules[name].email = true;
                messages[name].email = `El campo  debe ser un correo electrónico válido.`;
                break;
            case 'tel':
                rules[name].pattern = /^\+58\s\d{3}\s\d{7}$/;
                messages[name].pattern = "El número de teléfono es invalido Formato valido: +58 412 1234569.";
                break;
            case 'url':
                rules[name].url = true;///^(https?|ftp):\/\/(?:www\.)?[-a-zA-Z0-9]+\.[a-zA-Z]{2,}(?:\/[-a-zA-Z0-9@:%_\+.~#?&//=]*)?$/;
                messages[name].url = 'Por favor, ingresa una URL válida.'
                break;
            case 'textarea':
                if (element.attr('minlength')) {
                    rules[name].minlength = element.attr('minlength');
                    messages[name].min = `El campo  debe ser mayor o igual a ${element.attr('min')}.`;
                }
                if (element.attr('maxlength')) {
                    rules[name].maxlength = element.attr('maxlength');
                    messages[name].max = `El campo  debe ser menor o igual a ${element.attr('max')}.`;
                }
                break;
            case 'number':
                rules[name].number = true;
                messages[name].number = `El campo  debe ser un número.`;

                if (element.attr('min')) {
                    rules[name].min = element.attr('min');
                    messages[name].min = `El campo debe ser mayor o igual a ${element.attr('min')}.`;

                }
                if (element.attr('max')) {
                    rules[name].max = element.attr('max');
                    messages[name].max = `El campo  debe ser menor o igual a ${element.attr('max')}.`;
                }

                break;
            case 'date':
                rules[name].date = true;
                if (element.attr('min')) {
                    rules[name].min = element.attr('min');
                    messages[name].min = `El campo  debe ser mayor o igual a ${element.attr('min')}.`;
                }
                if (element.attr('max')) {
                    rules[name].max = element.attr('max');
                    messages[name].max = `El campo  debe ser menor o igual a ${element.attr('max')}.`;
                }
                break;
            case 'radio':
                rules[name].radio = true;
                break;
            /* case 'checkbox':
                rules[name] = {
                    required: {
                        depends: function(element) {
                            return $("input[name='" + name + "']:checked").length === 0 ? true : false;
                        }
                    }
                };
                break; */
            /* case 'file':
                rules[name].filesize = 2097152; // 2MB
                rules[name].accept = "image/*,.pdf,.docx";
                messages[name].accept = "Solo se permiten archivos de imagen, PDF y DOCX.";
                messages[name].filesize = "El archivo excede el los 2MB permitidos";
                break; */
            case 'color':
                rules[name].color = true;
                break;
            case 'time':
                rules[name].validHora = true;
                break;
            case 'select':
                rules[name] = {
                    required: true,
                    min: function (element) {
                        return $element.val() !== "";
                    }
                };
                messages[name] = {
                    required: "Selecciona una opción",
                    min: "Seleccione una opción."
                };
                break
            case 'default':
                break;


        }

        $.validator.addMethod("validHora", function (value) {
            return validHora($.trim(value));
        }, "Por favor, ingresa una hora en formato HH:MM");

        $.validator.addMethod("pattern", function (value, element, param) {
            if (this.optional(element)) {
                return true;
            }
            var regex = new RegExp(param);
            return regex.test(value);
        }, "El formato es inválido.");
        // Agregar reglas y mensajes personalizados desde data-attributes
        if (element.data('rules')) {
            var rulesData = element.data('rules');
            if (typeof rulesData === 'string') {
                rulesData = JSON.parse(rulesData);
            }
            $.extend(rules[name], rulesData);
        }
        if (element.data('messages')) {
            var messagesData = element.data('messages');
            if (typeof messagesData === 'string') {
                messagesData = JSON.parse(messagesData);
            }
            $.extend(messages[name], messagesData);
        }
    });

    return { rules, messages };
}

function convertDate(value, format = 'YYYY-MM-DD') {
    // Verificamos si el valor es una instancia de Date o una cadena
    if (value instanceof Date) {
        return moment(value).format(format);
    } else if (typeof value === 'string') {
        // Intentamos parsear la cadena como una fecha
        const parsedDate = moment(value, 'YYYY-MM-DD'); // Ajusta el formato de entrada si es necesario
        if (parsedDate.isValid()) {
            return parsedDate.format(format);
        } else {
            console.error('Fecha inválida:', value);
            return null; // O puedes manejar el error de otra manera
        }
    } else {
        console.error('Tipo de dato no válido para convertir a fecha:', typeof value);
        return null;
    }
}

var populateForm_franco = function (frm, data) {

    $.each(data, function (key, value) {

        var $ctrl = $('#' + key, frm);
        if (value != null) {
            //value = value.trim();
        }

        switch ($ctrl.attr('type')) {
            case 'file':
                //$ctrl.val(value);
                break;
            case 'text':
            case 'hidden':
            case 'email':
            case 'tel':
                $ctrl.val(value);
                break;
            case 'date':
                var d = new Date(value);
                $ctrl.val(convertDate(value, 'YYYY-MM-DD'));
                break;
            case 'radio':
                if (value != '') {
                    $('input[name=' + $ctrl.attr('name') + '][value=' + value + ']').prop('checked', true).trigger('change');
                }
                break;
            case 'checkbox':
                $ctrl.each(function () {
                    if ($(this).attr('value') == value) {
                        $(this).attr('checked', value);
                    }
                });
                break;
            case 'select':

                try {

                    $('#' + $ctrl.attr('id') + ' ').val(JSON.parse(value)).trigger('change');
                } catch (err) {

                    $('#' + $ctrl.attr('id') + ' ').val(value).trigger('change');
                }
                break;
            default:
                $ctrl.val(value);
        }
        if ($ctrl.hasClass('make-switch')) {
            $('#' + $ctrl.attr('id')).bootstrapSwitch('state', (value == 0) ? false : true);
        }

        if ($ctrl.hasClass('datePicker')) {
            $('#' + $ctrl.attr('id')).datepicker('setDate', convertDate(value, 'DD/MM/YYYY'));
        }

        if ($ctrl.hasClass('timePicker')) {
            $('#' + $ctrl.attr('id')).timepicker('setTime', convertDate(value, 'HH:mm'));
        }
    });
}

var populateFormByFormInput = function (frm, data) {

    frm.find(':input').each(function () {
        var ele = this;
        var value = data[ele.id]
        //var $ctrl = $('[name=' + key + ']', frm);
        var $ctrl = $(ele);
        if (value != null) {
            //value = value.trim();
        }
        switch ($ctrl.attr('type')) {
            case 'file':
                //$ctrl.val(value);
                break;
            case 'text':
            case 'hidden':
            case 'email':
            case 'number':
            case 'tel':
                $ctrl.val(value).trigger('change');
                break;
            case 'date':
                var d = new Date(value);
                $ctrl.val(convertDate(value, FORMAT_DATE));
                break;
            case 'radio':
                $('input[name=' + $ctrl.attr('name') + '][value=' + value + ']').prop('checked', true).trigger('change');
                break;
            case 'checkbox':
                $ctrl.each(function () {
                    if ($(this).attr('value') == value) {
                        $(this).attr('checked', value);
                    }
                });
                break;
            case 'select':

                try {

                    $('#' + $ctrl.attr('id') + ' ').val(JSON.parse(value)).trigger('change');
                } catch (err) {

                    $('#' + $ctrl.attr('id') + ' ').val(value).trigger('change');
                }
                if ($('#' + $ctrl.attr('id') + '[data-select]')) {
                    $('#' + $ctrl.attr('id') + ' ').attr('data-select', value);
                }

                break;
            default:
                $ctrl.val(value);
        }
        if ($ctrl.hasClass('make-switch')) {
            $('#' + $ctrl.attr('id')).bootstrapSwitch('state', (value == 0) ? false : true);
        }

        if ($ctrl.hasClass('datePicker')) {
            $('#' + $ctrl.attr('id')).datepicker('setDate', convertDate(value, 'DD/MM/YYYY'));
        }

        if ($ctrl.hasClass('timePicker')) {
            $('#' + $ctrl.attr('id')).timepicker('setTime', convertDate(value, 'HH:mm'));
        }

    });

}

function populateForm(form, data) {
    try {
        for (const key in data) {
            if (data.hasOwnProperty(key)) {
                const input = form.elements[key];

                if (input) {
                    switch (input.type) {
                        case 'date':
                            input.value = moment(data[key], 'DD-MM-YYYY').format('YYYY-MM-DD');
                            break;
                        case 'checkbox':
                            input.checked = !!data[key];
                            break;
                        case 'select-one':
                        case 'select-multiple':
                            input.value = data[key];
                            input.dispatchEvent(new Event('change'));
                            break;
                        case 'text':
                        case 'hidden':
                        case 'email':
                        case 'tel':
                        case 'radio':
                        case 'textarea':
                        case 'number':
                            input.value = data[key];
                            break;
                        default:
                            console.warn(`Tipo de input no soportado: ${input.type}`);
                    }
                } else {
                    console.warn(`Elemento de formulario no encontrado: ${key}`);
                }
            }
        }
    } catch (error) {
        console.error('Error al poblar el formulario:', error);
    }
}

function fillComboBox(obj) {
    var val = $(obj).val();
    var filecombox = $(obj).attr('data-value')
    var endpoint = $(obj).attr('data-endpoint')

    $.LoadingOverlay("show");
    $.ajax({
        dataType: "json",
        url: url + '/' + endpoint + '/' + val,
        success: function (datos) {
            $('.' + filecombox).empty();
            $('.' + filecombox).append('<option value=" ">Seleccione...</option>');
            for (var i = 0; i < datos.length; i++) {
                $('.' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
            };
        } //fin de success
    });
    $.LoadingOverlay("hide");
}
function fillComboBoxEdit(val, filecombox, endpoint, value) {
    console.log(val, filecombox, endpoint, value)
    $.LoadingOverlay("show");
    $.ajax({
        dataType: "json",
        url: url + '/' + endpoint + '/' + val,
        success: function (datos) {
            $('.' + filecombox).empty();
            $('.' + filecombox).append('<option value=" ">Seleccione...</option>');
            for (var i = 0; i < datos.length; i++) {
                $('.' + filecombox).append('<option value="' + datos[i].id + '">' + datos[i].nombre + '</option>');
            };
            $('.' + filecombox).val(parseInt(value));

        } //fin de success
    });
    $.LoadingOverlay("hide");
}

function formReset(form) {

    try {
        $(form + ' .select2').val('').trigger('change');

        $(form + ' :checkbox').attr('checked', false);
    } catch (err) {

    }

    if (form != undefined) {
        $(form)[0].reset();
        $(form).find('.has-error').css('border-color', '').removeClass('has-error');
        $(form).validate().resetForm();
    }
}

var saveFormByAjax = function (frm, url, method, _callback, data, loading = true) {
    data = data || [];
    frm.ajaxSubmit({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="token"]').attr('value'),
        },

        url: url,
        type: method,
        data: data,
        beforeSubmit: function (formData, jqForm, options) {
            if (loading) {
                $.LoadingOverlay('show', {
                    zIndex: 9999999999999999
                });
            }
        },
        success: function (response, status, xhr, $form) {
            $.LoadingOverlay('hide');
            _callback(response, status, xhr, $form);
        },
        error: function (xhr, status, thrownError) {
            $.LoadingOverlay('hide');
            if (status == 'error') {

                if (typeof xhr.responseJSON != 'undefined') {

                    if (typeof xhr.responseJSON.errors != 'undefined') {

                        var message = '<ul>';

                        for (var e in xhr.responseJSON.errors) {

                            message += '<li>' + xhr.responseJSON.errors[e][0] + '</li>';

                        }

                        message += '<ul/>';

                        bootbox.alert({
                            title: xhr.responseJSON.message,
                            message: message
                        });

                    }

                }

            }

        },
    });
}

function calcularEdad(fecha, age) {
    console.log(fecha, age)
    const fechaNacimiento = new Date(document.getElementById(fecha).value);
    const hoy = new Date();
    // Calcular la diferencia en años
    let edad = hoy.getFullYear() - fechaNacimiento.getFullYear();
    let m = hoy.getMonth() - fechaNacimiento.getMonth();
    if (m < 0 || (m === 0 && hoy.getDate() < fechaNacimiento.getDate())) {
        edad--;
    }
    $('#' + age).val(edad)
}

function handleOfficce(id, classname, classrequired) {
    var val = $('#' + id).val();

    const elements = document.querySelectorAll('.' + classname);
    const require = document.querySelectorAll('.' + classrequired);
    if (val == 1) {
        elements.forEach(element => {
            element.style.display = '';
            element.style.display = 'block';
            element.required = true;
        });
        require.forEach(ele => {
            ele.required = true;
        });
    } else {
        elements.forEach(element => {
            element.style.display = '';
            element.style.display = 'none';
            element.required = false;
        });
        require.forEach(ele => {
            ele.required = false;
        });
    }
}



$(document).ready(function () {
    $(".phone").inputmask({
        mask: "(999) 999-9999", // Máscara para números de teléfono de EE. UU.
        placeholder: "", // Elimina el marcador de posición automático
        showMaskOnHover: false, // Oculta la máscara al pasar el mouse por encima
        showMaskOnFocus: true, // Muestra la máscara al enfocar el campo
        onComplete: function (event) {
            // Función que se ejecuta cuando se completa la máscara
            console.log("Número de teléfono válido:", event.currentTarget.value);
            // Aquí puedes realizar acciones adicionales, como enviar el formulario
        },
        onBeforeMask: function (value) {
            // Función que se ejecuta antes de aplicar la máscara
            // Puedes usarla para preprocesar el valor, por ejemplo, eliminar caracteres no numéricos
            return value.replace(/\D/g, "");
        },
    });
});

// código para validar los campos de número de cédula (mínimo 7, máximo 8 dígitos)
$(document).ready(function () {
    $(".cedula").inputmask({
        mask: "99999999", // Permite hasta 8 dígitos
        placeholder: "", // Sin marcador de posición
        showMaskOnHover: false,
        showMaskOnFocus: true,
        onComplete: function (event) {
            const value = event.currentTarget.value.replace(/\D/g, "");
            if (value.length >= 7 && value.length <= 8) {
                console.log("Cédula válida:", value);
            } else {
                console.log("Cédula inválida:", value);
                // Opcional: mostrar mensaje de error o limpiar el campo
            }
        },
        onBeforeMask: function (value) {
            return value.replace(/\D/g, "");
        },
        // Opcional: limitar la entrada a máximo 8 dígitos
        definitions: {
            '9': {
                validator: "[0-9]",
                cardinality: 1,
                definitionSymbol: "*"
            }
        }
    });
});
function successAlert(response) {
    Swal.fire({
        title: response.mensaje,
        showDenyButton: false,
        showCancelButton: false,
        confirmButtonText: "Aceptar",
        denyButtonText: `Don't save`
    }).then((result) => {
        if (result.isConfirmed) {
            back()
        }
    });
}

var back = function () {
    window.history.back()
}


