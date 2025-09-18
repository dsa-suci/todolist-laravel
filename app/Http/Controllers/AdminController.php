<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Todolist;

class AdminController extends Controller
{
    public function index()
    {
        $todolists = Todolist::with('user')->get();

        return view('admin.index', compact('todolists'));
    }
}