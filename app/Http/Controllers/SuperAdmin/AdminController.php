<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Admin list
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        $totalAdmins = $admins->count();
        return view('super_admin.dashboard', compact('admins', 'totalAdmins'));
    }

    // Create admin form
    public function create()
    {
        return view('super_admin.create');
    }

    // Store admin
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->route('super_admin.dashboard')->with('success', 'Admin created successfully!');
    }

    // Edit admin form
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('super_admin.edit', compact('admin'));
    }

    // Update admin
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,$id",
            'password' => 'nullable|min:6|confirmed',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;

        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('super_admin.dashboard')->with('success', 'Admin updated successfully!');
    }

    // Delete admin
    public function destroy($id)
    {
        $admin = User::findOrFail($id);
        $admin->delete();

        return redirect()->route('super_admin.dashboard')->with('success', 'Admin deleted successfully!');
    }
    //Total Admins
    public function totalAdmins(){
        $admins = User::where('role', 'admin')->get();
                $totalAdmins = $admins->count();
        return view('super_admin.totalAdmins', compact('admins', 'totalAdmins'));
    }
    
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
