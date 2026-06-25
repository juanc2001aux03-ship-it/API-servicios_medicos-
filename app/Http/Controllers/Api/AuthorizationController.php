<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Authorization;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthorizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $authorizations = Authorization::with('medicalService')->orderBy('created_at', 'desc')->get();
        return response()->json($authorizations);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'documento_afiliado' => 'required|string|max:50',
            'medical_service_id' => 'required|exists:medical_services,id',
            'estado_autorizacion' => 'required|in:Pendiente,Aprobado,Rechazado',
        ]);

        $authorization = Authorization::create($validated);
        // Load medical service relation before returning
        $authorization->load('medicalService');

        return response()->json($authorization, Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Authorization $authorization)
    {
        $authorization->load('medicalService');
        return response()->json($authorization);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Authorization $authorization)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'documento_afiliado' => 'required|string|max:50',
            'medical_service_id' => 'required|exists:medical_services,id',
            'estado_autorizacion' => 'required|in:Pendiente,Aprobado,Rechazado',
        ]);

        $authorization->update($validated);
        $authorization->load('medicalService');

        return response()->json($authorization);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Authorization $authorization)
    {
        $authorization->delete();
        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
