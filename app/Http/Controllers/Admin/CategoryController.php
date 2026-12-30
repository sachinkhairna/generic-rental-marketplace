<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Exception;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        return view('admin.categories.index');
    }

    // Yajra DataTables AJAX endpoint
    public function getData()
    {
        $query = $this->categoryService->getAllForDataTable();

        return DataTables::of($query)
            ->addColumn('image_url', function ($row) {
                return $row->image_url;
            })
            ->addColumn('parent_name', function ($row) {
                return $row->parent ? $row->parent->name : '<span class="text-gray-400 italic">Main Category</span>';
            })
            ->addColumn('status', function ($row) {
                $class = $row->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                $text = $row->is_active ? 'Active' : 'Inactive';
                return '<span class="px-2.5 py-1 text-xs font-semibold rounded-full ' . $class . '">' . $text . '</span>';
            })
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.categories.edit', $row->id);
                $deleteUrl = route('admin.categories.destroy', $row->id);
                
                return '
                    <div class="flex space-x-2">
                        <a href="' . $editUrl . '" class="text-blue-600 hover:text-blue-800" title="Edit">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure you want to delete this category?\');">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['image_url', 'parent_name', 'status', 'action'])
            ->make(true);
    }

    public function create()
    {
        $parentCategories = $this->categoryService->getParentCategories();
        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'boolean',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        unset($validated['image_file']);
        $validated['image'] = $this->resolveUploadedOrProvidedImage($request, $validated['image'] ?? null);

        $this->categoryService->create($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit($id)
    {
        $category = $this->categoryService->findById($id);
        $parentCategories = $this->categoryService->getParentCategories()->where('id', '!=', $id);
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }
    public function show($id)
    {
        // Category details along with parent, children, and products
        $category = $this->categoryService->findById($id);
        $category->load(['parent', 'children', 'products']);
        
        return view('admin.categories.show', compact('category'));
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug,' . $id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'image' => 'nullable|string|max:500',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'boolean',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $existing = $this->categoryService->findById($id);
        unset($validated['image_file']);
        $validated['image'] = $this->resolveUploadedOrProvidedImage($request, $validated['image'] ?? null, $existing->image);

        $this->categoryService->update($id, $validated);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    protected function resolveUploadedOrProvidedImage(Request $request, ?string $imageInput, ?string $existingImage = null): ?string
    {
        if ($request->hasFile('image_file')) {
            if ($existingImage && !str_starts_with($existingImage, 'http://') && !str_starts_with($existingImage, 'https://')) {
                Storage::disk('public')->delete($existingImage);
            }

            return $request->file('image_file')->store('categories', 'public');
        }

        if ($imageInput !== null && trim($imageInput) !== '') {
            return trim($imageInput);
        }

        return $existingImage;
    }

    public function destroy($id)
    {
        try {
            $this->categoryService->delete($id);
            return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('admin.categories.index')->with('error', $e->getMessage());
        }
    }
}