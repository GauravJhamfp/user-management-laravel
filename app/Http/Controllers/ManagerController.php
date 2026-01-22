<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ManagerUser;

class ManagerController extends Controller
{
    /**
     * List all managers
     */
    public function showUsers()
    {
        // $users = User::where('role', '2')
        // ->where('created_by', Auth::id())
        // ->get();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $managerId = $_SESSION['user_id'];

        $manager = User::findOrFail($managerId);

        $users = $manager->managedUsers; 


        return view('manager.users', compact('users'));
    }

    /**
     * Show create manager form
     */
    public function createUsersForm()
    {
        return view('manager.createusers');
    }

    /**
     * Store manager
     */
    public function createUsers(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'profile_image'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        
         $imageName = null;

        if ($request->hasFile('profile_image')) {
            $imageName = time() . '.' . $request->profile_image->extension();
            $request->profile_image->move(public_path('uploads/users'), $imageName);
        }
        // dd($request->file('profile_image'));
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'mobile'     => $request->has('mobile') ? $request->mobile : null,
            'role'       => '2', 
            'password'   => Hash::make($request->password),
            'profile_image' => $imageName,
        ]);

         ManagerUser::create([
            'manager_id' => $_SESSION['user_id'],
            'user_id'    => $user->id,
        ]);

        return redirect()->route('users.list')
            ->with('success', 'User created successfully.');
    }

    /**
     * Show edit manager form
     */
    public function editUsersForm($id)
    {
      
        $user = User::where('role', '2')->findOrFail($id);

        return view('manager.edituser', compact('user'));
    }

    /**
     * Update manager
     */
    public function editUsers(Request $request, $id)
    {
         $user = User::where('role', '2')->findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'profile_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        // dd($request->all());

        $imageName = $user->profile_image; 

            if ($request->hasFile('profile_image')) {

                
                if ($user->profile_image && file_exists(public_path('uploads/users/' . $user->profile_image))) {
                    unlink(public_path('uploads/users/' . $user->profile_image));
                }

                //  NEW IMAGE UPLOAD
                $imageName = time() . '.' . $request->profile_image->extension();
                $request->profile_image->move(public_path('uploads/users'), $imageName);
            }

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'mobile'     => $request->has('mobile') ? $request->mobile : null,
            'profile_image'=> $imageName,
        ]);

        return redirect()->route('users.list')
            ->with('success', 'Users updated successfully.');
    }

    /**
     * Delete manager
     */
    public function deleteUsers($id)
    {
        $users = User::where('role', '2')->findOrFail($id);
        $users->delete();

        return redirect()->route('users.list')
            ->with('success', 'Users deleted successfully.');
    }
}
