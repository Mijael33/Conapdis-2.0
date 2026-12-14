<!-- Modal-->
<div class="modal fade" id="mCRUDTerapista" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Asignar Especialista</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-especialista" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="col-md-3" hidden>
                            <div class="form-group ">
                                <input type="hidden" name="id" id="id" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Fecha Disponible:</label>
                                <input type="date" name="date" id="date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Hora:</label>
                                <input type="time" name="hour_specialist" id="hour_specialist" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group fv-plugins-icon-container">
                                <label for="">Especialista</label>
                                <select class="form-control" name="assigned_to_user_id" id="assigned_to_user_id">

                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="btnAddEspecialista">Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
    const today = new Date();

    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    const formattedDate = yyyy + '-' + mm + '-' + dd;
    document.getElementById('date').value = formattedDate;
</script>