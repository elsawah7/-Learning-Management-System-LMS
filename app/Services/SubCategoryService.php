<?php

namespace App\Services;

use App\Repositories\SubCategoryRepository;

class SubCategoryService
{
    protected $subcategoryrepository;

    public function __construct(SubCategoryRepository $subcategoryrepository)
    {
        $this->subcategoryrepository = $subcategoryrepository;
    }

    public function createSubCategory(array $data)
    {
        return $this->subcategoryrepository->createSubCategory($data);
    }
    public function getAllSubCategories()
    {
        return $this->subcategoryrepository->getAllSubCategories();
    }
    public function getSubCategoryById($id)
    {
        return $this->subcategoryrepository->getSubCategoryById($id);
    }
    public function updateSubCategory($id, array $data)
    {
        return $this->subcategoryrepository->updateSubCategory($id, $data);
    }
    public function deleteSubCategory($id)
    {
        return $this->subcategoryrepository->deleteSubCategory($id);
    }
}
