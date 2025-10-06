<?php

namespace App\Http\Controllers\V1\Admin\Car;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\Car\CarIndexResource;
use App\Http\Resources\Admin\Car\CarShowResource;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CarReadController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $cars = Car::orderByDesc('id')
            ->when($request->input('make'), fn($query) =>
                $query->where('make', 'like', "%{$request->input('make')}%")
            )
            ->when($request->input('model'), fn($query) =>
                $query->where('model', 'like', "%{$request->input('model')}%")
            )
            ->paginate(20);
        return CarIndexResource::collection($cars);
    }

    /**
     * Display the specified resource.
     *
     * @param Car $car
     * @return CarShowResource
     */
    public function show(Car $car): CarShowResource
    {
        return new CarShowResource($car);
    }
}
