<?php

namespace App\Http\Controllers;


use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    public function index()
    {
        return Barber::all();
    }

    // Create a new barber
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ]);

        $barber = Barber::create($request->all());

        return response()->json($barber, 201);
    }
    public function update(Request $request, $id)
{
    $barber = Barber::findOrFail($id);

    $request->validate([
        'name' => 'sometimes|required|string|max:255',
        'specialization' => 'sometimes|nullable|string|max:255',
    ]);

    $barber->update($request->all());

    return response()->json($barber);
}

// Delete a barber
public function destroy($id)
{
    $barber = Barber::findOrFail($id);
    $barber->delete();

    return response()->json(['message' => 'Barber deleted successfully']);
}

}
