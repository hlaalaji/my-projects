<?php

namespace App\Http\Controllers;

use App\Models\FacilityCategory;
use Illuminate\Http\Request;

class FacilityCategoryController extends Controller
{
    /**
     * Display a listing of the facility categories.
     */
    public function index()
    {
        return FacilityCategory::all();
    }

    /**
     * Store a newly created facility category in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $facilityCategory = FacilityCategory::create($request->all());

        return response()->json($facilityCategory, 201);
    }

    /**
     * Display the specified facility category.
     */
    public function show(FacilityCategory $facilityCategory)
    {
        return $facilityCategory;
    }

    /**
     * Update the specified facility category in storage.
     */
    public function update(Request $request, FacilityCategory $facilityCategory)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
        ]);

        $facilityCategory->update($request->all());

        return response()->json($facilityCategory);
    }

    /**
     * Remove the specified facility category from storage.
     */
    public function destroy(FacilityCategory $facilityCategory)
    {
        $facilityCategory->delete();

        return response()->noContent();
    }
}
