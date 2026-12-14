<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CertificateAbi;
use App\Models\GuideInspection;
use PDF;

class PdfController extends Controller
{
    public function certificadoAbi($id)
    {
        $certAbi            =   CertificateAbi::find($id);
        $guiaIns            =   GuideInspection::where('busine_id', $certAbi->busine->id)->first();

        $pdf = \PDF::loadView('admin.certificateAbis.showCert', compact('certAbi', 'guiaIns'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download("certificadoAbi.pdf");
    }
}
