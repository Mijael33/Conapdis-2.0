<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Role;
use App\Models\User;
use App\Models\Busine;
use Barryvdh\DomPDF\PDF;
use App\Models\SanctioningTicket;
use Illuminate\Support\Facades\DB;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use App\Models\SanctioningTicketArticle;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\SanctioningTicketResource;

class SanctioningTicketsApiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        return response()->json($user);
        $busine = $user->busine ?? null;
        $busine_id = $busine ? $busine->id : null;

        return SanctioningTicketResource::collection(
            SanctioningTicket::with(['empresa', 'fosUser'])
                ->where('busine_id', $busine_id)
                ->get()
        );
        return SanctioningTicketResource::collection($query->get());
        //return SanctioningTicketResource::collection(SanctioningTicket::with(['empresa', 'fosUser'])->where('busine_id', $busine_id)->get());
    }
    public function show($id)
    {
           return SanctioningTicketResource::collection(
            SanctioningTicket::with(['empresa', 'fosUser'])
                ->where('busine_id', $id)
                ->get()
        );
        return SanctioningTicketResource::collection($query->get());
        /* $data    =   [];

        $pdf = \PDF::loadView('admin.pdf.boleta_sancionatoria_1', $data);
        return $pdf->download('boleta.pdf'); */
    }
    public function downloadSanctioningTicket($id)
    {
        $data = SanctioningTicket::with(['empresa', 'fosUser'])->find($id);
        $total = GuidelaborInsertion::where('guide_inspection_id', $data->guide_inspection_id)->first();
        $rolePresidenta = Role::where('slug', 'presidenta')->first();
        $user = User::where('role_id', $rolePresidenta->id)->first();

        $pdf = \PDF::loadView('admin.pdf.boleta_sancionatoria_1', compact('data', 'total', 'user'));
        return $pdf->download('boleta.pdf');
    }
    public function downloadSanctioningTicketTwo($id)
    {
        $data = SanctioningTicket::with(['empresa', 'fosUser'])->find($id);
    
        $datadetail = SanctioningTicketArticle::where('sanctioning_ticket_id', $id)->get();
        $rolePresidenta = Role::where('slug', 'presidenta')->first();
        
        $user = User::where('role_id', $rolePresidenta->id)->first();

        $pdf = \PDF::loadView('admin.pdf.boleta_sancionatoria_2', compact('data', 'datadetail', 'user'));
        return $pdf->download('boleta_2.pdf');
    }
}
