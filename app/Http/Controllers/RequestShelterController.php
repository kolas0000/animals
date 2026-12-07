<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\RequestShelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RequestShelterController extends Controller
{
    public function store(Request $request)
    {

        if(Auth::user()->role_id == 3) {
             return back()->withErrors(['role' => 'Пользователь с вашей ролью не могут оставлять заявки.']);
        }

        $data = $request->validate([
            'animal_id' => ['required', 'integer', 'exists:animals,id'],
            'meeting_date' => ['required', 'date'],
        ]);

        RequestShelter::create([
            'user_id' => Auth::id(),
            'animal_id' => $data['animal_id'],
            'meeting_date' => $data['meeting_date'],
            'status_id' => 1,
        ]);

        return redirect()->route('animals');
    }

    public function index()
    {
        $applications = RequestShelter::with(['status', 'animal', 'user'])
            ->whereHas('animal.shelter', function ($query) {
                $query->where('owner_id', Auth::id());
            })
            ->get();

        return view('profile.shalter.applications', ['applications' => $applications]);
    }

    public function accept(Request $requests)
    {
        $requests->validate([
            'id_application' => ['required', 'integer', 'exists:request_shelters,id'],
        ]);

        $application = RequestShelter::where('id', $requests->id_application)->firstOrFail();

        if ($application->status_id == 1) {
            $application->update(['status_id' => 2]);
        }

        return redirect()->route('shelter.applications');
    }

    public function reject(Request $requests)
    {
        $requests->validate([
            'id_application' => ['required', 'integer', 'exists:request_shelters,id'],
        ]);

        $application = RequestShelter::where('id', $requests->id_application)
         ->firstOrFail();

        if ($application->status_id == 1) {
            $application->update(['status_id' => 3]);
        }

        return redirect()->route('shelter.applications');
    }

    public function take(Request $requests)
    {
        $requests->validate([
            'id_application' => ['required', 'integer', 'exists:request_shelters,id'],
        ]);

        $application = RequestShelter::where('id', $requests->id_application)->firstOrFail();
        $animal = Animal::findOrFail($application->animal_id);

        if ($application->status_id == 2) {
            $application->update(['status_id' => 4]);
            $animal->update(['status_id' => 2]);
        }

        return redirect()->route('shelter.applications');
    }

    public function cancel(Request $requests)
    {
        $requests->validate([
            'id_application' => ['required', 'integer', 'exists:request_shelters,id'],
        ]);

        $application = RequestShelter::where('id', $requests->id_application)->firstOrFail();

        if ($application->status_id == 3) {
            $application->update(['status_id' => 3]);
        }

        return redirect()->route('shelter.applications');
    }
}
