<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AddressController extends Controller
{
    /**
     * Display a listing of the user's addresses.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()->latest()->get();
        
        return view('addresses.index', [
            'user' => $user,
            'addresses' => $addresses,
        ]);
    }

    /**
     * Show the form for creating a new address.
     */
    public function create(): View
    {
        return view('addresses.create');
    }

    /**
     * Store a newly created address in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'postal_code' => 'required|string|max:10',
            'address_line_1' => 'required|string|max:500',
            'address_line_2' => 'nullable|string|max:500',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'is_default' => 'boolean',
        ]);

        $validated['user_id'] = $request->user()->id;
        $validated['is_default'] = $request->has('is_default');

        $address = Address::create($validated);

        // Jika ini default, unset default yang lain
        if ($address->is_default) {
            $address->setAsDefault();
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Alamat berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified address.
     */
    public function edit(Address $address): View
    {
        $this->checkOwner($address);

        return view('addresses.edit', compact('address'));
    }

    /**
     * Update the specified address in storage.
     */
    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->checkOwner($address);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'postal_code' => 'required|string|max:10',
            'address_line_1' => 'required|string|max:500',
            'address_line_2' => 'nullable|string|max:500',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'is_default' => 'boolean',
        ]);

        $validated['is_default'] = $request->has('is_default');

        $address->update($validated);

        // Jika ini default, unset default yang lain
        if ($address->is_default) {
            $address->setAsDefault();
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Alamat berhasil diperbarui.');
    }

    /**
     * Remove the specified address from storage.
     */
    public function destroy(Address $address): RedirectResponse
    {
        $this->checkOwner($address);

        $address->delete();

        return redirect()->route('addresses.index')
            ->with('success', 'Alamat berhasil dihapus.');
    }

    /**
     * Set the specified address as default.
     */
    public function setDefault(Address $address): RedirectResponse
    {
        $this->checkOwner($address);

        $address->setAsDefault();

        return redirect()->route('addresses.index')
            ->with('success', 'Alamat default berhasil diubah.');
    }

    /**
     * Check if the authenticated user owns the address.
     */
    private function checkOwner(Address $address)
    {
        if ($address->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke alamat ini.');
        }
    }
}
