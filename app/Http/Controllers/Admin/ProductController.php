<?php

namespace App\Http\Controllers\Admin;

use Image ;
use App\Models\Cart;
use App\Models\Product;
use App\Traits\ImagesTrait;
use Illuminate\Http\Request;
use App\services\ProductService;
use App\services\CategoryService;
use App\Http\Controllers\Controller;
use RealRashid\SweetAlert\Facades\Alert;


class ProductController extends Controller
{

    use ImagesTrait;

    private $categoryService ;
    private $productService;
    public function __construct(ProductService $productService , CategoryService $categoryService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productService->retrieve();
        return view('dashboard.products.index' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product = $this->productService->retrieve();
        $categories = $this->categoryService->retrieve();
        return view('dashboard.products.create' , compact('categories' , 'product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($data['image'], 'images/products');
        }
        if(isset($data['colors'])){
            $data['colors'] = implode(',' , $data['colors']);

        }
        if(isset($data['sizes'])){
            $data['sizes'] = implode(',' , $data['sizes']);

        }
        $this->productService->store($data);
        Alert::success('مرحبا', 'تم أضافة المنتج بنجاح');
        return  $this->productService->returnback();

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = $this->productService->find($id);
        $categories = $this->categoryService->retrieve();
        return view('dashboard.products.edit' , compact('product' , 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // return $request ;
        $data = $request->all();
        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($data['image'], 'images/products');
        }
        if(isset($data['colors'])){
            $data['colors'] = implode(',' , $data['colors']);
        }
        if(isset($data['sizes'])){
            $data['sizes'] = implode(',' , $data['sizes']);
        }
        $this->productService->update($id , $data);
        Alert::success('مرحبا', 'تم تعديل المنتج بنجاح');

        return  $this->productService->returnback();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->productService->destroy($id);
        return  $this->productService->returnback()->with("fail" , "تم حذف المنتج بنجاح ");
    }


    

}
