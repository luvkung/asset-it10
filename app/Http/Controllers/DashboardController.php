<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Department;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
public function index()
{

    $user = session('user');
    if (!$user) {
        return redirect('/');
    }
    return view('dashboard', compact('user'));
}}