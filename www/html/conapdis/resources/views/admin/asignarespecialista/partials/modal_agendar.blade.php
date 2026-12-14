<!-- Modal para agendar especialista -->
<div class="modal fade" id="modalAgendarEspecialista" tabindex="-1" role="dialog" aria-labelledby="modalAgendarEspecialistaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header align-items-center">
                <h5 class="modal-title" id="modalAgendarEspecialistaLabel">
                    <i class="fas fa-calendar-plus mr-2"></i> Agendar Especialista
                </h5>
                <button type="button" class="btn-close close-modal ms-2" aria-label="Cerrar" style="background: none; border: none; font-size: 1.5rem; color: #fff; opacity: 0.8;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="form-agendar-especialista">
                <div class="modal-body">
                    <input class="form-control" type="text" name="id" id="id" hidden>
                    <input type="text" class="form-control" name="gf_result_case_id"  value="{{ optional($gfampcdadvices->resultcase)->id }}" hidden>
                    <input type="text" class="form-control" name="is_attention"  value="{{ optional($gfampcdadvices->resultcase)->is_required_team_discussion }}" hidden>
                     <input type="hidden" name="user_id" id="user_id_et" value="{{Auth::user()->id}}" hidden>
                     <input type="hidden" class="form-control" name="gfam_pcd_advice_id" id="gfam_pcd_advice_id_et" value="{{ optional($gfampcdadvices)->id }}" hidden>
                    <div class="form-group">
                        <label for="fecha">Fecha seleccionada</label>
                        <input type="text" class="form-control" id="date" name="date" readonly>
                    </div>
                    <div class="form-group">
                        <label for="hour_specialist">Hora</label>
                        <select class="form-control" id="hour_specialist" name="hour_specialist" required>
                            <option value="">Seleccione...</option>
                            <option value="08:00">08:00 am</option>
                            <option value="09:00">09:00 am</option>
                            <option value="10:00">10:00 am</option>
                            <option value="11:00">11:00 am</option>
                            <option value="12:00">12:00 pm</option>
                            <option value="13:00">01:00 pm</option>
                            <option value="14:00">02:00 pm</option>
                            <option value="15:00">03:00 pm</option>
                            <option value="16:00">04:00 pm</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modal_tipo_especialidad">Tipo de Especialidad</label>
                        <select class="form-control" id="modal_tipo_especialidad" name="specialist" required>
                            <option value="">Seleccione...</option>
                            @foreach($tiposEspecialistas as $key => $especialista)
                                <option value="{{ $key }}">{{ $especialista }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="modal_especialista_registrado">Especialista</label>
                        <select class="form-control" id="assigned_to_user_id" name="assigned_to_user_id" required>
                            <option value="">Seleccione...</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border close-modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Agendar</button>
                </div>
            </form>
        </div>
    </div>
</div>
