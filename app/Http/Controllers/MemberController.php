<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function create()
    {
        return view('member.join');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'umur'     => 'required|integer|min:10',
            'alamat'   => 'required',
            'telepon'  => 'required',
            'email'    => 'required|email|unique:members,email',
        ]);

        Member::create($request->all());

        return redirect()->route('member.create')->with('success', 'Selamat, Anda berhasil bergabung menjadi member');
    }
}
