<?php

namespace App\Http\Controllers;
use App\Models\ApartmentType;
use Illuminate\Http\Request;

class ApartmentTypeController extends Controller
{
    public function index()
    {
        $apartmentTypes = ApartmentType::all();
        return response()->json($apartmentTypes);
    }

    public function show(ApartmentType $apartmentType)
    {
        return response()->json($apartmentType);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $apartmentType = ApartmentType::create($request->all());
        return response()->json($apartmentType, 201);
    }

    public function update(Request $request, ApartmentType $apartmentType)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $apartmentType->update($request->all());
        return response()->json($apartmentType);
    }

    public function destroy(ApartmentType $apartmentType)
    {
        $apartmentType->delete();
        return response()->json(null, 204);
    }
}
