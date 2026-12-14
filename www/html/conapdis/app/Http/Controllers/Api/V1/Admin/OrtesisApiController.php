<?php
namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\Ortesis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrtesisApiController extends Controller
{
    // Ortesis
    public function index() {
        return response()->json(Ortesis::all());
    }
    public function store(Request $request) {
        $ortesis = Ortesis::create($request->only('name'));
        return response()->json($ortesis, 201);
    }
    public function show($id) {
        return response()->json(Ortesis::findOrFail($id));
    }
    public function update(Request $request, $id) {
        $ortesis = Ortesis::findOrFail($id);
        $ortesis->update($request->only('name'));
        return response()->json($ortesis);
    }
    public function destroy($id) {
        Ortesis::destroy($id);
        return response()->json(null, 204);
    }
}
