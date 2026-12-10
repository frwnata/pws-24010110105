<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    // Menampilkan semua kota
    public function index()
    {
        return CityResource::collection(
            City::orderBy('code')->paginate(10)
        );
    }

    // Menampilkan kota berdasarkan provinsi
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    // Menampilkan detail kota beserta provinsinya
    public function show(City $city)
    {
        $city->load('province');

        return new CityResource($city);
    }

    // Menambahkan kota
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());

        return (new CityResource($city->load('province')))
            ->response()
            ->setStatusCode(201);
    }

    // Memperbarui kota
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());

        $city->load('province');

        return new CityResource($city);
    }

    // Menghapus kota
    public function destroy(City $city)
    {
        abort_if(
            $city->districts()->exists(),
            409,
            'City still has districts.'
        );

        $city->delete();

        return response()->noContent();
    }
}
