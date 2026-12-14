<!-- The Modal -->

<div class="modal" id="mCRUD">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Planificar Actividad</h4>
                <button type="button" class="close cerrar">&times;</button>
            </div>
            <form id="formCRUD" role="form" method="post">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    @include('admin.forms.taskGlobal')
                </div>
                <div class="modal-footer">
                    <input class="btn btn-primary submit" type="submit" value="Guardar" />
                    <button type="button" class="btn btn-danger cerrar">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
