<?php

namespace App\Http\Controllers;

use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShelterController extends Controller
{
    public function ShowSheltersAll()
    {
        $shelters = Shelter::withCount('animals')->get();

        return view('shalters', ['shelters' => $shelters]);
    }

    public function ShowShelters()
    {
        $shelters = Shelter::with('owner')->get();

        return view('profile.admin.shelters', ['shelters' => $shelters]);
    }

    public function CreateShelter()
    {

        if (Shelter::where('owner_id', Auth::id())->count() >= 1) {
            return redirect()->route('home');
        }

        return view('profile.shalter.createShelter');
    }

    public function StoreShelter(Request $requests)
    {

        if (Shelter::where('owner_id', Auth::id())->count() >= 1) {
            return redirect()->route('home');
        }

        $requests->validate([
            'name' => ['required', 'string'],
            'address' => ['required', 'string'],
            'desc' => ['required', 'string'],
        ]);

        Shelter::create([
            'name' => $requests->name,
            'address' => $requests->address,
            'desc' => $requests->desc,
            'owner_id' => Auth::id(),
        ]);

        return redirect()->route('home');
    }

    public function EditShelter(Request $requests)
    {
        $shelter = Shelter::findOrFail($requests->id_shelter);

        return view('profile.admin.editShelter', ['shelter' => $shelter]);
    }

    public function UpdateShelter(Request $requests)
    {
        $requests->validate([
            'id_shelter' => ['required', 'integer', 'exists:shelters,id'],
            'name' => ['required', 'string'],
            'address' => ['required', 'string'],
            'desc' => ['required', 'string'],
        ]);

        Shelter::where('id', '=', $requests->id_shelter)->update([
            'name' => $requests->name,
            'address' => $requests->address,
            'desc' => $requests->desc,
        ]);

        return redirect()->route('admin.shelters');
    }

    public function FreezeShelter(Request $requests)
    {
        Shelter::where('id', '=', $requests->id_shelter)->update([
            'is_frozen' => 1,
        ]);

        return redirect()->route('admin.shelters');
    }

    public function DefrostShelter(Request $requests)
    {
        Shelter::where('id', '=', $requests->id_shelter)->update([
            'is_frozen' => 0,
        ]);

        return redirect()->route('admin.shelters');
    }
}
