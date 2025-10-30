<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redis;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required|unique:employees',
            'nama' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoUrl = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('employees', 's3');
            $photoUrl = Storage::disk('s3')->url($path);
        }

        $employee = Employee::create([
            'nomor' => $request->nomor,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'talahir' => $request->talahir,
            'photo_upload_path' => $photoUrl,
            'created_on' => now(),
            'created_by' => 'system'
        ]);

        Redis::set("emp_{$employee->nomor}", json_encode($employee));

        return response()->json($employee, 201);
    }

    // READ
    public function show($nomor)
    {
        $cacheKey = "emp_{$nomor}";
        if ($cached = Redis::get($cacheKey)) {
            return response()->json(json_decode($cached));
        }

        $employee = Employee::where('nomor', $nomor)->firstOrFail();
        Redis::set($cacheKey, json_encode($employee));
        return response()->json($employee);
    }

    // UPDATE
    public function update(Request $request, $nomor)
    {
        $employee = Employee::where('nomor', $nomor)->firstOrFail();

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('employees', 's3');
            $employee->photo_upload_path = Storage::disk('s3')->url($path);
        }

        $employee->update($request->only(['nama', 'jabatan', 'talahir']));
        $employee->updated_on = now();
        $employee->updated_by = 'system';
        $employee->save();

        Redis::set("emp_{$employee->nomor}", json_encode($employee));

        return response()->json($employee);
    }

    // DELETE
    public function destroy($nomor)
    {
        $employee = Employee::where('nomor', $nomor)->firstOrFail();
        $employee->delete();

        Redis::del("emp_{$nomor}");

        return response()->json(['message' => 'Employee deleted']);
    }
}