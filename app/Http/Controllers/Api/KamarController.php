<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        return response()->json(Kamar::all(), 200);
    }

    public function store(Request $request)
    {
        $kamar = Kamar::create($request->all());
        return response()->json($kamar, 201);
    }

    public function show($id)
    {
        return Kamar::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->update($request->all());
        return response()->json($kamar);
    }

    public function destroy($id)
    {
        Kamar::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}
