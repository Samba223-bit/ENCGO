<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('responsable.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        Service::create($request->all());
        return redirect()->back()->with('success', 'Service ajouté avec succès.');
    }

    public function update(Request $request, Service $service)
    {
        $request->validate(['nom' => 'required|string|max:255']);
        $service->update($request->all());
        return redirect()->back()->with('success', 'Service modifié avec succès.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->back()->with('success', 'Service supprimé avec succès.');
    }
}
