<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    protected $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAllForVendor($vendorId, $perPage = 15)
    {
        return $this->repo->getAllForVendor($vendorId, $perPage);
    }

    public function findById($id, $vendorId)
    {
        return $this->repo->findById($id, $vendorId);
    }

    public function create(array $data, $vendorId)
    {
        // Handle Image Uploads
        if (isset($data['images']) && is_array($data['images'])) {
            $imagePaths = [];
            foreach ($data['images'] as $image) {
                $path = $image->store('products', 'public');
                $imagePaths[] = $path;
            }
            $data['images'] = json_encode($imagePaths);
        }

        // Handle Video Upload
        if (isset($data['video_file']) && $data['video_file'] instanceof \Illuminate\Http\UploadedFile) {
            $data['video_url'] = $data['video_file']->store('product_videos', 'public');
            $data['video_type'] = 'uploaded';
            unset($data['video_file']);
        }

        return $this->repo->create($data, $vendorId);
    }

    public function update($id, $vendorId, array $data, array $deleteImages = [])
    {
        $product = $this->repo->findById($id, $vendorId);

        // Safely decode existing images
        $currentImages = $product->images
            ? (is_string($product->images) ? json_decode($product->images, true) : $product->images)
            : [];

        // 1. Handle Image Deletions
        if (!empty($deleteImages)) {
            foreach ($deleteImages as $imgToDelete) {
                if (Storage::disk('public')->exists($imgToDelete)) {
                    Storage::disk('public')->delete($imgToDelete);
                }
                $currentImages = array_diff($currentImages, [$imgToDelete]);
            }
            $currentImages = array_values($currentImages);
        }

        // 2. Handle New Image Uploads
        if (isset($data['images']) && is_array($data['images'])) {
            foreach ($data['images'] as $image) {
                $path = $image->store('products', 'public');
                $currentImages[] = $path;
            }
        }

        // 3. Enforce Max 5 Images Limit
        $data['images'] = json_encode(array_slice($currentImages, 0, 5));

        // 4. Handle Video Upload (if new video uploaded)
        if (isset($data['video_file']) && $data['video_file'] instanceof \Illuminate\Http\UploadedFile) {
            // Delete old video if exists
            if ($product->video_url && $product->video_type === 'uploaded') {
                Storage::disk('public')->delete($product->video_url);
            }

            $data['video_url'] = $data['video_file']->store('product_videos', 'public');
            $data['video_type'] = 'uploaded';
            unset($data['video_file']);
        }

        // 5. Handle Video URL (YouTube/Vimeo)
        if (isset($data['video_url']) && !empty($data['video_url'])) {
            if (str_contains($data['video_url'], 'youtube.com') || str_contains($data['video_url'], 'youtu.be')) {
                $data['video_type'] = 'youtube';
            } elseif (str_contains($data['video_url'], 'vimeo.com')) {
                $data['video_type'] = 'vimeo';
            }
        }

        return $this->repo->update($id, $vendorId, $data);
    }

    public function delete($id, $vendorId)
    {
        $product = $this->repo->findById($id, $vendorId);

        // Delete all product images
        if ($product->images) {
            $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Delete video if uploaded
        if ($product->video_url && $product->video_type === 'uploaded') {
            Storage::disk('public')->delete($product->video_url);
        }

        return $this->repo->delete($id, $vendorId);
    }

    public function getQueryForVendor($vendorId)
    {
        return $this->repo->getQueryForVendor($vendorId);
    }
}
