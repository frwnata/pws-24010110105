<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    // Menampilkan semua kecamatan
    public function index()
    {
        return DistrictResource::collection(
            District::with('city')->orderBy('code')->paginate(10)
        );
    }

    // Menampilkan kecamatan berdasarkan kota
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->with('city')->orderBy('code')->paginate(10)
        );
    }

    // Menampilkan detail kecamatan
    public function show(District $district)
    {
        $district->load('city');

        return new DistrictResource($district);
    }

    // Menambahkan kecamatan
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district->load('city')))
            ->response()
            ->setStatusCode(201);
    }

    // Memperbarui kecamatan
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());
        $district->load('city');

        return new DistrictResource($district);
    }

    // Menghapus kecamatan
    public function destroy(District $district)
    {
        $district->delete();

        return response()->noContent();
    }

    // Memulihkan kecamatan yang sudah dihapus
    public function restore(int $id)
    {
        $district = District::onlyTrashed()->find($id);

        abort_if(!$district, 404, 'Data not found.');

        $city = City::withTrashed()->find($district->city_id);

        abort_if(
            $city && $city->trashed(),
            409,
            'City is deleted.'
        );

        $district->restore();

        return new DistrictResource($district->load('city'));
    }
}
