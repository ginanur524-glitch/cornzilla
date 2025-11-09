<?php

namespace App\Http\Controllers;

use App\Models\Corndog;
use Illuminate\Http\Request;

class CorndogController extends Controller
{
    public function index()
    {
        $corndogs = Corndog::orderBy('created_at', 'desc')->paginate(10);
        return view('corndogs.index', compact('corndogs'));
    }

    public function create()
    {
        return view('corndogs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('corndogs', 'public');
            $data['image'] = $path;
        }

        Corndog::create($data);

        return redirect()->route('corndogs.index')->with('success', 'Corndog berhasil dibuat');
    }

    public function show(Corndog $corndog)
    {
        return view('corndogs.show', compact('corndog'));
    }

    public function edit(Corndog $corndog)
    {
        return view('corndogs.edit', compact('corndog'));
    }

    public function update(Request $request, Corndog $corndog)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($corndog->image && \Storage::disk('public')->exists($corndog->image)) {
                \Storage::disk('public')->delete($corndog->image);
            }
            $path = $request->file('image')->store('corndogs', 'public');
            $data['image'] = $path;
        }

        $corndog->update($data);

        return redirect()->route('corndogs.index')->with('success', 'Corndog berhasil diupdate');
    }

    public function destroy(Corndog $corndog)
    {
        if ($corndog->image && \Storage::disk('public')->exists($corndog->image)) {
            \Storage::disk('public')->delete($corndog->image);
        }
        $corndog->delete();

        return redirect()->route('corndogs.index')->with('success', 'Corndog berhasil dihapus');
    }
}
