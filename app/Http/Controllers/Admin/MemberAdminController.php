<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberAdminController extends Controller
{
    public function index()
    {
        $members = Member::oldest()->get();
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer',
            'alamat' => 'required',
            'telepon' => 'required',
            'email' => 'required|email|unique:members'
        ]);

        Member::create($request->all());

        return redirect('/admin/members')
            ->with('success', 'Member berhasil ditambahkan');
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request)
    {
        $member = Member::findOrFail($request->id);

        $member->update([
            'nama' => $request->nama,
            'umur' => $request->umur,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
        ]);

        return redirect()->back();
    }


    public function destroy($id)
    {
        Member::findOrFail($id)->delete();

        return redirect('/admin/members')
            ->with('success', 'Member berhasil dihapus');
    }
}
