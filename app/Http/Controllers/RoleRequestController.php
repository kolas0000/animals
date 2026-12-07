<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\RoleRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RoleRequestController extends Controller
{
    public function create(Request $request)
    {
        $roles = Role::where('id', '!=', $request->user()->role_id)->where('id', '!=', 2)->get();

        return view('profile.user.editMyRole', compact('roles'));
    }

    public function store(Request $request)
    {
        if (RoleRequest::where('user_id', '=', Auth::id())->where('status_id', '=', '1')->count() == 0) {
            $user = $request->user();
            $data = $request->validate([
                'role_id' => [
                    'required',
                    'exists:roles,id',
                    Rule::notIn([$user->role_id]),
                ],
            ]);

            RoleRequest::create([
                'user_id' => $user->id,
                'role_id' => $data['role_id'],
                'status_id' => 1,
            ]);

            return redirect()->route('role-form.create')
                ->with('success', 'Заявка отправлена администратору.');
        } else {
            return redirect()->route('role-form.create')
                ->with('dunger', 'У вас уже есть заявка на рассмотрении! ');
        }

    }

    public function ShowRoleRequest()
    {
        $roleRequests = RoleRequest::where('status_id', '=', 1)->with('user', 'role')->get();

        return view('profile.admin.moderation', ['roleRequests' => $roleRequests]);
    }

    public function acceptRoleRequest(Request $requests)
    {
        $roleRequest = RoleRequest::findOrFail($requests->id_request);

        if ($roleRequest->status_id == '1') {
            User::where('id', '=', $roleRequest->user_id)->update([
                'role_id' => $roleRequest->role_id,
            ]);

            RoleRequest::where('id', '=', $requests->id_request)->update([
                'status_id' => 3,
            ]);
        }

        return redirect()->route('admin.moderation');
    }

    public function rejectRoleRequest(Request $requests)
    {
        $roleRequest = RoleRequest::findOrFail($requests->id_request);

        if ($roleRequest->status_id == '1') {
            $roleRequest->update([
                'status_id' => 2,
            ]);
        }

        return redirect()->route('admin.moderation');
    }
}
