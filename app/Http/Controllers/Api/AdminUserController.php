<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = AdminUser::select('id', 'name', 'email', 'role', 'status', 'created_at')
                          ->orderBy('created_at', 'desc')
                          ->get()
                          ->map(function ($user) {
                              return [
                                  'id' => $user->id,
                                  'name' => $user->name,
                                  'email' => $user->email,
                                  'role' => $user->role,
                                  'role_text' => $user->role_text,
                                  'status' => $user->status,
                                  'status_text' => $user->status_text,
                                  'created_at' => $user->created_at->format('d/m/Y H:i')
                              ];
                          });

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin_users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user,moderator',
            'status' => 'required|in:active,inactive'
        ]);

        $user = AdminUser::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'role_text' => $user->role_text,
                'status' => $user->status,
                'status_text' => $user->status_text,
                'created_at' => $user->created_at->format('d/m/Y H:i')
            ]
        ], 201);
    }

    public function show(AdminUser $adminUser)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $adminUser->id,
                'name' => $adminUser->name,
                'email' => $adminUser->email,
                'role' => $adminUser->role,
                'role_text' => $adminUser->role_text,
                'status' => $adminUser->status,
                'status_text' => $adminUser->status_text,
                'created_at' => $adminUser->created_at->format('d/m/Y H:i')
            ]
        ]);
    }

    public function update(Request $request, AdminUser $adminUser)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('admin_users')->ignore($adminUser->id)],
            'role' => 'required|in:admin,user,moderator',
            'status' => 'required|in:active,inactive',
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status
        ];

        if ($request->filled('password')) {
            $updateData['password'] = $request->password;
        }

        $adminUser->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'data' => [
                'id' => $adminUser->id,
                'name' => $adminUser->name,
                'email' => $adminUser->email,
                'role' => $adminUser->role,
                'role_text' => $adminUser->role_text,
                'status' => $adminUser->status,
                'status_text' => $adminUser->status_text,
                'created_at' => $adminUser->created_at->format('d/m/Y H:i')
            ]
        ]);
    }

    public function destroy(AdminUser $adminUser)
    {
        $adminUser->delete();

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente'
        ]);
    }
}