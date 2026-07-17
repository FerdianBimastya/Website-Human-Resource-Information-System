<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $positions = Position::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%");
        })->paginate(10)->withQueryString();

        return view('positions.index', compact('positions', 'search'));
    }

    public function create()
    {
        return view('positions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:positions,name',
            'basic_salary' => 'required|numeric|min:0',
            'transportation_allowance' => 'required|numeric|min:0',
            'meal_allowance' => 'required|numeric|min:0',
        ]);

        Position::create($request->all());

        return redirect()->route('positions.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Position $position)
    {
        return view('positions.edit', compact('position'));
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:positions,name,' . $position->id,
            'basic_salary' => 'required|numeric|min:0',
            'transportation_allowance' => 'required|numeric|min:0',
            'meal_allowance' => 'required|numeric|min:0',
        ]);

        $position->update($request->all());

        return redirect()->route('positions.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Position $position)
    {
        try {
            $position->delete();
            return redirect()->route('positions.index')->with('success', 'Jabatan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('positions.index')->with('error', 'Jabatan tidak dapat dihapus karena masih memiliki karyawan terkait.');
        }
    }
}
