<?php

namespace App\Http\Controllers;

use App\Models\Abaya;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AbayaController extends Controller
{
    // Admin: Display all abayas in inventory
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Abaya::with('category')->latest();

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->boolean('sale')) {
            $query->whereNotNull('sale_price')->whereColumn('sale_price', '<', 'price');
        }

        $abayas = $query->paginate(12)->withQueryString();
        return view('abayas.index', compact('abayas', 'categories'));
    }

    // Admin: Form for adding a new abaya
    public function create()
    {
        $categories = Category::all();
        return view('abayas.create', compact('categories'));
    }

    // Admin: Save an abaya and its image
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'fabric' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'sizes' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('abayas', 'public');
        }

        Abaya::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->filled('sale_price') ? $request->sale_price : null,
            'fabric' => $request->fabric,
            'color' => $request->color,
            'sizes' => $request->sizes ?? '52, 54, 56, 58',
            'stock' => $request->stock ?? 10,
            'is_featured' => $request->boolean('is_featured'),
            'badge' => $request->badge,
            'image' => $imagePath,
        ]);

        return redirect()->route('abayas.index')->with('success', 'New Abaya added successfully!');
    }

    // Storefront: Display the details of a single abaya using modern storefront layout
    public function show(Abaya $abaya)
    {
        return app(FrontendController::class)->show($abaya);
    }

    // Admin: Display the edit form
    public function edit(Abaya $abaya)
    {
        $categories = Category::all();
        return view('abayas.edit', compact('abaya', 'categories'));
    }

    // Admin: Update an abaya and save a new image
    public function update(Request $request, Abaya $abaya)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'fabric' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:50',
            'sizes' => 'nullable|string|max:255',
            'stock' => 'nullable|integer|min:0',
            'badge' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $abaya->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('abayas', 'public');
        }

        $abaya->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . $abaya->id,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->filled('sale_price') ? $request->sale_price : null,
            'fabric' => $request->fabric,
            'color' => $request->color,
            'sizes' => $request->sizes ?? '52, 54, 56',
            'stock' => $request->stock ?? $abaya->stock,
            'is_featured' => $request->boolean('is_featured'),
            'badge' => $request->badge,
            'image' => $imagePath,
        ]);

        return redirect()->route('abayas.index')->with('success', 'Abaya updated successfully!');
    }

    // Admin: Delete an abaya
    public function destroy(Abaya $abaya)
    {
        $abaya->delete();
        return redirect()->route('abayas.index')->with('success', 'Abaya deleted successfully!');
    }
}
