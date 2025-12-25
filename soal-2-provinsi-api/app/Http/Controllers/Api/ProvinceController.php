<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProvinceRequest;
use App\Http\Requests\UpdateProvinceRequest;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProvinceController extends Controller
{
    public function index()
    {
        $provinces = Province::all();

        if ($provinces->isEmpty()) {
            return response()->json([
                "status" => "failed",
                "message" => "Province not found",
                "data" => []
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "message" => "Province found",
            "data" => ProvinceResource::collection($provinces)
        ], 200);
    }


    public function show($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                "status" => "failed",
                "message" => "Province not found",
                "data" => []
            ], 404);
        }

        return response()->json([
            "status" => "success",
            "message" => "Province found",
            "data" => new ProvinceResource($province)
        ], 200);
    }

    public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:5|unique:provinces,code',
            'name' => 'required|string|max:100'
        ], [
            'code.required' => 'Kode provinsi wajib diisi',
            'code.string' => 'Kode provinsi harus string',
            'code.max' => 'Kode provinsi maksimal 5 karakter',
            'code.unique' => 'Kode provinsi sudah ada',
            'name.required' => 'Nama provinsi wajib diisi',
            'name.string' => 'Nama provinsi harus string',
            'name.max' => 'Nama provinsi maksimal 100 karakter',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        try {
            $province = Province::create($request->validated());

            return response()->json([
                "status" => "success",
                "message" => "Province created",
                "data" => new ProvinceResource($province)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "failed",
                "message" => "Failed to create province: " . $e->getMessage(),
                "data" => []
            ], 500);
        }
    }

    
    public function update(Request $request, $id)
    {
        $province = Province::find($id);
    
        if (!$province) {
            return response()->json([
                "status" => "failed",
                "message" => "Province not found",
                "data" => []
            ], 404);
        }
         $validator = Validator::make($request->all(), [
            'code' => 'required|string|max:5|unique:provinces,code,' . $id,
            'name' => 'required|string|max:100'
        ], [
            'code.required' => 'Kode provinsi wajib diisi',
            'code.string' => 'Kode provinsi harus string',
            'code.max' => 'Kode provinsi maksimal 5 karakter',
            'code.unique' => 'Kode provinsi sudah ada',
            'name.required' => 'Nama provinsi wajib diisi',
            'name.string' => 'Nama provinsi harus string',
            'name.max' => 'Nama provinsi maksimal 100 karakter',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $province->update($request->validated());

            return response()->json([
                "status" => "success",
                "message" => "Province updated",
                "data" => new ProvinceResource($province)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "failed",
                "message" => "Failed to update province: " . $e->getMessage(),
                "data" => []
            ], 500);
        }
    }

    
    public function destroy($id)
    {
        $province = Province::find($id);

        if (!$province) {
            return response()->json([
                "status" => "failed",
                "message" => "Province not found",
                "data" => []
            ], 404);
        }

        try {
            $province->delete();

            return response()->json([
                "status" => "success",
                "message" => "Province deleted",
                "data" => new ProvinceResource($province)
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                "status" => "failed",
                "message" => "Failed to delete province: " . $e->getMessage(),
                "data" => []
            ], 500);
        }
    }
}
