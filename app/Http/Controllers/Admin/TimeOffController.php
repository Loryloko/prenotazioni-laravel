<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TimeOffRequest;
use App\Models\Operator;
use App\Models\TimeOff;

class TimeOffController extends Controller
{
    public function index(Operator $operator)
    {
        $timeOffs = $operator->timeOffs()->orderBy('start_date')->get();

        return view('admin.time-offs.index', compact('operator', 'timeOffs'));
    }

    public function store(TimeOffRequest $request, Operator $operator)
    {
        $operator->timeOffs()->create($request->validated());

        return redirect()->route('admin.operators.time-offs.index', $operator)
            ->with('success', 'Ferie aggiunte');
    }

    public function destroy(TimeOff $timeOff)
    {
        $operator = $timeOff->operator;

        $timeOff->delete();

        return redirect()->route('admin.operators.time-offs.index', $operator)
            ->with('success', 'Ferie rimosse');
    }
}
