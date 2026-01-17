<?php

namespace App\Http\Controllers;

use App\Models\BedType;
use Illuminate\Http\Request;

class BedTypeController extends Controller
{
    public function index()
    {
        return response()->json(BedType::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $bedType = BedType::create($request->only('name'));

        return response()->json($bedType, 201);
    }

    public function show(BedType $bedType)
    {
        return response()->json($bedType, 200);
    }

    public function update(Request $request, BedType $bedType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $bedType->update($request->only('name'));

        return response()->json($bedType, 200);
    }

    public function destroy(BedType $bedType)
    {
        $bedType->delete();

        return response()->json(null, 204);
    }
}
