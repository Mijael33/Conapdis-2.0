<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\Ortesis;
use App\Models\Protesis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrtesisProtesisApiController extends Controller
{
    // Ortesis
    public function indexOrtesis() {
        return response()->json(Ortesis::all());
    }
    public function storeOrtesis(Request $request) {
        $ortesis = Ortesis::create($request->only('name'));
        return response()->json($ortesis, 201);
    }
    public function showOrtesis($id) {
        return response()->json(Ortesis::findOrFail($id));
    }
    public function updateOrtesis(Request $request, $id) {
        $ortesis = Ortesis::findOrFail($id);
        $ortesis->update($request->only('name'));
        return response()->json($ortesis);
    }
    public function destroyOrtesis($id) {
        Ortesis::destroy($id);
        return response()->json(null, 204);
    }

    // Protesis
    public function indexProtesis() {
        return response()->json(Protesis::all());
    }
    public function storeProtesis(Request $request) {
        $protesis = Protesis::create($request->only('name'));
        return response()->json($protesis, 201);
    }
    public function showProtesis($id) {
        return response()->json(Protesis::findOrFail($id));
    }
    public function updateProtesis(Request $request, $id) {
        $protesis = Protesis::findOrFail($id);
        $protesis->update($request->only('name'));
        return response()->json($protesis);
    }
    public function destroyProtesis($id) {
        Protesis::destroy($id);
        return response()->json(null, 204);
    }
}
