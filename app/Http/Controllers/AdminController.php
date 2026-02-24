<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // public function show all values from a table
    public function index()
    {
       $datas = DB::select('select * from admin where deleted_at is null'); 
        return view('admin.index')->with('datas', $datas);
    }

    public function create()
    {
        return view('admin.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_admin' => 'required|unique:admin,id_admin',
            'nama' => 'required',
            'alamat' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);
        DB::insert(
            'INSERT INTO admin(id_admin,nama, alamat, username, password) VALUES (:id_admin, :nama, :alamat, :username, :password)',
            [
                'id_admin' => $request->id_admin,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'username' => $request->username,
                'password' => $request->password,
            ]
        );
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil disimpan');
    }

    public function storeMahasiswa(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswa,nim',
            'nama' => 'required',
            'angkatan' => 'required|numeric',
            'semester' => 'required|numeric',
            'gender' => 'required',
        ], [
            'nim.unique' => 'NIM sudah terdaftar dalam sistem.',
        ]);

        DB::insert(
            'INSERT INTO mahasiswa(nim, nama, angkatan, semester, gender) VALUES (:nim, :nama, :angkatan, :semester, :gender)',
            [
                'nim' => $request->nim,
                'nama' => $request->nama,
                'angkatan' => $request->angkatan,
                'semester' => $request->semester,
                'gender' => $request->gender,
            ]
        );

        return redirect()->route('admin.index')->with('success', 'Data Mahasiswa berhasil disimpan');
    }

    // public function edit a row from a table 
    public function edit($id)
    {
        $data = DB::table('admin')->where('id_admin', $id)->first();
        return view('admin.edit')->with('data', $data);
    }
    // public function to update the table value 
    public function update($id, Request $request)
    {
        $request->validate([
            'id_admin' => 'required|unique:admin,id_admin,' . $id . ',id_admin',
            'nama' => 'required',
            'alamat' => 'required',
            'username' => 'required',
            'password' => 'required',
        ]);
        DB::update(
            'UPDATE admin SET id_admin = :id_admin, nama =
    :nama, alamat = :alamat, username = :username, password =
    :password WHERE id_admin = :id',
            [
                'id' => $id,
                'id_admin' => $request->id_admin,
                'nama' => $request->nama,
                'alamat' => $request->alamat,
                'username' => $request->username,
                'password' => $request->password,
            ]
        );
        return redirect()->route('admin.index')->with('success', 'Data Admin berhasil diubah');
    }
    
    public function delete($id)
    {
       DB::update('UPDATE admin SET deleted_at = NOW() WHERE id_admin = :id_admin', ['id_admin' => $id]);
       return redirect()->route('admin.index')->with('success', 'Data Admin berhasil dihapus sementara');
    }

    public function trash()
    {
        // Menarik semua data yang properti 'deleted_at' berisi nilai (tidak NULL)
        $datas = DB::select('SELECT * FROM admin WHERE deleted_at IS NOT NULL');

        return view('admin.trash')->with('datas', $datas);
    }

    public function restore($id)
    {
        // Mengembalikan kolom deleted_at menjadi NULL berdasarkan 1 ID
        DB::update(
            'UPDATE admin SET deleted_at = NULL WHERE id_admin = :id_admin',
            ['id_admin' => $id]
        );

        return redirect()
            ->route('admin.trash')
            ->with('success', 'Data Admin berhasil di-restore');
    }

    public function restoreAll()
    {
        // Mengembalikan semua row yang deleted_at terisi menjadi NULL
        DB::update(
            'UPDATE admin SET deleted_at = NULL WHERE deleted_at IS NOT NULL'
        );

        return redirect()
            ->route('admin.trash')
            ->with('success', 'Semua Data Admin berhasil di-restore');
    }

    public function forceDelete($id)
    {
        // Menghapus data secara permanen dari database
        DB::delete(
            'DELETE FROM admin WHERE id_admin = :id_admin',
            ['id_admin' => $id]
        );

        return redirect()
            ->route('admin.trash')
            ->with('success', 'Data Admin berhasil dihapus permanen');
    }

    public function deleteMahasiswa($id)
    {
        DB::delete('DELETE FROM mahasiswa WHERE nim = :nim', ['nim' => $id]);
        return redirect()->route('admin.index')->with('success', 'Data Mahasiswa berhasil dihapus');
    }

}
