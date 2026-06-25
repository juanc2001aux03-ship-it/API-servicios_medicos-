<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MedicalService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MedicalServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = MedicalService::orderBy('created_at', 'desc')->get();
        return response()->json($services);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'status' => 'nullable|boolean',
        ]);

        // Default status to true if not specified
        if (!isset($validated['status'])) {
            $validated['status'] = $request->has('status') ? (bool)$request->status : true;
        }

        $service = MedicalService::create($validated);

        return response()->json($service, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicalService $service)
    {
        return response()->json($service);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MedicalService $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
            'status' => 'nullable|boolean',
        ]);

        if (!isset($validated['status'])) {
            $validated['status'] = $request->has('status') ? (bool)$request->status : false;
        }

        $service->update($validated);

        return response()->json($service);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalService $service)
    {
        $service->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
