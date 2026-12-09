<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WorkingHourRequest;
use App\Models\Operator;
use App\Models\WorkingHour;

class WorkingHourController extends Controller
{
    public function index(Operator $operator)
    {
        $hours = $operator->workingHours()
            ->orderBy('weekday')
            ->orderBy('start_time')
            ->get();

        return view('admin.working-hours.index', compact('operator', 'hours'));
    }

    public function store(WorkingHourRequest $request, Operator $operator)
    {
        $operator->workingHours()->create($request->validated());

        return redirect()->route('admin.operators.working-hours.index', $operator)
            ->with('success', 'Orario aggiunto');
    }

    public function destroy(WorkingHour $workingHour)
    {
        $operator = $workingHour->operator;

        $workingHour->delete();
        return redirect()->route('admin.operators.working-hours.index', $operator)
            ->with('success', 'Orario rimosso');
    }
}
