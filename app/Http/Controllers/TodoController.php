<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    /**
     * Menampilkan daftar todo.
     */
    public function index()
    {
        $todos = Todo::where('user_id' , "=", Auth::user()->id)->get();
        return view('dashboard.index', compact('todos'));
    }

    /**
     * Menyimpan todo baru ke database.
     * (Dalam kasus ini: register user)
     */
    public function store(Request $request)
    {
        // validasi form
        $request->validate([
            'title' => 'required|min:3',
            'date' => 'required',
            'description' => 'required|min:8',
        ]);
        Todo::create([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
            'user_id' =>Auth::user()->id,
            'status' => 0,
        ]);
        return redirect()->route('todo.index')->with('addTodo', 'Berhasil menambahkan data Todo!');
        // Input data ke db
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);



        // Redirect kemana setelah berhasil tambah data + dikirim pemberitahuan
        return redirect('/login')->with('success', 'berhasil menambahkan akun!, silakan login.');
    }

    public function login()
    {
        return view('dashboard.login');
    }

    public function register()
    {
        return view('register');
    }
    
    public function auth(Request $request)
    {
        $request->validate([
            'username' =>'required|exists:users,username',
            'password' =>'required',
        ],[
            'username.exists' =>"This username doesn't exists"
        ]);

        $user = $request->only('username', 'password');
        if (Auth::attempt($user)) {
            return redirect()->route('todo.index');
        } else {
            // dd('salah');
            return redirect('/')->with('fail', "Gagal login,periksa dan coba lagi!");
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
    
    public function create()
    {
        //menampilkan halaman input form tambah data
        return view('dashboard.create');
    }

    public function update(Request $request, $id)
    {
    //validasi
    $request->validate([
        'title' => 'required|min:3',
        'date' => 'required',
        'description' => 'required|min:8',
    ]);
    // cari baris data yang punya value column id sama dengan id yang dikirim ke route
    Todo::where('id', $id)->update([
        'title' => $request->title,
        'date' => $request->date,
        'description' => $request->description,
        'user_id' => Auth::user()->id,
        'status' => 0,
    ]);
    // kalau berhasil, arahkan ke halaman data dengan pemberitahuan berhasil
    return redirect()->route('todo.index')->with('successUpdate', 'Berhasil mengubah data!');
    }  

    public function destroy($id)
    {
    //cari data yang mau dihapus, kalo ketemu langsung hapus datanya
    Todo::where('id', $id)->delete();
    // kalau berhasil arahin balik ke halaman data dengan pemberitahuan
    return redirect()->route('todo.index')->with('successDelete', 'Berhasil menghapus data ToDo!');
    }

    public function updateToComplated($id)
{
    // cari data yang akan diupdate
    // baru setelahnya data di update ke database melalui model
    Todo::where('id', '=', $id)->update([
        'status' => 1,
        'done_time' => \Carbon\Carbon::now(),
    ]);
    return redirect()->back()->with('done', 'ToDo telah selesai dikerjakan!');
}

}


