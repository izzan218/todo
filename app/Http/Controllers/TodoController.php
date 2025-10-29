<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }

    public function registerAccount(Request $request)
    {
        // validasi input
        $request->validate([
            'email'    => 'required|email:dns',
            'username' => 'required|min:4|max:8',
            'password' => 'required|min:4',
            'name'     => 'required|min:3',
        ]);

        // input data ke db
        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        //redirect ke halaman login setelah berhasil register
        return redirect('/')->with('success', 'Berhasil menambahkan akun! silahkan login.');
    }

    public function auth(Request $request)
    {
        $request->validate([
            'username' => 'required|exists:users,username',
            'password' => 'required',
        ], [
            'username.exists' => "This username doesn't exist"
        ]);

        $user = $request->only('username', 'password');
        if (Auth::attempt($user)) {
            return redirect()->route('todo.index');
        } else {
            // jika login gagal
            return redirect('/')->with('fail', 'Gagal login, periksa dan coba lagi!');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function updateTocomplated($id)
    {
        Todo::where('id', '=', $id)->update([
            'status' => 1,
            'done_time' => \Carbon\Carbon::now(),
        ]);
        return redirect()->back()->with('done', 'ToDo telah selesai dikerjakan!');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $todos = Todo::where('user_id', '=', Auth::user()->id)->get();
        return view('dashboard.index', compact('todos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //menampilkan halaman input form tambah data
        return view('dashboard.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi form
        $request->validate([
            'title' => 'required|min:3',
            'date' => 'required',
            'description' => 'required|min:8',
        ]);

        // Kirim data ke database ke table todos : model Todo
        Todo::create([
            'title'       => $request->title,
            'date'        => $request->date,
            'description' => $request->description,
            'user_id'     => Auth::user()->id, // supaya tahu todo ini punya siapa
            'status'      => 0, // default status = belum dikerjakan
        ]);

        // kalau berhasil tambah ke db, diarahkan ke dashboard + pesan sukses
        return redirect()->route('todo.index')->with('addTodo', 'Berhasil menambahkan data Todo!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todo $todo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $todo = Todo::where('id', $id)->first();
        return view('dashboard.edit', compact('todo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // validasi
        $request->validate([
            'title' => 'required|min:3',
            'date' => 'required',
            'description' => 'required|min:8',
        ]);
        //
        Todo::where('id', $id)->update([
            'title' => $request->title,
            'date' => $request->date,
            'description' => $request->description,
            'user_id' => Auth::user()->id,
            'status' => 0,
        ]);
        //
        return redirect()->route('todo.index')->with('successUpdate', 'Berhasil mengubah data!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //cari data yg mau dihapus, kalo ketemu langsung hapus
        Todo::where('id', $id)->delete();
        //kalau berhasil arahin balik ke halaman data dengan pemberitahuan
        return redirect()->route('todo.index')->with('successDelete', 'Berhasil hapus data Todo!');
    }

    
}
