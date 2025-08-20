<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Symfony\Contracts\Service\Attribute\Required;
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    public function login()
    {
    return view('auth/login');
    }

    public function storelogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);
    
        // Ambil data email dan password dari input form
        $credentials = $request->only('email', 'password');
    
        // Cek login untuk Admin
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
    
            $user = Auth::user(); // Ambil pengguna yang sedang login

            // Tambahkan log untuk memeriksa level pengguna
            Log::info('User Level: ' . $user->level);
            // Cek level pengguna setelah login
            $user = Auth::user(); // Ambil pengguna yang sedang login
            if ($user->level == 'User') {
                Alert::toast('anda berhasil login user', 'success');
                return redirect()->route('menuhome');
            } elseif ($user->level == 'Admin' || $user->level == 'SuperAdmin') {
                Alert::toast('anda berhasil login admin', 'success');
                return redirect()->route('admin.home');
            }
        }
        Alert::error('Email atau password tidak valid', 'gagal login');
        return back();
    }

    public function register()
    {
        return view('auth/register');
    }

    public function storeregister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'password' => 'required',
            'no_hp' => 'required|digits_between:10,13',
            'confirm_password'=>'required|same:password',
        ], [
            'password.min' => 'Password harus minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user=new User([
            'name'=>$request->name,
            'email'=>$request->email,
            'no_hp'=>$request->no_hp,
            'password'=>hash::make($request->password),
            'level'=>'User',
        ]);

        $user->save();
        Alert::toast('anda berhasil registrasi', 'silahkan login');
        return redirect()->route('login.aksi');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

     // **User Management Methods**

     public function indexUsers(Request $request)
     {
         // Hanya admin yang dapat mengakses
         if (Auth::user()->level !== 'SuperAdmin') {
             abort(403, 'Unauthorized');
         }

         $search = $request->input('search');
         $role = $request->input('level'); // Ambil filter role dari request

         $user = User::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('no_hp', 'like', "%{$search}%");
        })
        ->when($role, function ($query, $role) {
            if ($role !== 'all') { // Jika bukan "Semua Role"
                return $query->where('level', $role);
            }
        })
        ->paginate(10); // Menampilkan 10 user per halaman

         return view('admin.user.index', compact('user'));
     }
 
     public function createUser()
     {
         // Hanya admin yang dapat mengakses
         if (Auth::user()->level !== 'SuperAdmin') {
             abort(403, 'Unauthorized');
         }
 
         return view('admin.user.create');
     }
 
     public function storeUser(Request $request)
     {
         $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|string|min:8|confirmed',
            'level' => 'required|in:SuperAdmin,Admin,User',
            'no_hp' => 'required|digits_between:10,13',
        ], [
            'password.min' => 'Password harus minimal 8 karakter.',
            'confirm.password' => 'Konfirmasi password tidak cocok.',
        ]);
 
        $users = new User([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'level' => $request->level,
        ]);
 
         $users->save();
 
         Alert::toast('User berhasil ditambahkan!', 'success');
         return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan!');
     }

     public function editUser(User $user)
    {
        // Hanya SuperAdmin yang dapat mengakses
        if (Auth::user()->level !== 'SuperAdmin') {
            abort(403, 'Unauthorized');
        }

        return view('admin.user.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:user,email,' . $user->id,
        'password' => 'nullable|string|min:8|confirmed',
        'level' => 'required|in:SuperAdmin,Admin,User',
        'no_hp' => 'required|digits_between:10,13',
    ], [
        'password.min' => 'Password harus minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'no_hp' => $request->no_hp,
        'level' => $request->level,
        'password' => $request->password ? Hash::make($request->password) : $user->password,
    ]);

    $user->save();

    Alert::toast('User berhasil diperbarui!', 'success');
    return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
}
 
    public function destroyUser(User $user)
    {
         // Hanya Super admin yang dapat mengakses
         if (Auth::user()->level !== 'SuperAdmin') {
             abort(403, 'Unauthorized');
         }
 
         $user->delete();
         return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }

    // **Validation Methods**
    public function validateName(Request $request)
    {
        $exists = User::where('name', $request->value)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function validateEmail(Request $request)
    {
        $exists = User::where('email', $request->value)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function validateNoHp(Request $request)
    {
        $exists = User::where('no_hp', $request->value)->exists();
        return response()->json(['exists' => $exists]);
    }
}
