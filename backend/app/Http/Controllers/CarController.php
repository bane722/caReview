<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function filter (Request $request)
    {
        $query = Car::query();
        if ($request->has('make')) {
            $query->where('make', $request->make);
        }
        if ($request->has('model')) {
            $query->where('model', $request->model);
        }
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }
        $car = $query->first();
        return response()->json($car, 200);
    }
    public function index()
    {
        $results = Car::all();
        return response()->json($results,200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        return $car;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        $car->update($request->all());
        return $car;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        $car->delete();
        return response()->json([null, 204]);
    }
}
