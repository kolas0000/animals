<?php

namespace App\Http\Controllers;

use App\Models\RequestShelter;
use App\Models\Shelter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $hasShelter = Shelter::where('owner_id', '=', Auth::id())->exists();

        return view('profile.index', [
            'user' => Auth::user(),
            'ownedShelterCount' => Shelter::where('owner_id', Auth::id())->count(),
            'hasShelter' => $hasShelter,
        ]);
    }

    public function requests()
    {
        $shelterRequests = RequestShelter::with('status', 'animal.shelter', 'review')
            ->where('user_id', Auth::id())
            ->get();

        return view('profile.user.application', ['shelterRequests' => $shelterRequests]);
    }

    public function ShowUsers()
    {
        $Users = User::where('id', '!=', Auth::id())->with('Role')->get();

        return view('profile.admin.users', ['users' => $Users]);
    }

    public function DeleteUser(Request $requests)
    {
        $user = User::findOrFail($requests->id_user);

        if ($user->role_id != 4) {
            User::where('id', '=', $requests->id_user)->update([
                'previous_role_id' => $user->role_id,
                'role_id' => 4,
            ]);
        }

        return redirect()->route('admin.users');
    }

    public function defrostUser(Request $requests)
    {
        $user = User::findOrFail($requests->id_user);

        if ($user->previous_role_id != null) {
            User::where('id', '=', $requests->id_user)->update([
                'role_id' => $user->previous_role_id,
                'previous_role_id' => null,
            ]);
        }

        return redirect()->route('admin.users');
    }

    public function updateData(Request $requests)
    {
        $user = Auth::user();

        $validated = $requests->validate([
            'login' => ['required', 'min:5', Rule::unique('users', 'username')->ignore(Auth::id())],
            'fullname' => ['required'],
            'phone' => ['required', Rule::unique('users', 'phone')->ignore(Auth::id()), 'regex:/^8-[0-9]{3}-[0-9]{3}-[0-9]{4}$/'],
            'email' => ['required', Rule::unique('users', 'email')->ignore(Auth::id())],
            'birthday' => ['required', 'date', 'before_or_equal:-18 years'],
        ], [
            'birthday.required' => 'Дата рождения обязательна.',
            'birthday.date' => 'Введите корректную дату рождения.',
            'birthday.before_or_equal' => 'Возраст должен быть не меньше 18 лет.',
            'login.required' => 'Логин обязательный.',
            'login.min' => 'Логин минимум 5 символов.',
            'fullname.required' => 'ФИО обязательное.',
            'phone.required' => 'Телефон обязательный.',
            'email.required' => 'Почта обязательная.',
        ]);

        $data = [
            'username' => $requests->login,
            'fullname' => $requests->fullname,
            'phone' => $requests->phone,
            'email' => $requests->email,
            'birthday' => $validated['birthday'],
        ];

        User::where('id', '=', $user->id)->update($data);

        return redirect()->route('home');
    }
}
