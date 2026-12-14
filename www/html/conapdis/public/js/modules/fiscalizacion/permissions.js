var permissions = function () {
    var formCRUD = $('#formCRUD');

    const validationData = generateValidationData('#formCRUD')


    var setJQueryValidate = function (validationData) {
        formCRUD.validate({
            doNotHideMessage: true,
            errorElement: 'span',
            errorClass: 'help-block help-block-error',
            focusInvalid: true,
            ignoreTitle: true,
            rules: validationData.rules,
            messages: validationData.messages,
            highlight: function (element, errorClass, validClass) {
                $(element).addClass('is-invalid').removeClass('is-valid');
            },
            unhighlight: function (element, errorClass, validClass) {
                $(element).addClass('is-valid').removeClass('is-invalid');
            },
            submitHandler: function (form) {
                // Integración: crear en bulk si hay varias acciones; si hay una, autocompletar y enviar
                try {
                    const $form = $(form);
                    const moduleVal = ($form.find('#ux_module').val() || '').toString().trim();
                    let actionsVal = $form.find('#ux_action').val() || [];
                    if(!Array.isArray(actionsVal)) actionsVal = actionsVal ? [actionsVal] : [];

                    // Helper locales (evitar depender de otros scripts)
                    const slugify = (str)=>{
                        if(!str) return '';
                        return str.toString()
                            .normalize('NFD').replace(/[\u0300-\u036f]/g,'')
                            .toLowerCase()
                            .replace(/[^a-z0-9_\s]/g,'')
                            .replace(/[\s]+/g,'_')
                            .replace(/_+/g,'_')
                            .replace(/^_|_$/g,'');
                    };
                    const humanize = (module, action)=>{
                        if(!module && !action) return '';
                        const map = {access:'Acceso', show:'Ver', create:'Crear', edit:'Editar', delete:'Eliminar', report:'Reportes', export:'Exportar', approve:'Aprobar'};
                        const act = map[action] || action;
                        if(module && act) return `${module}: ${act}`;
                        return module || act;
                    };
                    const composeSlug = (module, action)=> module && action ? `${slugify(module)}_${slugify(action)}` : slugify(module || action || '');

                    if(actionsVal.length > 1){
                        if(!moduleVal){
                            Swal.fire({icon:'warning', text:'Indica el Módulo para crear múltiples permisos.'});
                            return false;
                        }
                        fetch(`${url}/bulk`, {
                            method:'POST',
                            headers:{ 'Content-Type':'application/json', 'X-CSRF-TOKEN': token },
                            body: JSON.stringify({ module: moduleVal, actions: actionsVal })
                        }).then(r=>r.json()).then(j=>{
                            if(j && j.ok){
                                Swal.fire({icon:'success', text:'Permisos creados.'}).then(()=>{ window.location.href = url; });
                            }else{
                                Swal.fire({icon:'error', text:'No se pudo crear.'});
                            }
                        }).catch(()=> Swal.fire({icon:'error', text:'Error de red.'}));
                        return false;
                    }

                    // 0 o 1 acción: completar campos si aplica y enviar
                    const action = actionsVal[0] || '';
                    if(moduleVal && action && $form.find('#auto_slug').prop('checked')){
                        const h = humanize(moduleVal, action);
                        const s = composeSlug(moduleVal, action);
                        const $name = $form.find('#name');
                        const $title = $form.find('#title');
                        if($name.length && !$name.val()) $name.val(h);
                        if($title.length) $title.val(s);
                    }
                } catch (e) {
                    console.warn('permissions submit handler error', e);
                }
                form.submit();
                return false;
            }
        });
    }

    let val = 0


    const Crud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }

    const columns = [
        { data: 'id', name: 'id', title: 'id' },
        { data: 'title', name: 'title', title: 'Título' },
        {
            title: 'Acciones',
            searchable: false,
            data: 'id',
            className: 'text-center',
            render: function (data, type, row) {
                return Crud(data);
            }
        }
    ];



    $(document).on('click', '.certificate-btn', function (e) {
        e.preventDefault();
        e.preventDefault();
        $this = $(this);
        Swal.fire({
            title: '¿Generar Certificado ABI?',
            text: "Esta seguro de generar el Certificado",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí',
            cancelButtonText: 'No'
        }).then((result) => {

            if (result.value) {
                $.ajax({
                    url: "/admin/act-of-compliances/generar/certificado",
                    data: {
                        'id': $('input[name=_id]').val(),
                        '_token': $('input[name=_token]').val(),
                    },
                    method: "GET",
                    success: function (response) {

                        if (response.success) {
                            Swal.fire({
                                icon: "success",
                                text: response.message,
                                customClass: {
                                    popup: 'custom-swal-popup'
                                }
                            });
                            datatables({ columns, url, excel: true })
                        } else {
                            Swal.fire({
                                icon: "error",
                                text: response.message,
                                customClass: {
                                    popup: 'custom-swal-popup'
                                }
                            });
                        }
                    },
                    error: function () {
                        //Acciones si error
                    }
                });
            }
        })
    });

    return {

        init: function () {
            setJQueryValidate(validationData);
            var table = datatables({
                columns,
                url,
                excel: true
            })


            $('.timepicker').timepicker({
                minuteStep: 1,
                showSeconds: true,
                showMeridian: false,
                snapToStep: true
            });

        }
    };

}();

jQuery(document).ready(function () {
    permissions.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});