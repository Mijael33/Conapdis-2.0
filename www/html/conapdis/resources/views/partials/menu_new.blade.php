<div id="sidebar" class="c-sidebar c-sidebar-fixed c-sidebar-lg-show">

    <div class="c-sidebar-brand d-md-down-none">
        <a class="c-sidebar-brand-full h4" href="#">
            <img src="{{ asset('images/logo.png') }}" width="154" alt="logo">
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
                    @can('occupation_type_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.occupation-types.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/occupation-types") || request()->is("admin/occupation-types/*") ? "c-active" : "" }}">
                                <i class="fa-fw fab fa-houzz c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.occupationType.title') }}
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
        <!-- @can('employee_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.employees.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/employees") || request()->is("admin/employees/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-people-carry c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.employee.title') }}
                </a>
            </li>
        @endcan -->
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
        @can('building_inspections_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.building-inspections.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/building-inspections") || request()->is("admin/building-inspections/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.building_inspections.title') }}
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
        @can('user_alert_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.user-alerts.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/user-alerts") || request()->is("admin/user-alerts/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-bell c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.userAlert.title') }}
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
                                {{ trans('cruds.taskStatus.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('task_tag_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.task-tags.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/task-tags") || request()->is("admin/task-tags/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-server c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.taskTag.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('task_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.tasks.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/tasks") || request()->is("admin/tasks/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-briefcase c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.task.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('tasks_calendar_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.tasks-calendars.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/tasks-calendars") || request()->is("admin/tasks-calendars/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-calendar c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.tasksCalendar.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan
        @can('guium_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/guide-inspections*") ? "c-show" : "" }} {{ request()->is("admin/guidelabor-insertions*") ? "c-show" : "" }} {{ request()->is("admin/guide-preferential-attentions*") ? "c-show" : "" }} {{ request()->is("admin/guide-worker-registrations*") ? "c-show" : "" }} {{ request()->is("admin/guide-accessibility-reqs*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.guium.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('guide_inspection_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.guide-inspections.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/guide-inspections") || request()->is("admin/guide-inspections/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.guideInspection.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('guidelabor_insertion_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.guidelabor-insertions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/guidelabor-insertions") || request()->is("admin/guidelabor-insertions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.guidelaborInsertion.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('guide_preferential_attention_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.guide-preferential-attentions.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/guide-preferential-attentions") || request()->is("admin/guide-preferential-attentions/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.guidePreferentialAttention.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('guide_worker_registration_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.guide-worker-registrations.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/guide-worker-registrations") || request()->is("admin/guide-worker-registrations/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.guideWorkerRegistration.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('guide_accessibility_req_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.guide-accessibility-reqs.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/guide-accessibility-reqs") || request()->is("admin/guide-accessibility-reqs/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.guideAccessibilityReq.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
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
        @can('expedient_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.expedients.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/expedients") || request()->is("admin/expedients/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    Expedientes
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
        @can('ordering_ballot_access')
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.ordering-ballots.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/ordering-ballots") || request()->is("admin/ordering-ballots/*") ? "c-active" : "" }}">
                    <i class="fa-fw fas fa-cogs c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.orderingBallot.title') }}
                </a>
            </li>
        @endcan
        <!-- @can('content_management_access')
            <li class="c-sidebar-nav-dropdown {{ request()->is("admin/content-categories*") ? "c-show" : "" }} {{ request()->is("admin/content-tags*") ? "c-show" : "" }} {{ request()->is("admin/content-pages*") ? "c-show" : "" }}">
                <a class="c-sidebar-nav-dropdown-toggle" href="#">
                    <i class="fa-fw fas fa-book c-sidebar-nav-icon">

                    </i>
                    {{ trans('cruds.contentManagement.title') }}
                </a>
                <ul class="c-sidebar-nav-dropdown-items">
                    @can('content_category_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.content-categories.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/content-categories") || request()->is("admin/content-categories/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-folder c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.contentCategory.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('content_tag_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.content-tags.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/content-tags") || request()->is("admin/content-tags/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-tags c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.contentTag.title') }}
                            </a>
                        </li>
                    @endcan
                    @can('content_page_access')
                        <li class="c-sidebar-nav-item">
                            <a href="{{ route("admin.content-pages.index") }}" class="c-sidebar-nav-link {{ request()->is("admin/content-pages") || request()->is("admin/content-pages/*") ? "c-active" : "" }}">
                                <i class="fa-fw fas fa-file c-sidebar-nav-icon">

                                </i>
                                {{ trans('cruds.contentPage.title') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
        @endcan -->




        @php($unread = \App\Models\QaTopic::unreadCount())
            <li class="c-sidebar-nav-item">
                <a href="{{ route("admin.messenger.index") }}" class="{{ request()->is("admin/messenger") || request()->is("admin/messenger/*") ? "c-active" : "" }} c-sidebar-nav-link">
                    <i class="c-sidebar-nav-icon fa-fw fa fa-envelope">

                    </i>
                    <span>{{ trans('global.messages') }}</span>
                    @if($unread > 0)
                        <strong>( {{ $unread }} )</strong>
                    @endif

                </a>
            </li>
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
<style>
    .c-sidebar .c-sidebar-brand, .c-sidebar .c-sidebar-header {
        background: #ffffff;
        color: black;
    }
    .c-sidebar-nav.ps {
        overflow: -moz-scrollbars-none;
        -ms-overflow-style: none;
        background-color: #1c3969;
    }
</style>