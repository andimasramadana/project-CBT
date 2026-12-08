<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function index()
    {
        $amenities = Amenity::query()->withCount('roomTypes')->orderBy('name')->paginate(25);

        return view('admin.amenities.index', compact('amenities'));
    }

    public function create()
    {
        return view('admin.amenities.form', ['amenity' => new Amenity]);
    }

    public function store(Request $request)
    {
        Amenity::query()->create($this->validatedData($request));

        return to_route('admin.amenities.index')->with('status', 'Fasilitas berhasil dibuat.');
    }

    public function edit(Amenity $amenity)
    {
        return view('admin.amenities.form', compact('amenity'));
    }

    public function update(Request $request, Amenity $amenity)
    {
        $amenity->update($this->validatedData($request, $amenity));

        return to_route('admin.amenities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Amenity $amenity)
    {
        $amenity->delete();

        return to_route('admin.amenities.index')->with('status', 'Fasilitas dihapus dari katalog.');
    }

    private function validatedData(Request $request, ?Amenity $amenity = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('amenities', 'name')->ignore($amenity)],
            'icon' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);
    }
}
