<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // WAJIB: Untuk handle file
use Illuminate\Support\Facades\Hash;

class AuthorController extends Controller
{
    /**
     * Display a listing of the authors.
     */
    public function index()
    {
        $authors = User::where('role', User::ROLE_AUTHOR)
                    ->latest()
                    ->paginate(10);

        return view('author.index', compact('authors'));
    }

    /**
     * Show the form for creating a new author.
     */
    public function create()
    {
        return view('author.create');
    }

    /**
     * Store a newly created author.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'avatar'   => 'nullable|image|max:5120', // Validasi Gambar (Max 5MB)
            'status'   => 'boolean',
        ]);

        // 1. Hash Password
        $data['password'] = Hash::make($data['password']);
        
        // 2. Set Role & Status
        $data['role'] = User::ROLE_AUTHOR;
        $data['status'] = $request->boolean('status', true); // Default true jika tidak ada

        // 3. Handle Upload Avatar (BARU)
        if ($request->hasFile('avatar')) {
            // Simpan ke folder public/storage/users
            $data['avatar'] = $request->file('avatar')->store('users', 'public');
        }

        User::create($data);

        return redirect()->route('author.index')->with('success', 'Author created successfully.');
    }

    /**
     * Show author details.
     */
    public function show(User $author)
    {
        return view('author.show', compact('author'));
    }

    /**
     * Edit author.
     */
    public function edit(User $author)
    {
        return view('author.edit', compact('author'));
    }

    /**
     * Update author.
     */
    public function update(Request $request, User $author)
    {
        $rules = [
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . $author->id,
            'email'    => 'required|email|max:255|unique:users,email,' . $author->id,
            'avatar'   => 'nullable|image|max:5120', // Validasi Gambar
            'status'   => 'boolean',
        ];

        // Password opsional saat update
        if ($request->filled('password')) {
            $rules['password'] = 'min:6|confirmed';
        }

        $data = $request->validate($rules);

        // 1. Handle Password (Hanya update jika diisi)
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        } else {
            unset($data['password']); // Jangan ubah password jika kosong
        }

        // 2. Handle Ganti Avatar (BARU)
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($author->avatar && Storage::disk('public')->exists($author->avatar)) {
                Storage::disk('public')->delete($author->avatar);
            }
            // Simpan avatar baru
            $data['avatar'] = $request->file('avatar')->store('users', 'public');
        }

        // 3. Handle Status
        $data['status'] = $request->boolean('status');

        $author->update($data);

        return redirect()->route('author.index')->with('success', 'Author updated successfully.');
    }

    /**
     * Delete author.
     */
    public function destroy(User $author)
    {
        // 1. Hapus File Avatar dari Storage (BARU)
        if ($author->avatar && Storage::disk('public')->exists($author->avatar)) {
            Storage::disk('public')->delete($author->avatar);
        }

        // 2. Hapus Data dari DB
        $author->delete();

        return redirect()->route('author.index')->with('success', 'Author deleted successfully.');
    }
}