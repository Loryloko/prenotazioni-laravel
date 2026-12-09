<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use App\Http\Requests\OperatorRequest;
use App\Models\Service;

class OperatorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $operators = Operator::with('services')->get();
        return view('admin.operators.index', compact('operators'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $services = Service::all();
        return view('admin.operators.create', compact('services'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OperatorRequest $request)
    {
        $operator = Operator::create($request->safe()->only(['name', 'active']));
        $operator->services()->sync($request->input('services', []));

        return redirect()->route('admin.operators.index')
            ->with('success', 'Operatore creato');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Operator $operator)
    {
        $services = Service::all();
        return view('admin.operators.edit', compact('operator', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(OperatorRequest $request, Operator $operator)
    {
        $operator->update($request->safe()->only(['name', 'active']));
        $operator->services()->sync($request->input('services', []));

        return redirect()->route('admin.operators.index')
            ->with('success', 'Operatore aggiornato');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Operator $operator)
    {
        $operator->delete();

        return redirect()->route('admin.operators.index')
            ->with('success', 'operatore rimosso con successo');
    }
}
