var trainigrequirements = function () {

    const buttonsCrud = (id) => {
        return `
        <div class="btn-group" role="group">
            ${btnVer(id, url)}
            ${btnEditar(id, url)}
            ${btnBorrar(id, url, token)}
        </div>
        `
    }

    const columns = [{
        data: 'id',
        name: 'id',
        title: 'ID'
    },
    {
        data: 'created_at',
        name: 'created_at',
        title: 'Fecha',
        render: function (created_at) {
            return moment(created_at).format('DD-MM-YYYY')
        }
    },
    {
        data: 'name',
        name: 'name',
        title: 'Nombre'
    },
    {
        title: 'Acciones',
        'searchable': false,
        data: 'id',
        className: 'text-center',
        render: buttonsCrud
    }
    ]


    return {

        init: function () {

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
    trainigrequirements.init();

    $(document).on('click', '.click-btn2', function () {
        let val = $(this).attr('id')
        $(`#certificate-btn-${val}`).trigger('click')
    })

});