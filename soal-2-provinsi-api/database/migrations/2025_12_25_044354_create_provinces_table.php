<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProvinceController extends Controller
{
    
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Province::all()
        ], 200);
    }

    
    public function show($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'success' => false,
                'message' => 'Provinsi tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $province
        ], 200);
    }

    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:5|unique:provinces,code',
            'name' => 'required|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $province = Province::create([
            'code' => $request->code,
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Provinsi berhasil ditambahkan',
            'data' => $province
        ], 201);
    }

    
    public function update(Request $request, $id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'success' => false,
                'message' => 'Provinsi tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:5|unique:provinces,code,' . $id,
            'name' => 'required|string|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $province->update([
            'code' => $request->code,
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Provinsi berhasil diperbarui',
            'data' => $province
        ], 200);
    }

    
    public function destroy($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                'success' => false,
                'message' => 'Provinsi tidak ditemukan'
            ], 404);
        }

        $province->delete();

        return response()->json([
            'success' => true,
            'message' => 'Provinsi berhasil dihapus'
        ], 200);
    }
}
