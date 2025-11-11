<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){ $products = Product::with('category')->paginate(20); return view('products.index', compact('products')); }
    public function create(){ $categories = Category::all(); return view('products.create', compact('categories')); }
    public function store(Request $r){
        $r->validate(['marque'=>'required','modele'=>'required','price'=>'required|numeric']);
        Product::create($r->only('marque','modele','price','category_id','stock'));
        return redirect()->route('products.index')->with('success','Produit ajouté');
    }
    public function edit(Product $product){ $categories = Category::all(); return view('products.edit', compact('product','categories')); }
    public function update(Request $r, Product $product){
        $r->validate(['marque'=>'required','modele'=>'required','price'=>'required|numeric']);
        $product->update($r->only('marque','modele','price','category_id','stock'));
        return redirect()->route('products.index')->with('success','Produit mis à jour');
    }
    public function destroy(Product $product){ $product->delete(); return back()->with('success','Produit supprimé'); }
}
