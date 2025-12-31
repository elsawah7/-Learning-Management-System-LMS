<?php

namespace App\Repositories;

use App\Models\Category;
use App\Traits\FileUploadTrait;

class CategoryRepository
{
    use FileUploadTrait;

    public function saveCategory($data, $photo)
    {
        $category = new Category();
        if ($photo) {
            $data['image'] = $this->uploadFile($photo, 'category', $category->image);
        }
        $category->create($data);
        return $category;
    }
    public function getAllCategories()
    {
        return Category::orderby('id', 'ASC')->get();
    }
    public function deleteCategory(string $id)
    {
        $category = Category::findOrFail($id);
        // delete image if exists --- IGNORE ---
        if ($category->image) {
            $imagePath = public_path(parse_url($category->image, PHP_URL_PATH));
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $category->delete();
    }
    public function findCategoryById($id)
    {
        return Category::findOrFail($id);
    }
    public function updateCategory($data, $photo, $id)
    {
        $category = $this->findCategoryById($id);
        if ($photo) {
            $data['image'] = $this->uploadFile($photo, 'category', $category->image);
        }
        $category->update($data);
        return $category;
    }
}
