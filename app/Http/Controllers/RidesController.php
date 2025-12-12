<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Http\Resources\RideResource;
use App\Models\Ride;
use Illuminate\Database\Eloquent\Builder;

class RidesController extends Controller
{
    public function __construct()
    {

    }
    //
    public function index(FilterRequest $request) {
        try {
            $filters = [];

            if ($request->input('category')) {
                $filters['category'] = $request->input('category');
            }

            if ($request->input('model')) {
                $filters['model'] = $request->input('model');
            }

            if (count($filters) === 0) {
                return RideResource::collection(Ride::all());
            }

            if (array_key_exists("model", $filters)) {
                $rideModels = Ride::whereHas('car', function (Builder $builder) use ($filters) {
                    $builder->where('name', 'like', $filters['model'] . '%');

                    if (array_key_exists('category', $filters)) {
                        $builder->whereHas('category', function (Builder $builderCategory) use ($filters) {
                            $builderCategory->where('name', 'like', $filters['category'] . '%');
                        });
                    }
                });
            } else {
                $rideModels = Ride::whereHas('car.category', function (Builder $builder) use ($filters) {
                    $builder->where('name', 'like', $filters['category'] . '%');
                });
            }

            return RideResource::collection($rideModels->get());
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
