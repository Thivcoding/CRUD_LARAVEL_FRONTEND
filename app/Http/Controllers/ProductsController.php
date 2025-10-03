<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    // home page
    public function home(){
        $products = Products::orderBy('id','ASC')->get();

        $menu = [
            ['id'=>1,'name'=>'Home','url'=>'/'],
            ['id'=>2,'name'=>'Products','url'=>'/view-product'],
            ['id'=>3,'name'=>'Add Product','url'=>'/show-form-add'],
        ];

        return view('Frontend.home', compact('products', 'menu'));
    }


    // view Product
    public function viewProduct(){
        $products = Products::query()
                            ->orderBy('id','ASC')
                            ->paginate(5)
                            ;
        return view('page.view_product',compact('products'));
    }

    // show Product
    public function showForm(){
        return view('page.add_product');
    }

    // add Product
    public function addProduct(Request $request){
        $data = $request->validate([
            'name'        => 'required',
            'price'       => 'required|numeric',
            'qty'         => 'required|integer',
            'status'      => 'required',
            'description' => 'required',
        ]);

        if($request->hasFile('image')){

            $file = $request->file('image');
            $file_name = time().'_'.$file->getClientOriginalName();
            $file->move('upload',$file_name);

            $data['image'] = 'upload/'.$file_name;

        }else {
            $data['image'] = $request->old_image ?? null;
        }

        Products::create($data);

        return redirect()->route('showForm')->with('success','Add Product Successfully');
    }

    // delete Product
    public function deleteProduct($id){

        // find product by id
        $product = Products::findOrFail($id);

        // delete image from folder 
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        // ៣. Delete record ពី database
        $product->delete();

        return redirect()->route('show')->with('success', 'Product deleted successfully');
    }

    // edit Product
    public function editProduct($id){
        $products = Products::findOrFail($id);

        return view('page.edit_product',compact('products'));
    }

    // update product
    public function updateProduct(Request $request ,$id){
        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'qty' => 'required|integer',
            'status' => 'required',
            'description' => 'required',
        ]);

        $product = Products::findOrFail($id);

        $product->name = $data['name'];
        $product->price = $data['price'];
        $product->qty = $data['qty'];
        $product->status = $data['status'];
        $product->description = $data['description'];

        // Handle image
        if($request->hasFile('image')){
            if($product->image && file_exists(public_path($product->image))){
                unlink(public_path($product->image));
            }
            $file = $request->file('image');
            $file_name = time().'_'.$file->getClientOriginalName();
            $file->move('upload',$file_name);
            $product->image = 'upload/'.$file_name;
        }

        $product->save();

        return redirect()->route('show')->with('success','Product updated successfully');

    }

}
