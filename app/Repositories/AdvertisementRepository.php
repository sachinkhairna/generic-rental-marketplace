<?php
namespace App\Repositories;

use App\Models\Advertisement;

class AdvertisementRepository
{
    public function getAll()
    {
        return Advertisement::with(['vendor', 'category', 'product'])->latest()->get();
    }

    public function findById($id)
    {
        return Advertisement::with(['vendor', 'category', 'product'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Advertisement::create($data);
    }

    public function update($id, array $data)
    {
        $ad = $this->findById($id);
        $ad->update($data);
        return $ad;
    }

    public function delete($id)
    {
        $ad = $this->findById($id);
        return $ad->delete();
    }
}