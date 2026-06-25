<?php

namespace App\Http\Controllers;

class MedicalServiceController extends Controller
{
    /**
     * Display a listing of the medical services.
     */
    public function index()
    {
        return view('services.index');
    }
}
