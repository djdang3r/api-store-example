<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    /**
     * Get all addresses for authenticated user
     */
    public function index(Request $request)
    {
        $addresses = Address::where('user_id', $request->user()->id)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return AddressResource::collection($addresses);
    }

    /**
     * Store a new address
     */
    public function store(Request $request)
    {
        $request->validate([
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        DB::beginTransaction();

        try {
            // If this address is set as default, unset other defaults
            if ($request->boolean('is_default')) {
                Address::where('user_id', $request->user()->id)
                    ->update(['is_default' => false]);
            }

            $address = Address::create([
                'user_id' => $request->user()->id,
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'phone' => $request->phone,
                'is_default' => $request->boolean('is_default'),
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Address created successfully',
                'address' => new AddressResource($address)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to create address',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single address
     */
    public function show(Request $request, Address $address)
    {
        // Verify address belongs to user
        if ($address->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return new AddressResource($address);
    }

    /**
     * Update address
     */
    public function update(Request $request, Address $address)
    {
        // Verify address belongs to user
        if ($address->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'address_line1' => 'sometimes|required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'sometimes|required|string|max:100',
            'state' => 'sometimes|required|string|max:100',
            'postal_code' => 'sometimes|required|string|max:20',
            'country' => 'sometimes|required|string|max:100',
            'phone' => 'nullable|string|max:20',
            'is_default' => 'nullable|boolean',
        ]);

        DB::beginTransaction();

        try {
            // If this address is set as default, unset other defaults
            if ($request->boolean('is_default')) {
                Address::where('user_id', $request->user()->id)
                    ->where('id', '!=', $address->id)
                    ->update(['is_default' => false]);
            }

            $address->update($request->only([
                'address_line1',
                'address_line2',
                'city',
                'state',
                'postal_code',
                'country',
                'phone',
                'is_default',
            ]));

            DB::commit();

            return response()->json([
                'message' => 'Address updated successfully',
                'address' => new AddressResource($address)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to update address',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete address
     */
    public function destroy(Request $request, Address $address)
    {
        // Verify address belongs to user
        if ($address->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $wasDefault = $address->is_default;
        $address->delete();

        // If deleted address was default, set another address as default
        if ($wasDefault) {
            $newDefault = Address::where('user_id', $request->user()->id)
                ->first();

            if ($newDefault) {
                $newDefault->update(['is_default' => true]);
            }
        }

        return response()->json([
            'message' => 'Address deleted successfully'
        ], 200);
    }

    /**
     * Set address as default
     */
    public function setDefault(Request $request, Address $address)
    {
        // Verify address belongs to user
        if ($address->user_id !== $request->user()->id) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Unset all other defaults
            Address::where('user_id', $request->user()->id)
                ->update(['is_default' => false]);

            // Set this address as default
            $address->update(['is_default' => true]);

            DB::commit();

            return response()->json([
                'message' => 'Default address updated',
                'address' => new AddressResource($address)
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Failed to update default address',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
