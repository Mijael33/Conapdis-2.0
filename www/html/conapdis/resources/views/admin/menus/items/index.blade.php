@extends('layout.default')
@section('title',__($_title))
@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />


<style>
    .dd-handle:hover {
        background: #e9ecef; /* Opcional: cambia el fondo al pasar el mouse */
    }
    .dd-handle i {
        font-size: 16px; /* Ajusta el tamaño a tu gusto */
        margin-right: 5px; /* Espacio entre el icono y el texto */
        vertical-align: middle; /* Alinea verticalmente el icono con el texto */
    }
    .dd-handle a {
        font-size: 16px; /* Ajusta el tamaño a tu gusto */
        margin-right: 5px; /* Espacio entre el icono y el texto */
        vertical-align: middle; /* Alinea verticalmente el icono con el texto */
    }

    .item-actions {
        display: inline-flex;
        gap: 5px; /* Espaciado entre botones */
    }

    .dd-handle {
        cursor: move; /* Cambia el cursor al estilo de mover */
        background: #f9f9f9; /* Opcional: agrega un fondo para resaltar */
        border: 1px solid #ddd; /* Opcional: borde alrededor */
        padding: 20px;
        border-radius: 4px;
        display: flex;
        align-items: center;
       
    }

</style>
@endsection
@section('content')
    <div class="container">
        <h1 style="text-transform:uppercase">Gestionar Items del Menú: <strong>{{ $menu->name }} </strong></h1>
        
        <div class="card">
            <div class="card-body">
                <div class="btn_item d-flex justify-content-end">
                    <button type="button" class="btn btn-primary mb-5 " id="createMenuItemButton" data-bs-toggle="modal" data-bs-target="#createItemModal">
                        Nuevo Item
                    </button>
                </div>
            <div class="dd" id="nestable-menu" data-menu-id="{{ $menu->id }}">
                <ol class="dd-list">
                    @foreach ($menuItems as $item)
                        <li style="list-style:none;" class="dd-item" data-id="{{ $item->id }}" data-parent-id="{{ $item->parent_id }}">
                            <div class="dd-handle">
                                <i class="{{ $item->icon }}"></i> {{ $item->title }}
                            </div>
                            <div class="item-actions float-end d-flex">  
                                <a style="width:33px" href="#" class="btn btn-sm btn-warning edit-item-btn" data-item-id="{{ $item->id }}" data-bs-toggle="modal" data-bs-target="#editItemModal">
                                    <i class="fas fa-edit fa-sm"></i>
                                </a>
                                <a style="width:33px" href="#" class="btn btn-sm btn-danger delete-item-btn" data-item-id="{{ $item->id }}">
                                    <i class="fas fa-trash fa-sm"></i>
                                </a>
                            </div>
                            @if ($item->children->isNotEmpty())
                            <ol class="dd-list">
                                @foreach ($item->children as $child)
                                <li class="dd-item" data-id="{{ $child->id }}" data-parent-id="{{ $child->parent_id }}">
                                    <div class="dd-handle">
                                        <i class="{{ $child->icon }}"></i> {{ $child->title }}
                                    </div>
                                    <div class="item-actions float-end d-flex"> 
                                        <a style="width:33px" href="#" class="btn btn-sm btn-warning edit-item-btn" data-item-id="{{ $child->id }}" data-bs-toggle="modal" data-bs-target="#editItemModal">
                                            <i class="fas fa-edit fa-sm"></i>
                                        </a>
                                        <a style="width:33px" href="#" class="btn btn-sm btn-danger delete-item-btn" data-item-id="{{ $child->id }}">
                                            <i class="fas fa-trash fa-sm"></i>
                                        </a>
                                    </div>
                                </li>
                                @endforeach
                            </ol>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
    @include('admin.menus.items.modal')
    @include('admin.menus.items.modal_edit')

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        

        $('#cancelButton').on('click', function () {
            $('#createItemModal').modal('hide');
            $('#editItemModal').modal('hide');
        });

        let nestableInstance = $('#nestable-menu').nestable({ maxDepth: 3 });

            nestableInstance.on('change', function (e) {
                const menuId = $(this).data('menu-id');
                const order = $('#nestable-menu').nestable('serialize');
                updateMenuOrder(menuId, order);
            });

        function updateMenuOrder(menuId, order) {
            $.ajax({
                url: `/admin/menus/${menuId}/items/order`,
                method: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    items: order
                },
                success: function (response) {
                    alert('¡Orden actualizado correctamente!');
                },
                error: function (xhr) {
                    console.error('Error al actualizar el orden:', xhr.responseText);
                }
            });
        }

        $('#permissions, #roles, #edit_permissions, #edit_roles').select2({
            placeholder: 'Seleccione...',
            allowClear: true
        });

        $('#create-item-form').on('submit', function (e) {
            e.preventDefault();

            // Datos del formulario
            const formData = $(this).serialize();

            // Enviar solicitud AJAX
            $.ajax({
                url: "{{ route('admin.menus.items.store', $menu->id) }}", 
                method: "POST",
                _token: "{{ csrf_token() }}",
                data: formData,
                success: function (response) {
                    // Muestra un mensaje de éxito
                    alert('Ítem agregado exitosamente.');
                    location.reload();
                    // Opcional: recargar la lista de ítems o limpiar el formulario
                    $('#create-item-form')[0].reset();
                },
                error: function (xhr) {
                    // Manejo de errores
                    alert('Hubo un error al agregar el ítem.');
                    console.error(xhr.responseText);
                }
            });
        });

        $('.edit-item-btn').click(function (event) {
            
            event.stopPropagation();
            nestableInstance.off('change');
            const itemId = $(this).data('item-id');
            $.ajax({
                url: `/admin/menus/items/${itemId}/edit`,
                method: 'GET',
                success: function (response) {
                    var menuItems = response.data.menuItems;
                    console.log(menuItems);
                    $('#menuItemModalLabel').text('Editar Ítem de Menú');
                    $('#edit_item_id').val(menuItems.id);
                    $('#menuItemId').val(menuItems.id);
                    $('#edit_title').val(menuItems.title);
                    $('#edit_url').val(menuItems.url);
                    $('#edit_icon').val(menuItems.icon);
                    $('#edit_order').val(menuItems.order);
                    $('#edit_active').val(menuItems.active);
                    $('#edit_parent_id').val(menuItems.parent_id);
                    $('#edit_open_in_new_tab').prop('checked', !!menuItems.open_in_new_tab);
                    
                    const rolesArray = menuItems.roles ? menuItems.roles.split(',') : [];
                    const permissionsArray = menuItems.permissions ? menuItems.permissions.split(',') : [];

                    $('#roles_edit').val(rolesArray).trigger('change');
                    $('#edit_permissions').val(permissionsArray).trigger('change');

                    $('#permissions, #roles, #edit_permissions, #roles_edit').select2({
                        placeholder: 'Seleccione...',
                        allowClear: true
                    });
                    $('#editItemModal').modal('show'); // Mostrar el modal
                },
                error: function (xhr) {
                    console.error('Error al obtener los datos del ítem:', xhr.responseText);
                }
            });
        });

        
        $('#menuItemForm, #menuItemFormEdit').on('submit', function (e) {
            e.preventDefault();
            const itemId = $('#menuItemId').val();
            const url = itemId
            ? `/admin/menus/${itemId}/items` // Editar (PUT)
            : `/admin/menus/{{ $menu->id }}/items`; // Crear (POST)
            const method = itemId ? 'PUT' : 'POST';
            console.log(method, url)

            $.ajax({
                //url: `/admin/menus/${itemId}/items`,
                //method: 'PUT', // Usar método PUT para actualizar
                //data: formData,
                url: url,
                method: method,
                data: $(this).serialize(),
        success: function (response) {
                    alert('Ítem editado exitosamente.');
                    if(itemId){
            $('#editItemModal').modal('hide');
                    }else{
            $('#createItemModal').modal('hide');
                    }
                    
                    location.reload(); 
                },
                error: function (xhr) {
                    alert('Hubo un error al editar el ítem.');
                    console.error(xhr.responseText);
                }
            });
        });

            $('#editItemModal').on('hidden.bs.modal', function () {
                nestableInstance.on('change', function (e) { 
                    const menuId = $(this).data('menu-id');
                    const order = $('#nestable-menu').nestable('serialize');
                    updateMenuOrder(menuId, order);
                });
            });
        $(document).on('click', '.delete-item-btn', function (e) {
            e.preventDefault();
            const itemId = $(this).data('item-id');
            if (confirm('¿Estás seguro de que deseas eliminar este ítem?')) {
                $.ajax({
                    url: `/admin/menus/items/${itemId}`,
                    method: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function (response) {
                        alert('Ítem eliminado exitosamente.');
                        location.reload(); // Recargar la página para ver los cambios
                    },
                    error: function (xhr) {
                        alert('Hubo un error al eliminar el ítem.');
                        console.error(xhr.responseText);
                    }
                });
            }
        });

        $('#createMenuItemButton').on('click', function () {
            // Cambiar título y limpiar formulario
            $('#menuItemModalLabel').text('Crear Nuevo Ítem de Menú');
            $('#menuItemForm').trigger('reset');
            $('#menuItemId').val(''); // Asegúrate de que el campo oculto esté vacío
            $('#menuItemSubmitButton').text('Crear'); // Cambiar texto del botón
            $('#permissions_create, #roles_create').select2({
                placeholder: 'Seleccione...',
                allowClear: true
            });
            $('#createItemModal').modal('show'); // Mostrar el modal
        });

        $('#roles_create').select2();
        $('#roles_edit').select2();

    $(document).ready(function() {
        
        $('#select-all-roles').click(function() {
            if ($(this).is(':checked')) {
                $('#roles_create option').prop('selected', true);
            } else {
                $('#roles_create option').prop('selected', false);
            }
            $('#roles_create').trigger('change'); // Actualizar el select2 si lo estás utilizando
        });

        $('#select-all-roles_edit').click(function() {
            if ($(this).is(':checked')) {
                $('#roles_edit option').prop('selected', true);
            } else {
                $('#roles_edit option').prop('selected', false);
            }
            $('#roles_edit').trigger('change'); // Actualizar el select2 si lo estás utilizando
        });
    });


    });
</script>

@endsection

