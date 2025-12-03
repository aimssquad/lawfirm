<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends BaseController
{
    public function index(Request $request)
    {
        $query = User::query();

        // Role filter
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        // Search filter
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->select('id', 'name', 'email', 'role', 'phone')->get();

        return $this->success($users);
    }

    public function show(string $id)
    {
        $user = User::findOrFail($id);
        return $this->success($user);
    }
}
