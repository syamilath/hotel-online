<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RestaurantMenu;
use Illuminate\Support\Facades\Storage;

class RestaurantMenuController extends Controller
{
    public function index()
    {
         $menus = RestaurantMenu::orderBy('name')->get();

        $totalAvailable = $menus->where('status', 'available')->count();
        $totalUnavailable = $menus->where('status', 'unavailable')->count();

    return view('be.restaurant-menus.index', [
        'menus'            => $menus,
        'totalMenu'        => $menus->count(),
        'totalAvailable'   => $totalAvailable,
        'totalUnavailable' => $totalUnavailable,
        'hargaTerendah'    => $menus->min('price') ?? 0,
        'hargaTertinggi'   => $menus->max('price') ?? 0,
        'hargaRataRata'    => $menus->avg('price') ?? 0,
    ]);
    }

    public function create()
    {
        return view('be.restaurant-menus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_menus,name',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5048',
            'status' => 'required|in:available,unavailable',
        ]);

        $data = $request->only('name', 'description', 'price', 'status');

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $file = $request->file('foto');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('restaurant-menus', $fileName, 'public');
            $data['foto_url'] = 'restaurant-menus/' . $fileName;
        }

        RestaurantMenu::create($data);

        return redirect()->route('restaurant-menus.index')->with('success', 'Menu restoran berhasil ditambahkan.');
    }

    public function edit(RestaurantMenu $restaurantMenu)
    {
        return view('be.restaurant-menus.edit', compact('restaurantMenu'));
    }

    public function update(Request $request, RestaurantMenu $restaurantMenu)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_menus,name,' . $restaurantMenu->id,
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5048',
            'status' => 'required|in:available,unavailable',
        ]);

        $data = $request->only('name', 'description', 'price', 'status');

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            // Delete old image if exists
            if ($restaurantMenu->foto_url && Storage::disk('public')->exists($restaurantMenu->foto_url)) {
                Storage::disk('public')->delete($restaurantMenu->foto_url);
            }

            // Store new image
            $file = $request->file('foto');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('restaurant-menus', $fileName, 'public');
            $data['foto_url'] = 'restaurant-menus/' . $fileName;
        }

        $restaurantMenu->update($data);

        return redirect()->route('restaurant-menus.index')->with('success', 'Menu restoran berhasil diupdate.');
    }

    public function destroy(RestaurantMenu $restaurantMenu)
    {
        // Delete image if exists
        if ($restaurantMenu->foto_url && Storage::disk('public')->exists($restaurantMenu->foto_url)) {
            Storage::disk('public')->delete($restaurantMenu->foto_url);
        }

        $restaurantMenu->delete();
        return redirect()->route('restaurant-menus.index')->with('success', 'Menu restoran berhasil dihapus.');
    }
}
