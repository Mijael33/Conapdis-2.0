        @can('super-admin')
        <li class="c-sidebar-nav-item">
            <a href="{{ route('admin.template-config.index') }}" class="c-sidebar-nav-link {{ request()->is('admin/template-config') ? 'c-active' : '' }}">
                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon"></i>
                Configuración de Plantillas
            </a>
        </li>
        @endcan
<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full h4" href="#">
            {{ trans('panel.site_title') }}
        </a>
    </div>

    <ul class="c-sidebar-nav">
        
        <li class="c-sidebar-nav-item">
            <a href="{{ route("admin.home") }}" class="c-sidebar-nav-link">
                <i class="c-sidebar-nav-icon fas fa-fw fa-tachometer-alt">

                </i>
                {{ trans('global.dashboard') }}
            </a>
        </li>

        <li class="c-sidebar-nav-item">
            <a href="{{ route('incidencias.index') }}" class="c-sidebar-nav-link {{ request()->is('incidencias') || request()->is('incidencias/*') ? 'c-active' : '' }}">
                <i class="fa-fw fas fa-life-ring c-sidebar-nav-icon"></i>
                Incidencias
            </a>
        </li>

        @if(auth()->user() && auth()->user()->is_admin)
            <li class="c-sidebar-nav-item">
                <a href="{{ route('admin.incidencias.index') }}" class="c-sidebar-nav-link {{ request()->is('admin/incidencias') || request()->is('admin/incidencias/*') ? 'c-active' : '' }}">
                    <i class="fa-fw fas fa-tools c-sidebar-nav-icon"></i>
                    Incidencias (Admin)
                </a>
            </li>
        @endif
        @can('user_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/permissions*") ? "c-show" : "" }} {{ request()->is("admin/roles*") ? "c-show" : "" }} {{ request()->is("admin/users*") ? "c-show" : "" }} {{ request()->is("admin/audit-logs*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-users c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('permission_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.permissions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/permissions") || request()->is("admin/permissions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-unlock-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.permission.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('role_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.roles.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/roles") || request()->is("admin/roles/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.role.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.users.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/users") || request()->is("admin/users/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.user.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('audit_log_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.audit-logs.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/audit-logs") || request()->is("admin/audit-logs/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.auditLog.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('setting_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/positions*") ? "c-show" : "" }} {{ request()->is("admin/user-types*") ? "c-show" : "" }} {{ request()->is("admin/economic-activies*") ? "c-show" : "" }} {{ request()->is("admin/economic-sectors*") ? "c-show" : "" }} {{ request()->is("admin/company-types*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.setting.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('position_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.positions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/positions") || request()->is("admin/positions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-crosshairs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.position.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('user_type_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.user-types.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/user-types") || request()->is("admin/user-types/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-user-cog c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.userType.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('economic_activy_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.economic-activies.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/economic-activies") || request()->is("admin/economic-activies/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-chart-line c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.economicActivy.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('economic_sector_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.economic-sectors.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/economic-sectors") || request()->is("admin/economic-sectors/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-puzzle-piece c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.economicSector.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('company_type_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.company-types.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/company-types") || request()->is("admin/company-types/*") ? "c-active" : "" }}">
                                <i class="fa-fw far fa-building c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.companyType.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('expedient_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.expedients.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/expedients") || request()->is("admin/expedients/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                Expedientes
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('location_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/countries*") ? "c-show" : "" }} {{ request()->is("admin/states*") ? "c-show" : "" }} {{ request()->is("admin/municipalities*") ? "c-show" : "" }} {{ request()->is("admin/parishes*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-globe c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.location.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('country_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.countries.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/countries") || request()->is("admin/countries/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-globe-americas c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.country.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('state_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.states.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/states") || request()->is("admin/states/*") ? "c-active" : "" }}">
                                <i class="fa-fw far fa-compass c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.state.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('municipality_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.municipalities.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/municipalities") || request()->is("admin/municipalities/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-map-marked-alt c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.municipality.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('parish_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.parishes.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/parishes") || request()->is("admin/parishes/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-parking c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.parish.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('inspeccion_unit_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.inspeccion-units.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inspeccion-units") || request()->is("admin/inspeccion-units/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-chalkboard-teacher c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.inspeccionUnit.title') }}
                </a>
            </li>
        @endcan
        @can('inspection_request_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.inspection-requests.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/inspection-requests") || request()->is("admin/inspection-requests/*") ? "c-active" : "" }}">
                    <i class="fa-fw fab fa-accessible-icon c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.inspectionRequest.title') }}
                </a>
            </li>
        @endcan
        @can('document_requirement_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.document-requirements.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/document-requirements") || request()->is("admin/document-requirements/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-file-signature c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.documentRequirement.title') }}
                </a>
            </li>
        @endcan
        @can('busine_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.busines.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/busines") || request()->is("admin/busines/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.busine.title') }}
                </a>
            </li>
        @endcan
        @can('document_bussine_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.document-bussines.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/document-bussines") || request()->is("admin/document-bussines/*") ? "c-active" : "" }}">
                    <i class="fa-fw far fa-id-card c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.documentBussine.title') }}
                </a>
            </li>
        @endcan
        @can('building_inspections_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.building-inspections.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/building-inspections") || request()->is("admin/building-inspections/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.building_inspections.title') }}
                </a>
            </li>
        @endcan
        @can('ordering_ballot_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.ordering-ballots.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/ordering-ballots") || request()->is("admin/ordering-ballots/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.orderingBallot.title') }}
                </a>
            </li>
        @endcan
        @can('act_of_compliance_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.act-of-compliances.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/act-of-compliances") || request()->is("admin/act-of-compliances/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.actOfCompliance.title') }}
                </a>
            </li>
        @endcan
        @can('certificate_abi_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.certificate-abis.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/certificate-abis") || request()->is("admin/certificate-abis/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.certificateAbi.title') }}
                </a>
            </li>
        @endcan
        @can('task_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/task-statuses*") ? "c-show" : "" }} {{ request()->is("admin/task-tags*") ? "c-show" : "" }} {{ request()->is("admin/tasks*") ? "c-show" : "" }} {{ request()->is("admin/tasks-calendars*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-list c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.taskManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('task_status_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.task-statuses.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/task-statuses") || request()->is("admin/task-statuses/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-server c-sidebar-nav-icon">

                                </i>
                                Status
                            </a>
                        </li>
                    @endcan
                    @can('task_tag_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.task-tags.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/task-tags") || request()->is("admin/task-tags/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-server c-sidebar-nav-icon">

                                </i>
                                Tipo de Actividad
                            </a>
                        </li>
                    @endcan
                    @can('task_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.tasks.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/tasks") || request()->is("admin/tasks/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                Planificar Actividad
                            </a>
                        </li>
                    @endcan
                    @can('tasks_calendar_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.tasks-calendars.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/tasks-calendars") || request()->is("admin/tasks-calendars/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-calendar c-sidebar-nav-icon">

                                </i>
                                Calendario de Actividad
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        
        
        
        
        
            @if(file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php')))
                @can('profile_password_edit')
                    <li class="c-sidebar-nav-item">
                        <a class="c-sidebar-nav-link {{ request()->is('profile/password') || request()->is('profile/password/*') ? 'c-active' : '' }}" href="{{ route('profile.password.edit') }}">
                            <i class="fa-fw fas fa-key c-sidebar-nav-icon">
                            </i>
                            {{ trans('global.change_password') }}
                        </a>
                    </li>
                @endcan
            @endif
            <li class="c-sidebar-nav-item">
                <a href="#" class="c-sidebar-nav-link" onclick="event.preventDefault(); document.getElementById('logoutform').submit();">
                    <i class="c-sidebar-nav-icon fas fa-fw fa-sign-out-alt">

                    </i>
                    {{ trans('global.logout') }}
                </a>
            </li>
            
    </ul>

</div>