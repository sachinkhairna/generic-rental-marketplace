<?php
namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class VendorRepository
{
    public function getAll()
    {
        return User::where('role', 'vendor')->withCount('products')->latest()->get();
    }

    public function getById($id)
    {
        return User::where('role', 'vendor')->with(['products', 'approvedBy'])->findOrFail($id);
    }

    public function create(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'vendor';
        $data['status'] = 'active'; // Admin created vendors are active by default

        $vendor = User::create($data);
        $vendor->assignRole('vendor');
        return $vendor;
    }

    public function update($id, array $data)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $vendor->update($data);
        return $vendor;
    }

    public function delete($id)
    {
        $vendor = User::where('role', 'vendor')->findOrFail($id);
        return $vendor->delete();
    }

    public function getPending()
    {
        return User::where('role', 'vendor')->where('status', 'pending')->latest()->get();
    }
}
