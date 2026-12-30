<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Str;

class CategoryRepository
{
    public function getAllForDataTable()
    {
        // withCount is highly optimized for Yajra DataTables
        return Category::with('parent')
            ->withCount(['products', 'children'])
            ->latest();
    }

    public function getParentCategories()
    {
        return Category::whereNull('parent_id')->get();
    }

    public function findById($id)
    {
        return Category::findOrFail($id);
    }

    public function create(array $data)
    {
        $data['slug'] = !empty($data['slug']) ? $data['slug'] : Str::slug($data['name']);
        return Category::create($data);
    }

    public function update($id, array $data)
    {
        $category = $this->findById($id);
        $data['slug'] = !empty($data['slug']) ? $data['slug'] : Str::slug($data['name']);
        $category->update($data);
        return $category;
    }

    public function delete($id)
    {
        $category = $this->findById($id);
        return $category->delete();
    }
}