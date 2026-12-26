<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

public function index(Request $request)
{
    // Use request('search') directly for better reliability
    $search = $request->query('search');

    $users = User::when($search, function ($query, $search) {
        return $query->where('name', 'like', "%{$search}%")
                     ->orWhere('email', 'like', "%{$search}%");
    })
    ->orderBy('id', 'desc') 
    ->paginate(10)
    ->withQueryString(); 

    return view('admin.users', compact('users'));
}

    // Update user details (Role, Designation, etc.)
    public function update(Request $request, User $user) {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'role' => 'required|integer|in:0,1,2,3',
            'designation' => 'nullable|string|max:100',
        ]);

        $user->update($request->only('name', 'role', 'designation'));
        return back()->with('success', 'User updated successfully.');
    }

    public function updateStatus(User $user) {
    $user->status = !$user->status; // Toggles 1 to 0 or 0 to 1
    $user->save();
    return back()->with('success', 'User status updated successfully.');
}


    // Delete/Remove User
    public function destroy(User $user) {
        $user->delete();
        return back()->with('success', 'User deleted from system.');
    }

public function manualReset(Request $request, User $user) {
    $request->validate([
        'new_password' => 'required|string|min:6|max:18',
    ]);

    $user->update([
        'password' => Hash::make($request->new_password)
    ]);

    return back()->with('success', "Password updated for {$user->name}.");
}

}
