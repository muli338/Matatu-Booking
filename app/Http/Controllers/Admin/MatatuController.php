<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Matatu;

class MatatuController extends Controller
{
    public function index()
    {
        $matatus = Matatu::latest()->get();
        return view('admin.matatus.index', compact('matatus'));
    }

    public function create()
    {
        return view('admin.matatus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'plate_number' => 'required|unique:matatus',
            'type' => 'required',
            'capacity' => 'required|integer|min:1',
        ]);

        Matatu::create($request->all());

        return redirect()->route('admin.matatus.index')->with('success', 'Matatu created successfully!');
    }

    public function edit(Matatu $matatu)
    {
        return view('admin.matatus.edit', compact('matatu'));
    }

    public function update(Request $request, Matatu $matatu)
    {
        $request->validate([
            'plate_number' => 'required|unique:matatus,plate_number,' . $matatu->id,
            'type' => 'required',
            'capacity' => 'required|integer|min:1',
        ]);

        $matatu->update($request->all());

        return redirect()->route('admin.matatus.index')->with('success', 'Matatu updated successfully!');
    }

    public function destroy(Matatu $matatu)
    {
        $matatu->delete();

        return redirect()->route('admin.matatus.index')->with('success', 'Matatu deleted successfully!');
    }
}
