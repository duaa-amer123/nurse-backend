<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
class CategoryController extends Controller {
    public function index() { return Category::withCount('questions')->get(); }
    public function store(Request $r) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $d = $r->validate(['name'=>'required|string','description'=>'nullable|string']);
        return Category::create($d);
    }
    public function update(Request $r, Category $category) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $category->update($r->validate(['name'=>'sometimes|string','description'=>'nullable|string']));
        return $category;
    }
    public function destroy(Request $r, Category $category) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $category->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
