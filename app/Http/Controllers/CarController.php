<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarController extends Controller
{
    public function index(){
        $cars = Car::all();
        // dd($cars);
        return view('cars.index', compact('cars'));
    }

    public function create(){
        return view('cars.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'plate_no' => 'required|string|max:255|unique:cars,plate_no',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'rate' => 'required|numeric|min:1|max:5',
        ]);

        Car::create([
            'model' => $validated['model'],
            'plate_no' => $validated['plate_no'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'rate' => $validated['rate'],
            'user_id' => Auth::id(),
        ]);

        return redirect(route('car'))->with('success', 'Car Created Successfully');

    }

    public function edit(Car $car){
        return view('cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car){
        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'plate_no' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'rate' => 'required|numeric|min:1|max:5',
        ]);

        $car->update([
             'model' => $validated['model'],
            'plate_no' => $validated['plate_no'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'rate' => $validated['rate'],
            'user_id' => Auth::id(),
        ]);

        return redirect(route('car'))->with('success', 'Car Updated Successfully');
    }
}
