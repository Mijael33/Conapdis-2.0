<!-- Modal-->
<div class="modal fade" id="mCRUDApproved" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Aprobar Solicitud de Formación y Requerimientos</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-approved" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="col-md-3" hidden>
                            <div class="form-group ">
                                <input type="hidden" name="id" id="id_quote" class="form-control" value="">
                                <input type="hidden" name="gform_training_request_id" id="gform_training_request_id" class="form-control" value="">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Respuesta a la Solicitud</label>
                                <select name="request_response" id="request_response" class="form-control" onchange="handleChange('observer','ocultar')">
                                    <option value="">Seleccione...</option>
                                    <option value="Aceptada">Aceptada</option>
                                    <option value="Negada">Negada</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Fecha</label>
                                <input type="date" name="confirmation_date" id="confirmation_date" class="form-control" value="" id="" >
                            </div>
                        </div>
                        <div class="col-md-6 ocultar">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Lugar</label>
                                <input type="text" name="place" id="place" class="form-control" value="" id="" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 ocultar">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Hora</label>
                                <input type="time" name="time" id="time" class="form-control" value="" id="" readonly>
                            </div>
                        </div>
                        <div class="col-md-6 ocultar">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Facilitador Responsable</label>
                                <input type="text" name="first_name_facilitator" id="first_name_facilitator" class="form-control" value="" id="">
                            </div>
                        </div>
                        <div class="col-md-6 ocultar">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Cédula Facilitador</label>
                                <input type="number" name="id_facilitator" id="id_facilitator" class="form-control cedula" value="" id="">
                            </div>
                        </div>
                        <div id="observer" class="col-md-12" style="display:none">
                            <div class="form-group">
                                <label for="">Observación</label>
                                <textarea type="text" name="observations" id="observations" placeholder="Observación" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6 ocultar">
                            <div class="form-group">
                                <label class="col-12" style="font-size: x-large;font-weight: 500;">Requerimientos</label>
                            </div>
                        </div><br>
                        <div class="col-md-12">

                            <div class="checkbox-container">
                                <div class="checkbox-item">
                                    <div id="contenedor-checkboxes">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>

                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-light-success font-weight-bold" id="btnApproved">Guardar</button>
            </div>
        </div>
    </div>
</div>
<style>
    .custom-checkbox {
        /* Estilos para el checkbox */
        display: inline-block;
        vertical-align: middle;
        width: 20px;
        height: 20px;
        background-color: #eee;
        border: 1px solid #ccc;
        border-radius: 10px;
        margin-right: 3px;
    }

    .custom-checkbox:checked {
        /* Estilos para el checkbox marcado */
        background-color: #2196F3;
    }

    .checkbox-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        /* Columnas de al menos 100px, ajustándose al contenido */
        gap: 20px;
    }

    .checkbox-item {
        display: flex;
        align-items: center;
        background-color: #f0f0f0;
        padding: 10px;
        border-radius: 5px;
    }

    label {
        margin-right: 15px;
        /* Ajusta el valor del margen según tus necesidades */
    }

    /* Estilos modernos para la modal */
    .modal-content {
        border-radius: 1.25rem;
        box-shadow: 0 4px 24px rgba(60,72,88,.13);
    }

    .modal-header {
        border-top-left-radius: 1.25rem;
        border-top-right-radius: 1.25rem;
        background: linear-gradient(90deg, #3182ce 0%, #63b3ed 100%);
        color: #fff;
        border-bottom: none;
        padding-top: 1.2rem;
        padding-bottom: 1.2rem;
    }

    .modal-title {
        font-weight: 600;
        font-size: 1.35rem;
        letter-spacing: -0.5px;
    }

    .modal-footer {
        border-bottom-left-radius: 1.25rem;
        border-bottom-right-radius: 1.25rem;
        border-top: none;
    }

    @media (max-width: 900px) {
        .modal-dialog { max-width: 98vw; margin: 0.5rem auto; }
    }

    @media (max-width: 600px) {
        .modal-dialog { max-width: 98vw; margin: 0.5rem auto; }
        .modal-title { font-size: 1.1rem; }
    }
</style>