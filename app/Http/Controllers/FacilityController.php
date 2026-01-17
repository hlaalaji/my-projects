<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    /**
     * Display a listing of the facilities.
     */
    public function index()
    {
        return Facility::all();
    }

    /**
     * Store a newly created facility in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:facility_categories,id', 
        ]);

        $facility = Facility::create($request->all());

        return response()->json($facility, 201);
    }

    /**
     * Display the specified facility.
     */
    public function show(Facility $facility)
    {
        return $facility;
    }

    /**
     * Update the specified facility in storage.
     */
    public function update(Request $request, Facility $facility)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category_id' => 'nullable|integer|exists:facility_categories,id',
        ]);

        $facility->update($request->all());

        return response()->json($facility);
    }

    /**
     * Remove the specified facility from storage.
     */
    public function destroy(Facility $facility)
    {
        $facility->delete();

        return response()->noContent();
    }
}
