<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Gate;
use Illuminate\Http\Request;
use App\Helpers\Paginate;
use Symfony\Component\HttpFoundation\Response;
use Yajra\DataTables\Facades\DataTables;

class AuditLogsController extends Controller
{
    protected $_table = "audit_logs";
    protected $_module = "admin/audit-logs";
    protected $_model = AuditLog::class;
    protected $_title = "Auditoría del Sistema";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $query = AuditLog::query()->select(sprintf('%s.*', (new AuditLog())->table));

            $paginate = Paginate::get($this->_model, $request, $this->_table, []);

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function show(AuditLog $auditLog)
    {
        abort_if(Gate::denies('audit_log_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
