<?php
namespace App\Repositories;

use App\Models\Campaign;

class CampaignRepository
{
    public function getAll()
    {
        // If you have a vendors relationship, use ->withCount('vendors')
        return Campaign::latest()->get();
    }

    public function findById($id)
    {
        return Campaign::findOrFail($id);
    }

    public function create(array $data)
    {
        return Campaign::create($data);
    }

    public function update($id, array $data)
    {
        $campaign = $this->findById($id);
        $campaign->update($data);
        return $campaign;
    }

    public function delete($id)
    {
        $campaign = $this->findById($id);
        return $campaign->delete(); // Soft delete
    }
}