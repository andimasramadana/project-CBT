<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Models\Amenity;
use App\Models\RoomType;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::query()->withCount('rooms')->orderBy('sort_order')->paginate(15);

        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room-types.form', [
            'roomType' => new RoomType,
            'amenities' => Amenity::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreRoomTypeRequest $request)
    {
        $roomType = DB::transaction(function () use ($request): RoomType {
            $data = $request->validated();
            $amenityIds = $data['amenities'] ?? [];
            $imageFile = $data['image_file'] ?? null;
            $imageUrl = $data['image_url'] ?? null;
            $data['rating_score'] = (int) $data['rating_stars'] * 2;
            unset($data['amenities'], $data['image_file'], $data['image_url'], $data['rating_stars']);

            $data['slug'] = Str::slug(($data['slug'] ?? null) ?: $data['name']);
            $data['sort_order'] = (RoomType::query()->max('sort_order') ?? -1) + 1;
            $data['image'] = $imageFile ? $this->storeImage($imageFile) : $imageUrl;

            $roomType = RoomType::query()->create($data);
            $roomType->amenities()->sync($amenityIds);

            return $roomType;
        });

        return to_route('admin.room-types.edit', $roomType)->with('status', 'Tipe kamar berhasil dibuat.');
    }

    public function edit(RoomType $roomType)
    {
        return view('admin.room-types.form', [
            'roomType' => $roomType->load('amenities'),
            'amenities' => Amenity::query()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreRoomTypeRequest $request, RoomType $roomType)
    {
        DB::transaction(function () use ($request, $roomType): void {
            $data = $request->validated();
            $amenityIds = $data['amenities'] ?? [];
            $imageFile = $data['image_file'] ?? null;
            $imageUrl = $data['image_url'] ?? null;
            $data['rating_score'] = (int) $data['rating_stars'] * 2;
            unset($data['amenities'], $data['image_file'], $data['image_url'], $data['rating_stars']);

            $data['slug'] = Str::slug(($data['slug'] ?? null) ?: ($roomType->slug ?: $data['name']));
            if ($imageFile) {
                $data['image'] = $this->storeImage($imageFile);
            } elseif ($imageUrl) {
                $data['image'] = $imageUrl;
            }

            $roomType->update($data);
            $roomType->amenities()->sync($amenityIds);
        });

        return to_route('admin.room-types.edit', $roomType)->with('status', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return to_route('admin.room-types.index')->with('status', 'Tipe kamar berhasil dihapus.');
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = Storage::disk('public')->putFile('room-types', $image);

        if ($path === false) {
            throw new RuntimeException('Gambar kamar gagal disimpan.');
        }

        return $path;
    }
}
