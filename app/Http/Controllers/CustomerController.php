<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerStoreRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $customers = Customer::when($request->has('search'), function ($query) use ($request) {
            $query->where('first_name', 'like', "%$request->search%")
                ->orwhere('last_name', 'like', "%$request->search%")
                ->orwhere('phone', 'like', "%$request->search%")
                ->orwhere('email', 'like', "%$request->search%")
                ->orwhere('BAN', 'like', "%$request->search%");
        })->orderby('id', $request->has('order') && $request->order == 'asc' ? 'ASC' : 'DESC')->get();
        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerStoreRequest $request)
    {
        $customer = new Customer();
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = $image->store('', 'public');
            $filepath = 'uploads/' . $fileName;
            $customer->image = $filepath;
        }
        $customer->first_name = $request->first_name;
        $customer->last_name = $request->last_name;

        $customer->Date_of_Birth = $request->Date_of_Birth;
        $customer->phone = $request->phone;
        $customer->email = $request->email;
        $customer->BAN = $request->BAN;
        $customer->save();
        return redirect()->route('customer.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customer = customer::findOrFail($id);
        return view('customer.show', compact('customer'));
    }




    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customer = Customer::find($id);
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CustomerStoreRequest $request, string $id)
    {
        $customer = Customer::findOrFail($id);
        if ($request->hasFile('image')) {
            //delete old image
            file::delete($customer->image);
            //handle file
            $image = $request->file('image');
            $fileName = $image->store('', 'public');
            $filepath = 'uploads/' . $fileName;
            $customer->image = $filepath;
        }
        $customer->first_name = $request->first_name;
        $customer->last_name = $request->last_name;

        $customer->Date_of_Birth = $request->Date_of_Birth;
        $customer->phone = $request->phone;
        $customer->email = $request->email;
        $customer->BAN = $request->BAN;
        $customer->save();
        return redirect()->route('customer.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $customer = Customer::findOrFail($id);
        File::delete($customer->image);
        $customer->delete();
        return redirect()->route('customer.index');
    }
    function trash(Request $request)
    {
        $customers = Customer::when($request->has('search'), function ($query) use ($request) {
            $query->where('first_name', 'like', "%$request->search%")
                ->orwhere('last_name', 'like', "%$request->search%")
                ->orwhere('phone', 'like', "%$request->search%")
                ->orwhere('email', 'like', "%$request->search%")
                ->orwhere('BAN', 'like', "%$request->search%");
        })->orderby('id', $request->has('order') && $request->order == 'asc' ? 'ASC' : 'DESC')->onlyTrashed()->get();
        return view('customer.trash', compact('customers'));
    }
    function restore($id)
    {
        $customer = Customer::onlyTrashed()->find($id);
        $customer->restore();
        return redirect()->route('customer.index');
    }
    function forceDelete($id)
    {
        $customer = Customer::onlyTrashed()->find($id);
        File::delete($customer->image);
        $customer->forceDelete();
        return redirect()->route('customer.trash');
    }
}
