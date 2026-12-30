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
        if (!empty($data['code'])) {
            $data['code'] = strtoupper(trim($data['code']));
        } else {
            do {
                $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', substr($data['name'], 0, 3)) ?: 'CPN');
                $generated = $prefix . rand(1000, 9999);
            } while (Coupon::where('code', $generated)->exists());
            $data['code'] = $generated;
        }

        return Coupon::create($data);
    }

    public function update($id, array $data)
    {
        $coupon = $this->findById($id);
        if (!empty($data['code'])) {
            $data['code'] = strtoupper(trim($data['code']));
        }
        $coupon->update($data);
        return $coupon;
    }

    public function delete($id)
    {
        $coupon = $this->findById($id);
        return $coupon->delete();
    }
}