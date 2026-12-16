<?php
namespace App\Repositories;
use App\Models\LoyaltyTier;

class LoyaltyRepository {
    public function getAll() { return LoyaltyTier::latest()->get(); }
    public function findById($id) { return LoyaltyTier::findOrFail($id); }
    public function create(array $data) { return LoyaltyTier::create($data); }
    public function update($id, array $data) { $tier = $this->findById($id); $tier->update($data); return $tier; }
    public function delete($id) { return $this->findById($id)->delete(); }
}