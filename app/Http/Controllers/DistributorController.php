<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;

class DistributorController extends Controller
{
    public function index()
    {
        $distributors = Distributor::with('creator', 'products')->latest()->get();

        return view('distributors.index', compact('distributors'));
    }

    public function create()
    {
        return view('distributors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'company_name' => 'required'
        ]);

        Distributor::create($request->all());

        return redirect()
            ->route('admin.distributors.index')
            ->with('success', 'Distributor berhasil ditambahkan');
    }

    public function edit(Distributor $distributor)
    {
        return view('distributors.edit', compact('distributor'));
    }

    public function update(Request $request, Distributor $distributor)
    {
        $distributor->update($request->all());

        return redirect()
            ->route('admin.distributors.index')
            ->with('success', 'Distributor berhasil diupdate');
    }

    public function destroy(Distributor $distributor)
    {
        $distributor->delete();

        return redirect()
            ->route('admin.distributors.index')
            ->with('success', 'Distributor berhasil dihapus');
    }
}