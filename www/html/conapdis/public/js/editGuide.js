function getData(wizardStep){
    $.ajax({
        url: "/admin/building-inspections/getDatos/admin",
        data: {
            'steep'                 : wizardStep,
            'id'                    : $( "#id_guide").val(),
        },
        method: "GET",
        success: function(response) {

            var form = '';

            switch(wizardStep){
                case 1:
                    form = "#datosAdmin";
                break;
                case 2:
                    form = "#atencionPreferencial";
                break;
                case 3:                  
                    form = "#registroTrabajador";
                    
                    if(response.list && response.list.ha_informado_conapdis == 'si'){
                        $('#select').show();
                        $('#periodo_si').show();
                        $('#periodo_id').val(response.list.periodo_id);
                        
                    }
                break;
                case 4:      
                    form = "#datosRegistro";
                break;
                case 5:       
                    form = "#observaciones";
                break;
        
            }
            PopulateForm(form, response.list);
        },
        error: function () {
            //Acciones si error
        }
    });
}

var PopulateForm = function(frm, data){

    $.each(data, function(key, value){

        var $ctrl = $('[name='+key+']', frm);

        if(value != null){

            //value = value.trim();

        }       

        switch($ctrl.attr("type"))

        {

            case "file":

                //$ctrl.val(value);

            break;

            case "text" :

            case "hidden":

            case "email":

            case "tel":

                $ctrl.val(value);

            break;

            case "date":

                var d = new Date(value);

                $ctrl.val(d.getFullYear() + '-' + (d.getMonth() + 1) + '-' + d.getDate());

            break;

            case "radio" : case "checkbox":

                $ctrl.each(function(){

                       if($(this).attr('value') == value) {  $(this).attr("checked",value); }

                   });

            break;

            case "select":


                $('#' + $ctrl.attr("id")).val(value).trigger('change');



            break;

            default:
               
                $('#' + $ctrl.attr("id")).val(value).trigger('change');

        }

    });



};

