<?php

namespace App\Repositories;

use App\Models\SubCategory;

class SubCategoryRepository
{
    public function getAllSubCategories()
    {
        return SubCategory::orderby('id', 'ASC')->get();
    }
    public function createSubCategory($data)
    {
        $subcategory = new SubCategory();
        $subcategory->create($data);
        return $subcategory;
    }
    public function getSubCategoryById($id)
    {
        return SubCategory::findOrFail($id);
    }
    public function updateSubCategory($id, $data)
    {
        return $this->getSubCategoryById($id)->update($data);
    }
    public function deleteSubCategory($id)
    {
        return $this->getSubCategoryById($id)->delete();
    }
}
