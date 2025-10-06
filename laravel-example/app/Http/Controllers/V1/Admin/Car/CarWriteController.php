<?php

namespace App\Http\Controllers\V1\Admin\Car;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Car\CarStoreUpdateRequest;
use App\Models\Car;
use App\Services\Google\GoogleCloudStorageService;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class CarWriteController extends Controller
{
    public function __construct(
        private GoogleCloudStorageService $gcs
    ){}

    /**
     * Store a newly created resource in storage.
     *
     * @param CarStoreUpdateRequest $request
     * @return Response
     */
    public function store(CarStoreUpdateRequest $request): Response
    {
        $data = $request->validated();

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $datePath = now()->format('Y.m.d');
        $filename = 'cars/3d-models/' . $datePath . '-' . Str::uuid() . '.' . $extension;
        $this->gcs->upload($file, $filename);
        $data['file'] = $filename;

        Car::create($data);

        return response()->noContent(Response::HTTP_CREATED);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Car $car
     * @param CarStoreUpdateRequest $request
     * @return Response
     */
    public function update(Car $car, CarStoreUpdateRequest $request): Response
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            if (!empty($car->file)) {
                $this->gcs->delete($car->file);
            }

            $file = $request->file('file');
            $extension = $file->getClientOriginalExtension();
            $datePath = now()->format('Y.m.d');
            $filename = 'cars/3d-models/' . $datePath . '-' . Str::uuid() . '.' . $extension;

            $this->gcs->upload($file, $filename);

            $data['file'] = $filename;
        }

        $car->update($data);

        return response()->noContent(Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Car $car
     * @return Response
     */
    public function delete(Car $car): Response
    {
        $file = $car->file;
        $car->delete();

        if ($file) {
            $this->gcs->delete($file);
        }

        return response()->noContent();
    }
}
