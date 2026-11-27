<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index');
    }

    public function apiData()
    {
        return response()->json(Member::latest()->get());
    }

    public function create()
    {
        return redirect()->route('members.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255|unique:members,email',
            'phone'   => 'nullable|string|max:25',
            'address' => 'nullable|string',
        ]);

        Member::create($request->all());

        return redirect()->route('members.index')->with('success', 'Member berhasil ditambahkan!');
    }

    public function show($id)
    {
        $member = Member::findOrFail($id);
        return response()->json($member);
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255|unique:members,email,' . $member->id,
            'phone'   => 'nullable|string|max:25',
            'address' => 'nullable|string',
        ]);

        $member->update($request->all());

        return redirect()->route('members.index')->with('success', 'Member berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Member berhasil dihapus!'
        ]);
    }
}
