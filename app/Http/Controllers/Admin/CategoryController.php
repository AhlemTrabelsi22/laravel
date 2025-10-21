<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = Category::with('parent')
            ->withCount('listings')
            ->when($request->get('search'), fn ($qq, $s) =>
                $qq->where('name', 'like', "%{$s}%")
            )
            ->orderBy('name');

        $categories = $q->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::orderBy('name')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('admin.categories.index')->with('ok', 'Category created');
    }

    public function edit(Category $category)
    {
        $parents = Category::where('id', '!=', $category->id)->orderBy('name')->get();
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('admin.categories.index')->with('ok', 'Category updated');
    }

    public function destroy(Category $category)
    {
        if ($category->listings()->exists()) {
            return back()->withErrors('Cannot delete: category has listings.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('ok', 'Category deleted');
    }

    public function toggle(Category $category)
    {
        $category->is_active = ! $category->is_active;
        $category->save();

        return back()->with('ok', 'Category status updated');
    }
}
