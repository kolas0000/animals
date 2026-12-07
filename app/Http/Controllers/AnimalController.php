<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Shelter;
use App\Models\StatusAnimal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnimalController extends Controller
{
    public function MyanimalShow(int $id)
    {
        $myAnimal = Animal::where('id', $id)->first();

        return view('profile.user.Myanimal', ['myAnimal' => $myAnimal]);
    }

    public function ShowAnimals()
    {
        $animals = Animal::with('statusAnimal', 'shelter')->get();

        return view('profile.admin.animals', ['animals' => $animals]);
    }

    public function ShowAnimalsAll(Request $requests)
    {
        $query = Animal::with('statusAnimal', 'shelter');
        
        if (!empty($requests->filterOne)) {
            $query->where('shelter_id', $requests->filterOne);
        }

        if (!empty($requests->filterTwo)) {
            $query->where('status_id', $requests->filterTwo);
        }
        // dd($query);
        $animals = $query->get();

        $shelters = Shelter::all();
        $statuses = StatusAnimal::all();

        return view('animals', ['animals' => $animals, 'shelters' => $shelters, 'statuses' => $statuses]);
    }

    public function EditAnimal(Request $requests)
    {
        $animal = Animal::findOrFail($requests->id_animal);

        return view('profile.admin.editAnimal', ['animal' => $animal]);
    }

    public function UpdateAnimal(Request $requests)
    {
        $requests->validate([
            'id_animal' => ['required', 'integer', 'exists:animals,id'],
            'name' => ['required', 'string'],
            'type' => ['required', 'string'],
            'age' => ['required', 'date'],
            'desc' => ['required', 'string'],
            'photo' => ['required', 'file'],
        ]);
        $path = $requests->file('photo')->store('image', 'public');

        Animal::where('id', '=', $requests->id_animal)->update([
            'name' => $requests->name,
            'type' => $requests->type,
            'age' => $requests->age,
            'desc' => $requests->desc,
            'photo' => $path,
        ]);

        return redirect()->route('admin.animals');
    }

    public function ShowShelterAnimals()
    {
        $shelter = Shelter::where('owner_id', Auth::id())->firstOrFail();
        $animals = $shelter->animals()->with('statusAnimal')->get();

        return view('profile.shalter.pets', ['animals' => $animals]);
    }

    public function CreateShelterAnimal()
    {
        $statuses = StatusAnimal::all();

        return view('profile.shalter.createAnimal', ['statuses' => $statuses]);
    }

    public function StoreShelterAnimal(Request $requests)
    {
        $requests->validate([
            'name' => ['required', 'string'],
            'type' => ['required', 'string'],
            'age' => ['required'],
            'desc' => ['required', 'string'],
            'photo' => ['required'],
        ]);

        $shelter = Shelter::where('owner_id', Auth::id())->firstOrFail();

        $path = $requests->file('photo')->store('image', 'public');

        Animal::create([
            'name' => $requests->name,
            'type' => $requests->type,
            'age' => $requests->age,
            'desc' => $requests->desc,
            'status_id' => 1,
            'shelter_id' => $shelter->id,
            'photo' => $path,
        ]);

        return redirect()->route('shelter.pets');
    }

    public function EditShelterAnimal(Request $requests)
    {
        $requests->validate([
            'id_animal' => ['required', 'integer'],
        ]);

        $shelter = Shelter::where('owner_id', Auth::id())->firstOrFail();
        $animal = $shelter->animals()->findOrFail($requests->id_animal);

        return view('profile.shalter.updateData', ['animal' => $animal]);
    }

    public function UpdateShelterAnimal(Request $requests)
    {
        $requests->validate([
            'id_animal' => ['required', 'integer'],
            'name' => ['required', 'string'],
            'type' => ['required', 'string'],
            'age' => ['required', 'date'],
            'desc' => ['required', 'string'],
            'photo' => ['nullable', 'file'],
        ]);

        $shelter = Shelter::where('owner_id', Auth::id())->firstOrFail();
        $animal = $shelter->animals()->findOrFail($requests->id_animal);

        Animal::where('id', '=', $animal->id)->update([
            'name' => $requests->name,
            'type' => $requests->type,
            'age' => $requests->age,
            'desc' => $requests->desc,
            'photo' => $requests->hasFile('photo')
                ? $requests->file('photo')->store('image', 'public')
                : $animal->photo,
        ]);

        return redirect()->route('shelter.pets');
    }
}
