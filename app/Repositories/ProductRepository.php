<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductRepository
{
    public function getAllForVendor($vendorId, $perPage = 15)
    {
        return Product::where('vendor_id', $vendorId)
            ->with('category')
            ->latest()
            ->paginate($perPage);
    }

    public function findById($id, $vendorId)
    {
        return Product::where('id', $id)->where('vendor_id', $vendorId)->firstOrFail();
    }

    public function create(array $data, $vendorId)
    {
        $data['vendor_id'] = $vendorId;
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        $data['status'] = 'pending'; // Admin moderation साठी default pending
        
        return Product::create($data);
    }

    public function update($id, $vendorId, array $data)
    {
        $product = $this->findById($id, $vendorId);
        
        // जर नाव बदलले असेल तर slug update करा
        if (isset($data['name']) && $data['name'] !== $product->name) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }

        $product->update($data);
        return $product;
    }

    public function delete($id, $vendorId)
    {
        $product = $this->findById($id, $vendorId);
        return $product->delete(); // Soft delete
    }
        public function getQueryForVendor($vendorId)
    {
        return Product::where('vendor_id', $vendorId)->with('category');
    }
}