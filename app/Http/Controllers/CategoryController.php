<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = request()->user()->categories()->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->where('user_id', $request->user()->id),
            ],
            'type' => ['required', 'in:income,expense'],
        ]);

        $request->user()->categories()->create($data);

        return to_route('categories.index');
    }

    public function update(Request $request, Category $category)
    {
        $this->authorize('update', $category);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')
                    ->where('user_id', $request->user()->id)
                    ->ignore($category->id),
            ],
            'type' => ['required', 'in:income,expense'],
        ]);

        $category->update($data);

        return to_route('categories.index');
    }

    public function destroy(Category $category)
    {
        $this->authorize('delete', $category);

        $category->delete();

        return to_route('categories.index');
    }
}
