<?php

namespace App\Services;

use App\Repositories\CustomerRepository;

class CustomerService
{
    protected $repo;

    public function __construct(CustomerRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getQueryForVendor($vendorId)
    {
        return $this->repo->getQueryForVendor($vendorId);
    }

    public function findById($id, $vendorId)
    {
        return $this->repo->findById($id, $vendorId);
    }

    public function create(array $data)
    {
        return $this->repo->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }
}
