<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverRequest;
use App\Http\Resources\CarResource;
use App\Http\Resources\DriverResource;
use App\Http\Resources\RideResource;
use App\Models\Car;
use App\Models\Drivers;
use App\Models\Employees;
use App\Models\JobTitle;
use App\Models\Ride;
use App\Models\User;
use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;


class TestController extends Controller
{
    public function __construct()
    {
//        $this->middleware('auth');
    }
    //
    public function show() {
        /*
        $job_title = JobTitle::find(1);
        $category = Categories::find(13);
        $job = $category->jobTitle;
        // dd($job);
        $categories = $job_title->categories;
        // dd($job_title);
        dd($categories);
        */

        /*$employee = Employees::find(1);
        $user = $employee->user;
        $title = $employee->jobTitle;
        dd($title);*/
        // dd($employee);

        /*$driver = Drivers::find(3);
        $user = $driver->user;
        $car = $driver->car;
        dd($car->category);*/
//        dd($car);
//        dd($user);
//        dd($driver);

//        $drivers = Drivers::all();
//        $cars = Car::all();
        $model = "mustang";
        $category = "economy";

        //фильтр по моделям
        /*
        $rideModels = Ride::whereHas('car', function (Builder $builder) use ($model) {
            $builder->where('name', 'like', $model . '%');
        })->get();
        */

        /*
        $rides = Ride::select('rides.*', 'cars.*')
            ->join('employees', 'employees.id', '=', 'rides.employee_id')
            ->join('cars', 'cars.id', '=', 'rides.car_id')
            ->join('categories', 'categories.id', '=', 'cars.category_id')
            ->where('cars.name', $model)
            //->where('categories.name', $category)
            //->toSql();
            ->get();

        dd($rides);
        */

        //фильтр по категориям

        $rideModels = Ride::whereHas('car.category', function (Builder $builder) use ($category) {
            $builder->where('name', 'like', $category . '%');
            //$builder->orWhere('name', 'like', $category . '%');
        })->get();



        //dd($rideModels);
        //return RideResource::collection($rides);
        //return RideResource::collection($rideModels);
        //dd($rides);
        //$rides = RideResource::collection(Ride::all());

        //dd($rides);
        //return $rides;
        //return  CarResource::collection($cars);
        //return DriverResource::collection($drivers);

//        return "Hello, Valeron";
    }

    public function create() {
        $user_data = [
            "name" => "Valeron2",
            "email" => "valeron2@gmail.com",
            'email_verified_at' => now(),
            'password' => Hash::make('rfk,fcf'),
            'remember_token' => Str::random(10),
        ];

        $user = User::create($user_data);

        dump($user);
        return "Hello, Valeron";
    }

    public function delete() {
        $user = User::find(5);

        $is_delete = $user->delete();

        dump($is_delete);

        return "Delete, user";
    }

    public function firstOrCreate() {

        $user = User::firstOrCreate([
            "name" => "Valeron4"
        ],
        [
                "name" => "Valeron4",
                "email" => "valeron4@gmail.com",
                'email_verified_at' => now(),
                'password' => Hash::make('rfk,fcf'),
                'remember_token' => Str::random(10),
            ]
        );

        dump($user);

        return "Create or return record";
    }

    public function updateOrCreate() {
        $user = User::updateOrCreate([
            "name" => "Valeron4"
        ],
        [
                "name" => "Valeron5",
                "email" => "valeron54@gmail.com",
                'email_verified_at' => now(),
                'password' => Hash::make('rfk,fcf'),
                'remember_token' => Str::random(10),
            ]
        );

        dump($user);

        return "Create or return record";
    }


}
