<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        return match (auth()->user()->role) {

            'owner' => redirect('/owner/dashboard'),

            'admin' => redirect('/admin/dashboard'),

            'kasir' => redirect('/kasir/dashboard'),

            default => abort(403),
        };
    }
}
