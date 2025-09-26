<?php

namespace App\Http\Controllers\Admin;

use Image ;
use App\Models\Category;
use App\Traits\ImagesTrait;
use Illuminate\Http\Request;
use App\services\CategoryService;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;


class CategoryController extends Controller
{

    use ImagesTrait;

    /**
     * Display a listing of the resource.
     */
    private $categoryService;
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index()
    {
        $mainCategories = $this->categoryService->retrieve();
        return view('dashboard.categories.index' , compact('mainCategories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($data['image'], 'images/categories');
        }
        $this->categoryService->store($data);
        Alert::success('مرحبا', 'تم أضافة القسم بنجاح');

        return  $this->categoryService->returnback();

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category =  $this->categoryService->find($id);
        $mainCategories = $this->categoryService->retrieve();
        return view('dashboard.categories.edit' , compact('category' , 'mainCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($data['image'], 'images/categories');
        }
        $this->categoryService->update($request->id , $data);
        return  $this->categoryService->returnback()->with("success" , "تم تعديل القسم بنجاح ");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->categoryService->destroy($id);
        return  $this->categoryService->returnback()->with("fail" , "تم حذف القسم بنجاح ");
    }
}
