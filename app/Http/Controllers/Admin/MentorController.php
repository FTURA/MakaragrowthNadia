<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class MentorController extends Controller
{
    public function create()
    {
        return view('admin.mentors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'unique:users,email'],
            'password'     => ['required', 'string', 'min:8'],
            'alumni_batch' => ['nullable', 'string', 'max:255'],
            'current_role' => ['required', 'string', 'max:255'],
            'company'      => ['required', 'string', 'max:255'],
            'expertise'    => ['required', 'string', 'max:255'],
            'bio'          => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            Role::firstOrCreate(['name' => 'mentor']);

            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole('mentor');

         MentorProfile::create([
    'user_id'      => $user->id,
    'alumni_batch' => $validated['alumni_batch'],
    'current_role' => $validated['current_role'],
    'company'      => $validated['company'],
    'expertise'    => $validated['expertise'],
    'bio'          => $validated['bio'],
    'is_available' => true,
        ]);
        });

        return redirect()
            ->route('mentors.index')
            ->with('status', 'Mentor baru berhasil ditambahkan ke katalog.');
    }
}