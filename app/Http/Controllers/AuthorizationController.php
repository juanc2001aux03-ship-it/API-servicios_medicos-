<?php

namespace App\Http\Controllers;

class AuthorizationController extends Controller
{
    /**
     * Display a listing of authorizations.
     */
    public function index()
    {
        return view('authorizations.index');
    }
}
