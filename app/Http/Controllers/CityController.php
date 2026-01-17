<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{
    /**
     * Display a listing of the cities.
     */
    public function index()
    {
        return City::all();
    }

    /**
     * Store a newly created city in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id', 
            'lat' => 'numeric',
            'long' => 'numeric',
        ]);

        $city = City::create($request->all());

        return response()->json($city, 201);
    }

    /**
     * Display the specified city.
     */
    public function show(City $city)
    {
        return $city;
    }

    /**
     * Update the specified city in storage.
     */
    public function update(Request $request, City $city)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'country_id' => 'sometimes|required|exists:countries,id',
            'lat' => 'sometimes|numeric',
            'long' => 'sometimes|numeric',
        ]);

        $city->update($request->all());

        return response()->json($city);
    }

    /**
     * Remove the specified city from storage.
     */
    public function destroy(City $city)
    {
        $city->delete();

        return response()->noContent();
    }
}
