<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Child;

class ChildController extends Controller
{
    public function index()
    {
        $children = Child::with('user')
            ->withCount('growthMonitorings')
            ->latest()
            ->paginate(15);

        return view('admin.children.index', compact('children'));
    }
}
