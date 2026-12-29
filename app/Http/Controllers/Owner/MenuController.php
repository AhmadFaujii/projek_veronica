<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('owner.menus.index', compact('menus', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'price' => preg_replace('/\D/', '', (string) $request->input('price')),
        ]);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:99999'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'name.required' => 'Nama menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.min' => 'Harga tidak boleh negatif.',
            'stock.required' => 'Stok menu wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'image.image' => 'File foto menu harus berupa gambar.',
            'image.max' => 'Ukuran foto menu maksimal 2MB.',
        ]);

        $validated['is_available'] = $request->boolean('is_available', true);
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeMenuImage($request);
        }

        Menu::create($validated);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $request->merge([
            'price' => preg_replace('/\D/', '', (string) $request->input('price')),
        ]);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0', 'max:99999'],
            'description' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeMenuImage($request);
        }

        $menu->update($validated);

        return back()->with('success', 'Menu berhasil diperbarui.');
    }

    protected function storeMenuImage(Request $request): string
    {
        $file = $request->file('image');
        $directory = public_path('images/menus');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            .'-'.Str::random(6).'.'.$file->getClientOriginalExtension();

        $file->move($directory, $filename);

        return 'images/menus/'.$filename;
    }

    public function restock(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:99999'],
        ], [
            'amount.required' => 'Jumlah tambahan stok wajib diisi.',
            'amount.integer' => 'Jumlah tambahan stok harus berupa angka bulat.',
            'amount.min' => 'Jumlah tambahan stok minimal 1.',
        ]);

        $menu->increment('stock', (int) $validated['amount']);

        return back()->with('success', "Stok {$menu->name} berhasil ditambah sebanyak {$validated['amount']}.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
