<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\LogActivity;

class UserController extends Controller
{
    use LogActivity;
    
    public function index()
    {
        $users = \App\Models\User::all();
        return view('admin.user.index', compact('users'));
    }
    
    public function store(Request $request)
    {
    
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'no_hp' => 'nullable|string|max:15',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,kasir,owner',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status_users' => 'aktif',
        ]);
        
        $this->logActivity('create_user', 'Menambahkan user baru: ' . $user->username . ' (' . $user->name . ') sebagai ' . ($user->role == 'admin' ? 'Administrator' : ($user->role == 'owner' ? 'Owner' : 'Kasir')));
        
        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'no_hp' => 'nullable|string|max:15',
            'role' => 'required|in:admin,kasir,owner',
        ]);
        
        $data = $request->only('name', 'username', 'email', 'no_hp', 'role');
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        
        $user->update($data);
        
        $this->logActivity('update_user', 'Mengupdate user: ' . $user->username);
        
        return redirect()->route('admin.user.index')->with('success', 'User berhasil diupdate');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role == 'owner' && $user->id == auth()->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri');
        }
        
        $this->logActivity('delete_user', 'Menghapus user: ' . $user->username);
        $user->delete();
        
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus');
    }
    
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role == 'owner' && $user->id == auth()->user()->id) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri');
        }
        
        $oldStatus = $user->status_users;
        $user->status_users = $user->status_users == 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();
        
        $this->logActivity('toggle_user', 'Mengubah status user: ' . $user->username . ' dari ' . ($oldStatus == 'aktif' ? 'Aktif' : 'Nonaktif') . ' menjadi ' . ($user->status_users == 'aktif' ? 'Aktif' : 'Nonaktif'));
        
        return redirect()->route('admin.user.index')->with('success', 'Status user berhasil diubah');
    }
    
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role == 'owner' && $user->id == auth()->user()->id) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat mengubah role sendiri']);
        }
        
        $oldRole = $user->role;
        $user->role = $request->role;
        $user->save();
        
        $this->logActivity('update_role', 'Mengubah role user: ' . $user->username . ' dari ' . $oldRole . ' menjadi ' . $request->role);
        
        return response()->json(['success' => true]);
    }
}