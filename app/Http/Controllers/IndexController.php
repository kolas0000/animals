<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Shelter;

class IndexController extends Controller
{
    public function index()
    {
        $animals = Animal::with(['shelter', 'statusAnimal'])->latest()->limit(4) ->get();

        $shelters = Shelter::withCount('animals')->latest()->limit(3)->get();

        $animalOne = $animals->get(0);
        $animalTwo = $animals->get(1);
        $countAnimalsAll = Animal::where('status_id', 1)->count();
        $countShelterAll = Shelter::count();
       
        
        return view('index', [
            'animals' => $animals,
            'shelters' => $shelters,
            'animalOne' => $animalOne,
            'countAnimalsAll' => $countAnimalsAll,
            'animalTwo' => $animalTwo,
            'countShelterAll' => $countShelterAll,
        ]);
    }
}
