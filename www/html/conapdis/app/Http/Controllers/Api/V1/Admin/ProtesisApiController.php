<?php
namespace App\Http\Controllers\Api\V1\Admin;


use App\Models\Protesis;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProtesisApiController extends Controller
{
    public function index() {
        return response()->json(Protesis::all());
    }
    public function store(Request $request) {
        $protesis = Protesis::create($request->only('name'));
        return response()->json($protesis, 201);
    }
    public function show($id) {
        return response()->json(Protesis::findOrFail($id));
    }
    public function update(Request $request, $id) {
        $protesis = Protesis::findOrFail($id);
        $protesis->update($request->only('name'));
        return response()->json($protesis);
    }
    public function destroy($id) {
        Protesis::destroy($id);
        return response()->json(null, 204);
    }
}
