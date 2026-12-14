<!-- Modal-->
<div class="modal fade" id="mCRUDCita" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Agregar Cita</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-cita" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="col-md-3" hidden>
                            <div class="form-group ">
                                <input type="hidden" name="id" id="id_quote" class="form-control" value="">
                                <input type="hidden" name="gfam_pcd_advices_id" id="gfam_pcd_advices_id_cita" class="form-control" value="{{ ($obj->pcd) ? $obj->pcd->id : '' }}">
                                <input type="hidden" name="tab" id="tab2" placeholder="Id" class="form-control" value="tab3">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Fecha</label>
                                <input type="date" name="date" id="date_quotes" class="form-control" value="" id="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group fv-plugins-icon-container">
                                <label class="col-12">Hora</label>
                                <input type="time" name="hour" id="hour_quotes" class="form-control" value="" id="" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Titulo</label>
                                <input type="text" name="title" id="title" required placeholder="Titulo" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="">Trabajador Social</label>
                                <select type="select" name="social_worker_id" id="social_worker_id" required placeholder="Asignar Trabajador Social" class="form-control">
                                    <option value="">Seleccione...</option>
                                    @foreach($socialworker as $social)
                                        <option value="{{$social->id}}">{{ $social->first_name }} {{ $social->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Descripción</label>
                                <textarea type="text" name="type_appoinment" id="type_appoinment" required placeholder="Descripción" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-danger font-weight-bold" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="btnSaveCita">Guardar</button>
            </div>
        </div>
    </div>
</div>