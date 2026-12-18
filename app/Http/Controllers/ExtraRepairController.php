<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtraRepairRequest;
use App\Models\Computer;
use App\Models\ExtraRepair;

class ExtraRepairController extends Controller
{
    public function store(ExtraRepairRequest $request, Computer $computer)
    {
        $computer->extraRepairs()->create($request->validated());

        return back()->with('success', 'Dodatno popravilo je dodano.');
    }

    public function destroy(ExtraRepair $extraRepair)
    {
        $extraRepair->delete();

        return back()->with('success', 'Dodatno popravilo je odstranjeno.');
    }
}
