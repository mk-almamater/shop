<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ComputerRequest;
use App\Models\Computer;
use App\Models\Customer;

class ComputerController extends Controller
{
    public function index(Request $request)
    {
        $computers = Computer::with('customer')->orderByDesc('received_at');

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $number = ltrim($request->search, '#0'); // "#00012" -> "12"
            $computers->where(function ($q) use ($search, $number) {
                $q->where('id', $number)
                    ->orWhere('brand', 'like', $search)
                    ->orWhere('model', 'like', $search)
                    ->orWhere('serial_number', 'like', $search)
                    ->orWhereHas('customer', function ($c) use ($search) {
                        $c->where('company', 'like', $search)
                            ->orWhere('first_name', 'like', $search)
                            ->orWhere('last_name', 'like', $search);
                    });
            });
        }

        match ($request->status) {
            'in_progress' => $computers->whereNull('completed_at')->whereNull('picked_up_at'),
            'completed' => $computers->whereNotNull('completed_at')->whereNull('picked_up_at'),
            'picked_up' => $computers->whereNotNull('picked_up_at'),
            default => null,
        };

        $computers = $computers->paginate(10)->withQueryString();

        return view('computers.index', compact('computers'));
    }

    public function create(Request $request)
    {
        $computer = new Computer([
            'customer_id' => $request->integer('customer_id') ?: null,
            'received_at' => now(),
        ]);
        $customers = Customer::orderByRaw('COALESCE(company, last_name)')->get();

        return view('computers.create', compact('computer', 'customers'));
    }

    public function store(ComputerRequest $request)
    {
        $computer = Computer::create($request->validated());

        return redirect()->route('computers.show', $computer)
            ->with('success', 'Računalnik je dodan.');
    }

    public function show(Computer $computer)
    {
        $computer->load('customer', 'extraRepairs');

        return view('computers.show', compact('computer'));
    }

    public function edit(Computer $computer)
    {
        $computer->load('extraRepairs');
        $customers = Customer::orderByRaw('COALESCE(company, last_name)')->get();

        return view('computers.edit', compact('computer', 'customers'));
    }

    public function update(ComputerRequest $request, Computer $computer)
    {
        $computer->update($request->validated());

        return redirect()->route('computers.show', $computer)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function complete(Computer $computer)
    {
        $computer->update(['completed_at' => now()]);

        return back()->with('success', 'Računalnik je označen kot dokončan.');
    }

    public function pickUp(Computer $computer)
    {
        $computer->update(['picked_up_at' => now()]);

        return back()->with('success', 'Računalnik je označen kot prevzet.');
    }

    public function receipt(Computer $computer)
    {
        $computer->load('customer', 'extraRepairs');

        return view('computers.receipt', compact('computer'));
    }

    public function destroy(Computer $computer)
    {
        $computer->delete();

        return redirect()->route('computers.index')
            ->with('success', 'Računalnik je izbrisan.');
    }
}
