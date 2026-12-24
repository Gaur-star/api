<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        return response()->json([
            'message' => true,
            'products' => [
                ['id' => 1, 'name'=>'laptop'],
                ['id' => 2, 'name'=>'Mobile']
            ]
        ]);
    }
}
