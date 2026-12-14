<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class AddNameToPermissions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //1
        Permission::where('title', 'user_management_access')->update([
            'name'          =>      'Usuarios: Accesos a modulos de usuarios',
            'description'   =>      'Accesos a la gestion de usuarios'
        ]);
        //2
        Permission::where('title', 'permission_create')->update([
            'name'          =>      'Permisos: Crear Permiso',
            'description'   =>      'Opción para crear permisos'
        ]);
        //3
        Permission::where('title', 'permission_edit')->update([
            'name'          =>      'Permisos: Editar Permiso',
            'description'   =>      'Opción para editar permisos'
        ]);
        //4
        Permission::where('title', 'permission_show')->update([
            'name'          =>      'Permisos: Ver Permiso',
            'description'   =>      'Opción para ver permisos'
        ]);
        //5
        Permission::where('title', 'permission_delete')->update([
            'name'          =>      'Permisos: Eliminar Permiso',
            'description'   =>      'Opción para eliminar permisos'
        ]);
        //6
        Permission::where('title', 'permission_access')->update([
            'name'          =>      'Permisos: Accesso a Permisos',
            'description'   =>      'Opción para ingresar al modulo de permisos'
        ]);
        //7
        Permission::where('title', 'role_create')->update([
            'name'          =>      'Roles: Crear Rol',
            'description'   =>      'Opción para crear nuevo rol'
        ]);
        //8
        Permission::where('title', 'role_edit')->update([
            'name'          =>      'Roles: Editar Rol',
            'description'   =>      'Opción para editar permisos'
        ]);
        //9
        Permission::where('title', 'role_show')->update([
            'name'          =>      'Roles: Ver Rol',
            'description'   =>      'Opción para ver roles'
        ]);
        //10
        Permission::where('title', 'role_delete')->update([
            'name'          =>      'Roles: Eliminar Rol',
            'description'   =>      'Opción para eliminar roles'
        ]);
        //11
        Permission::where('title', 'role_access')->update([
            'name'          =>      'Roles: Acceso a Roles',
            'description'   =>      'Opción para ingresar al modulo de roles'
        ]);
        //12
        Permission::where('title', 'user_create')->update([
            'name'          =>      'Usuarios: Crear Usuarios',
            'description'   =>      'Opción para crear usuarios'
        ]);
        //13
        Permission::where('title', 'user_edit')->update([
            'name'          =>      'Usuarios: Editar Usuarios',
            'description'   =>      'Opción para editar usuarios'
        ]);
        //14
        Permission::where('title', 'user_show')->update([
            'name'          =>      'Usuarios: Ver Usuario',
            'description'   =>      'Opción para ver usuarios'
        ]);
        //15
        Permission::where('title', 'user_delete')->update([
            'name'          =>      'Usuarios: Eliminar Usuario',
            'description'   =>      'Opción para eliminar usuarios'
        ]);
        //16
        Permission::where('title', 'user_access')->update([
            'name'          =>      'Usuarios: Acceso al modulo de Usuarios',
            'description'   =>      'Opción para ver usuarios'
        ]);
        
        //39
        Permission::where('title', 'audit_log_show')->update([
            'name'          =>      'Auditoria: Ver Auditoria',
            'description'   =>      'Opción para ver auditoria'
        ]);
        //40
        Permission::where('title', 'audit_log_access')->update([
            'name'          =>      'Auditoria: Acceder al modulo de Auditoria',
            'description'   =>      'Opción para ingresar a la gestión de auditoria '
        ]);
        
        //41
        Permission::where('title', 'user_alert_create')->update([
            'name'          =>      'Usuarios: Crear Alerta',
            'description'   =>      'Opción para crear alerta'
        ]);
        //42
        Permission::where('title', 'user_alert_show')->update([
            'name'          =>      'Usuarios: Mostrar Alerta',
            'description'   =>      'Opción para mostrar alerta'
        ]);
        //43
        Permission::where('title', 'user_alert_delete')->update([
            'name'          =>      'Usuarios: Eliminar Alerta',
            'description'   =>      'Opción para eliminar alerta'
        ]);
        //44
        Permission::where('title', 'user_alert_access')->update([
            'name'          =>      'Usuarios: Acceder al modulo de Alertas',
            'description'   =>      'Opción para ingresar a la gestión de alerta '
        ]);
        //45
        Permission::where('title', 'task_management_access')->update([
            'name'          =>      'Tareas: Acceder al modulo de Tareas',
            'description'   =>      'Opción para ingresar a la gestión de tareas '
        ]);
        //46
        Permission::where('title', 'task_status_create')->update([
            'name'          =>      'Tareas: Crear Estado',
            'description'   =>      'Opción para crear tareas'
        ]);
        //47
        Permission::where('title', 'task_status_edit')->update([
            'name'          =>      'Tareas: Editar Estado',
            'description'   =>      'Opción para editar estado'
        ]);
        //48
        Permission::where('title', 'task_status_show')->update([
            'name'          =>      'Tareas: Mostrar Estado',
            'description'   =>      'Opción para mostrar estado'
        ]);
        //49
        Permission::where('title', 'task_status_delete')->update([
            'name'          =>      'Tareas: Eliminar Estado',
            'description'   =>      'Opción para eliminar estado'
        ]);
        //50
        Permission::where('title', 'task_status_access')->update([
            'name'          =>      'Tareas: Acceder al modulo de Estados',
            'description'   =>      'Opción para ingresar a la gestión de estados'
        ]);
        //51
        Permission::where('title', 'task_tag_create')->update([
            'name'          =>      'Tareas: Crear Etiquetas',
            'description'   =>      'Opción para eliminar etiqueta'
        ]);
        //52
        Permission::where('title', 'task_tag_edit')->update([
            'name'          =>      'Tareas: Editar Etiquetas',
            'description'   =>      'Opción para editar etiqueta'
        ]);
        //53
        Permission::where('title', 'task_tag_show')->update([
            'name'          =>      'Tareas: Mostrar Etiquetas',
            'description'   =>      'Opción para mostrar etiqueta'
        ]);
        //54
        Permission::where('title', 'task_tag_delete')->update([
            'name'          =>      'Tareas: Eliminar Etiquetas',
            'description'   =>      'Opción para eliminar etiqueta'
        ]);
        //55
        Permission::where('title', 'task_tag_access')->update([
            'name'          =>      'Tareas: Acceder al modulo de Etiquetas',
            'description'   =>      'Opción para ingresar a la gestión de etiqueta'
        ]);
        //56
        Permission::where('title', 'task_create')->update([
            'name'          =>      'Tareas: Crear Tarea',
            'description'   =>      'Opción para eliminar tarea'
        ]);
        //57
        Permission::where('title', 'task_edit')->update([
            'name'          =>      'Tareas: Editar Tarea',
            'description'   =>      'Opción para editar tarea'
        ]);
        //58
        Permission::where('title', 'task_show')->update([
            'name'          =>      'Tareas: Mostrar Tarea',
            'description'   =>      'Opción para editar mostrar'
        ]);
        //59
        Permission::where('title', 'task_delete')->update([
            'name'          =>      'Tareas: Eliminar Tarea',
            'description'   =>      'Opción para eliminar tarea'
        ]);
        //60
        Permission::where('title', 'task_access')->update([
            'name'          =>      'Tareas: Acceder al modulo de Tarea',
            'description'   =>      'Opción para ingresar a la gestión de tarea'
        ]);

        ///////////////************************************////////////////////////

        //61
        Permission::where('title', 'tasks_calendar_access')->update([
            'name'          =>      'Tareas: Acceder al modulo de Calendario',
            'description'   =>      'Opción para ingresar a la gestión de calendario'
        ]);
       
       
        //30
        Permission::where('title', 'state_create')->update([
            'name'          =>      'Estado: Crear Estado',
            'description'   =>      'Opción para crear estado'
        ]);
        //31
        Permission::where('title', 'state_edit')->update([
            'name'          =>      'Estado: Editar Estado',
            'description'   =>      'Opción para editar estado'
        ]);
        //32
        Permission::where('title', 'state_show')->update([
            'name'          =>      'Estado: Mostrar Estado',
            'description'   =>      'Opción para mostrar estado'
        ]);
        //33
        Permission::where('title', 'state_delete')->update([
            'name'          =>      'Estado: Eliminar Estado',
            'description'   =>      'Opción para eliminar estado'
        ]);
        //34
        Permission::where('title', 'state_access')->update([
            'name'          =>      'Estado: Acceder al modulo de Estado',
            'description'   =>      'Opción para ingresar a la gestión de estado'
        ]);
        //35
        Permission::where('title', 'country_create')->update([
            'name'          =>      'Pais: Crear Pais',
            'description'   =>      'Opción para crear pais'
        ]);
        //36
        Permission::where('title', 'country_edit')->update([
            'name'          =>      'Pais: Editar Pais',
            'description'   =>      'Opción para editar pais'
        ]);
        //37
        Permission::where('title', 'country_show')->update([
            'name'          =>      'Pais: Mostrar Pais',
            'description'   =>      'Opción para mostrar pais'
        ]);
        //38
        Permission::where('title', 'country_delete')->update([
            'name'          =>      'Pais: Eliminar Pais',
            'description'   =>      'Opción para eliminar pais'
        ]);
        //39
        Permission::where('title', 'country_access')->update([
            'name'          =>      'Pais: Acceder al modulo de Pais',
            'description'   =>      'Opción para ingresar a la gestión de pais'
        ]);
        //40
        Permission::where('title', 'municipality_create')->update([
            'name'          =>      'Municipio: Crear Municipio',
            'description'   =>      'Opción para crear municipio'
        ]);
        
/**************************************************************************************************** */

        //41
        Permission::where('title', 'municipality_edit')->update([
            'name'          =>      'Municipio: Editar Municipio',
            'description'   =>      'Opción para editar municipio'
        ]);
        //42
        Permission::where('title', 'municipality_show')->update([
            'name'          =>      'Municipio: Mostrar Municipio',
            'description'   =>      'Opción para mostrar municipio'
        ]);
        //43
        Permission::where('title', 'municipality_delete')->update([
            'name'          =>      'Municipio: Eliminar Municipio',
            'description'   =>      'Opción para eliminar municipio'
        ]);
        //44
        Permission::where('title', 'municipality_access')->update([
            'name'          =>      'Municipio: Acceder al modulo de Municipio',
            'description'   =>      'Opción para ingresar a la gestión de municipio '
        ]);

    }
}
