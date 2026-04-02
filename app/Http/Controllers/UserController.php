<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Subjects;
use App\Models\UserSubjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ── READ (handled by HomeController) ──────────────────────────────────

    // ── CREATE ────────────────────────────────────────────────────────────

    public function index()
    {
        return view('add');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'role'     => 'required|in:student,faculty',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $validated['password'] = Hash::make($request->password);

        User::create($validated);

        return redirect()->route('home');
    }

    // ── UPDATE ────────────────────────────────────────────────────────────

    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('update', ['user' => $user]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'role'  => 'required|in:student,faculty',
            'email' => 'required|email|unique:users,email,' . $request->id,
        ]);

        $user = User::findOrFail($request->id);
        $user->update($validated);

        return redirect()->route('home');
    }

    // ── DELETE ────────────────────────────────────────────────────────────

    public function delete(string $id)
    {
        $user = User::findOrFail($id);
        return view('delete', ['user' => $user]);
    }

    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->delete();
        return redirect()->route('home');
    }

    // ── SUBJECTS ──────────────────────────────────────────────────────────

    public function user_subjects(string $id)
    {
        $subjects = Subjects::whereHas('user_subjects', function ($q) use ($id) {
            $q->where('user_id', $id);
        })->get();

        return view('user_subjects', ['id' => $id, 'subjects' => $subjects]);
    }

    public function add_user_subject(string $id)
    {
        $subjects = Subjects::whereDoesntHave('user_subjects', function ($q) use ($id) {
            $q->where('user_id', $id);
        })->get();

        return view('add_subjects', ['subjects' => $subjects, 'user_id' => $id]);
    }

    public function enroll_subject(Request $request)
    {
        UserSubjects::firstOrCreate([
            'user_id'    => $request->user_id,
            'subject_id' => $request->subject_id,
        ]);

        return redirect()->route('user_subjects', ['id' => $request->user_id]);
    }
}
