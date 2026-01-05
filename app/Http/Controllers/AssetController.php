<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetType;
use App\Models\Location;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['type','location'])->paginate(10);
        return view('assets.index', compact('assets'));
    }

    public function create()
{
    $types = \App\Models\AssetType::orderBy('name')->get();
    $locations = \App\Models\Location::orderBy('name')->get();
    return view('assets.create', compact('types','locations'));
}


    public function store(Request $request)
    {
        $request->validate([
            'inventory_code' => 'required|unique:assets',
            'asset_type_id' => 'required',
            'location_id' => 'required',
            'status' => 'required',
        ]);

        Asset::create($request->all());

        return redirect()->route('assets.index')
            ->with('success','Activo registrado correctamente');
    }

    public function show(Asset $asset)
    {
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $types = AssetType::all();
        $locations = Location::all();
        return view('assets.edit', compact('asset','types','locations'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'inventory_code' => 'required|unique:assets,inventory_code,' . $asset->id,
            'asset_type_id' => 'required',
            'location_id' => 'required',
            'status' => 'required',
        ]);

        $asset->update($request->all());

        return redirect()->route('assets.index')
            ->with('success','Activo actualizado');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('assets.index')
            ->with('success','Activo eliminado');
    }
}
