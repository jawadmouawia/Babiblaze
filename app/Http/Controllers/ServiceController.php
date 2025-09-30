<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Create Service
    public function store(Request $request)
    {
        $request->validate([
            'barber_id' => 'required|exists:barbers,id',
            'name'      => 'required|string|max:255',
            'price'     => 'required|numeric|min:0',
            'duration'  => 'required|integer|min:1',
        ]);

        $service = Service::create($request->all());

        return response()->json([
            'message' => 'Service created successfully',
            'service' => $service,
        ], 201);
    }

    // Get all services
    public function index()
    {
        $services = Service::all();

        return response()->json($services);
    }

    // Get one service by ID
    public function show($id)
    {
        $service = Service::find($id);

        if (! $service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        return response()->json($service);
    }

    public function destroy($id)
{
    $service = Service::find($id);

    if (!$service) {
        return response()->json(['message' => 'Service not found'], 404);
    }

    $service->delete();

    return response()->json(['message' => 'Service deleted successfully'], 200);
}
    public function update(Request $request, $id)
    {
        $service = Service::find($id);

        if (! $service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $request->validate([
            'barber_id' => 'sometimes|exists:barbers,id',
            'name'      => 'sometimes|string|max:255',
            'price'     => 'sometimes|numeric|min:0',
            'duration'  => 'sometimes|integer|min:1',
        ]);

        $service->update($request->all());

        return response()->json([
            'message' => 'Service updated successfully',
            'service' => $service,
        ]);
    }
}

