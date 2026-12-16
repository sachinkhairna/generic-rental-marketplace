<?php

namespace App\Repositories;

use App\Models\User;

class CustomerRepository
{
    // For Yajra DataTables (returns Query Builder)
    public function getQueryForVendor($vendorId)
    {
        return User::where('role', 'customer')
          ->with(['city.state'])
            ->withCount(['bookings' => function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId);
            }])
            ->latest();
    }

    public function findById($id, $vendorId)
    {
        return User::where('id', $id)->where('role', 'customer')
            ->with(['bookings' => function ($q) use ($vendorId) {
                $q->where('vendor_id', $vendorId)->with('product')->latest();
            }])
            ->firstOrFail();
    }

    public function create(array $data)
    {
        $data['role'] = 'customer';
        $data['password'] = bcrypt($data['password'] ?? 'password123');
        return User::create($data);
    }

    public function update($id, array $data)
    {
        $user = User::findOrFail($id);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }
        $user->update($data);
        return $user;
    }

    public function delete($id)
    {
        $user = User::findOrFail($id);
        return $user->delete();
    }
}
