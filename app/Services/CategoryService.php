<?php

namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    protected $categoryRepository;


    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function saveCategory(array $data, $photo = null)
    {
        return $this->categoryRepository->saveCategory($data, $photo);
    }

    public function getAllCategories()
    {
        return $this->categoryRepository->getAllCategories();
    }
    public function deleteCategory(string $id)
    {
        return $this->categoryRepository->deleteCategory($id);
    }
    public function findCategoryById($id)
    {
        return $this->categoryRepository->findCategoryById($id);
    }
    public function updateCategory(array $data, $photo = null, $id)
    {
        return $this->categoryRepository->updateCategory($data, $photo, $id);
    }

}
