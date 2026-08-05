<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Phone;

class PhoneController extends Controller
{
    public function index()
    {
        return response()->json(
            Phone::with('brand', 'category')->latest()->get()
        );
    }

    public function show($id)
    {
        return response()->json(
            Phone::with('brand', 'category')->findOrFail($id)
        );
    }

    public function byBrand($id)
    {
        return response()->json(
            Phone::with('brand', 'category')->where('brand_id', $id)->get()
        );
    }
}