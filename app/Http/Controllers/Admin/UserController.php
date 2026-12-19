<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\{Auth, DB, Hash};
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::select([
                    'users.id',
                    'users.name',
                    'users.email',
                    'users.status',
                    'groups.name as group_name'
                ])
                ->leftJoin('groups', 'users.group_id', '=', 'groups.id')
                ->where('users.company_id', NULL)
                ->where('users.id', '!=', Auth::id());

            return DataTables::of($data)
                ->addColumn('action', function ($row) {
                    return '
                        <div class="dropdown">
                            <button class="btn btn-sm row-action-toggle" type="button" id="userActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false" aria-label="' . __('messages.actions') . '" title="' . __('messages.actions') . '">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu row-action-menu" aria-labelledby="userActions' . $row->id . '">
                                <li><button type="button" class="dropdown-item editUser" data-id="' . $row->id . '"><i class="bi bi-pencil-square me-2"></i>' . __('messages.edit') . '</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger deleteUser" data-id="' . $row->id . '"><i class="bi bi-trash me-2"></i>' . __('messages.delete') . '</button></li>
                            </ul>
                        </div>
                    ';
                })
                ->filterColumn('group_name', function($query,$keyword){
                    $query->where('groups.name','like',"%$keyword%");
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $groups = DB::table('groups')->select('id', 'name')->get();
        return view('admin.users.index', [
            'pageTitle' => __('messages.list_users'),
            'groups' => $groups,
            'breadcrumbs' => [
                ['label' => __('messages.dashboard'), 'url' => '#', 'active' => false],

                ['label' => __('messages.users'), 'url' => '', 'active' => true],
            ]
        ]);
    }

    public function create()
    {
        $groups     = DB::table('groups')->select('id', 'name')->get();
        return view('admin.users.create',  [
            'groups' => $groups,
            'pageTitle' => __('messages.list_users'),
            'breadcrumbs' => [
                            ['label' => __('messages.dashboard'), 'url' => route('admin.dashboard'), 'active' => false],
                ['label' => __('messages.users'), 'url' => '', 'active' => false],
                ['label' => __('messages.add'), 'url' => '', 'active' => true],
            ]
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'group_id' => 'required|exists:groups,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'group_id' => $request->group_id,
            'company_id' => null,
            'password' => Hash::make($request->password),
        ]);

        // die($quest);
        return redirect()->route('users.index')->with('success', __('messages.user_created_successfully'))->with('activity_logged', true);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json(['user' => $user]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'sometimes|in:active,inactive,1,0',
            'group_id' => 'required|exists:groups,id',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'group_id' => $request->group_id,
            ...($request->filled('password') ? ['password' => Hash::make($request->password)] : []),
            ...($request->has('status') ? ['status' => $request->status] : []),
        ]);
        if (!$user->isActive() || $request->filled('password')) {
            $user->tokens()->delete();
        }
        return response()->json(['success' => 'User updated successfully.', 'activity_logged' => true]);
    }




    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot delete your own account while logged in.'
            ], 403);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'status' => 'success',
            'activity_logged' => true,
            'message' => 'User deleted successfully.'
        ]);
    }



}
