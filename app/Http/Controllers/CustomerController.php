<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CustomerRequest;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = Customer::withCount('computers')->orderByRaw('COALESCE(company, last_name)');

        if ($request->filled('search')) {
            $search = '%' . $request->search . '%';
            $customers->where(function ($q) use ($search) {
                $q->where('company', 'like', $search)
                    ->orWhere('first_name', 'like', $search)
                    ->orWhere('last_name', 'like', $search)
                    ->orWhere('phone', 'like', $search)
                    ->orWhere('email', 'like', $search);
            });
        }

        $customers = $customers->paginate(10)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $customer = new Customer();

        return view('customers.create', compact('customer'));
    }

    public function store(CustomerRequest $request)
    {
        $customer = Customer::create($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Stranka je dodana.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['computers' => fn ($q) => $q->orderByDesc('received_at')]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Customer $customer)
    {
        $customer->computers()->delete();
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Stranka je izbrisana.');
    }
}
