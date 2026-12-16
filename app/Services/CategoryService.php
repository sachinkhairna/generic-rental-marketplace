<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Exception;

class CategoryService
{
    protected $repo;

    public function __construct(CategoryRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAllForDataTable()
    {
        return $this->repo->getAllForDataTable();
    }

    public function getParentCategories()
    {
        return $this->repo->getParentCategories();
    }

    public function findById($id)
    {
        return $this->repo->findById($id);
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
        $category = $this->findById($id);
        
        // Business Logic: Prevent deletion if category has products
        if ($category->products()->count() > 0) {
            throw new Exception("Cannot delete category. It contains active products.");
        }

        return $this->repo->delete($id);
    }
}