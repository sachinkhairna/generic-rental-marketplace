<?php
namespace App\Repositories;

use App\Models\Coupon;

class CouponRepository
{
    public function getAll()
    {
        return Coupon::latest()->get();
    }

    public function findById($id)
    {
        return Coupon::findOrFail($id);
    }

    public function create(array $data)
    {
        // Auto-generate code if not provided
        if (empty($data['code'])) {
            $data['code'] = strtoupper(substr($data['name'], 0, 3)) . rand(1000, 9999);
        }
        return Coupon::create($data);
    }

    public function update($id, array $data)
    {
        $coupon = $this->findById($id);
        $coupon->update($data);
        return $coupon;
    }

    public function delete($id)
    {
        $coupon = $this->findById($id);
        return $coupon->delete();
    }
}