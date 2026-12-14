
<div class="modal fade" id="editItemModal" tabindex="-1" aria-labelledby="menuItemModalLabel">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="menuItemFormEdit">
                @csrf
                <div class="modal-body">
                        <div class="modal-header">
                            <h5 class="modal-title" id="menuItemModalLabel"></h5>
                            <button type="button" class="close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close">
                                <i aria-hidden="true" class="ki ki-close"></i>
                            </button>
                        </div>
                        
                            @method('PUT')
                            <input type="hidden" id="menuItemId" name="menuItemId">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_title" class="form-label">Título</label>
                                <input type="text" id="edit_title" name="title" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_url" class="form-label">URL</label>
                                <input type="text" id="edit_url" name="url" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_icon" class="form-label">Ícono</label>
                                <input type="text" id="edit_icon" name="icon" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-center" style="gap:10px;">
                                <div>
                                    <label class="form-label" for="edit_open_in_new_tab">Abrir en nueva pestaña</label><br>
                                    <input type="checkbox" id="edit_open_in_new_tab" name="open_in_new_tab" value="1">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_order" class="form-label">Orden</label>
                                <input type="number" id="edit_order" name="order" class="form-control" value="0" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_parent_id" class="form-label">Ítem Padre</label>
                                <select id="edit_parent_id" name="parent_id" class="form-control">
                                    <option value="">Ninguno</option>
                                    @foreach ($menuItems as $item)
                                        <option value="{{ $item->id }}">{{ $item->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_active" class="form-label">Activo</label>
                                <select id="edit_active" name="active" class="form-control">
                                    <option value="1">Sí</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_roles" class="form-label">Roles</label>
                                <input type="checkbox" id="select-all-roles_edit"> Seleccionar todos
                                <select name="roles[]" id="roles_edit" class="form-control roles_create" multiple style="width:100%">
                                    @foreach ($roles as $rol)
                                        <option value="{{ $rol->slug }}">{{ $rol->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_permissions" class="form-label">Permisos</label>
                                <select name="permissions[]" id="edit_permissions" class="form-control" multiple style="width:100%">
                                    @foreach ($permissions as $permission)
                                        <option value="{{ $permission->name }}">{{ $permission->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-primary font-weight-bold" data-bs-dismiss="modal" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="menuItemSubmitButton">
                                @if (isset($item))
                                    Guardar Cambios
                                @else
                                    Crear
                                @endif
                            </button>
                        </div>
                </div>
            </form>
        </div>
    </div>
</div>