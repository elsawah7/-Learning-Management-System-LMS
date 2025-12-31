<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\SubCategoryService;

class SubcategoryController extends Controller
{
    protected $subcategoryservice;

    public function __construct(SubCategoryService $subcategoryservice)
    {
        $this->subcategoryservice = $subcategoryservice;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subcategories = $this->subcategoryservice->getAllSubCategories();
        return view('backend.admin.subcategory.index', compact('subcategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name', 'ASC')->get();
        return view('backend.admin.subcategory.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubCategoryRequest $request)
    {

        $this->subcategoryservice->createSubCategory($request->validated());
        return redirect()->back()->with('success', 'SubCategory created successfully.');
    }


    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $subcategory = $this->subcategoryservice->getSubCategoryById($id);
        $categories = Category::orderBy('name', 'ASC')->get();
        return view('backend.admin.subcategory.edit', compact('subcategory', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubCategoryRequest $request, string $id)
    {
        $this->subcategoryservice->updateSubCategory($id, $request->validated());
        return redirect()->back()->with('success', 'SubCategory updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->subcategoryservice->deleteSubCategory($id);
        return redirect()->back()->with('success', 'SubCategory deleted successfully.');
    }
}
