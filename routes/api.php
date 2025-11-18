<?php

use App\Models\Catatan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/catatan', function (Request $request) {
    $data = Catatan::get();

    return response()->json($data);
});

Route::post('/catatan', function (Request $request) {
    $catatan = new Catatan();
    $catatan->judul = $request->input('judul');
    $catatan->isi = $request->input('isi');
    $catatan->save();

    return response()->json($catatan);
});

Route::get('/catatan/{id}', function ($id) {
    $catatan = Catatan::find($id);

    return response()->json($catatan);
});

Route::put('/catatan/{id}', function (Request $request, $id) {
    $catatan = Catatan::find($id);

    if ($catatan) {
        $catatan->judul = $request->input('judul');
        $catatan->isi = $request->input('isi');
        $catatan->save();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin di update tidak ada'
        ], 404);
    }

    return response()->json($catatan);
});

Route::delete('/catatan/{id}', function ($id) {
    $catatan = Catatan::find($id);

    if ($catatan) {
        $catatan->delete();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin dihapus tidak ada'
        ], 404);
    }

    return response()->json([
        'message' => 'Catatan berhasil dihapus'
    ]);
});
Route::get('/users', function (Request $request) {
    $data = users::get();

    return response()->json($data);
});

Route::post('/users', function (Request $request) {
    $users = new User();
    $users->name = $request->input('name');
    $users->email = $request->input('email');
    $users->password = $request->input('password');
    $users->save();

    return response()->json($users);
});

Route::get('/users/{id}', function ($id) {
    $users = User::find($id);

    return response()->json($users);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $users = users::find($id);

    if ($users) {
        $users->judul = $request->input('judul');
        $users->isi = $request->input('isi');
        $users->save();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin di update tidak ada'
        ], 404);
    }

    return response()->json($users);
});

Route::delete('/users/{id}', function ($id) {
    $users = users::find($id);

    if ($users) {
        $users->delete();
    } else {
        return response()->json([
            'message' => 'Catatan yang ingin dihapus tidak ada'
        ], 404);
    }

    return response()->json([
        'message' => 'Catatan berhasil dihapus'
    ]);
});