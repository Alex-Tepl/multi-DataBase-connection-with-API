<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {

        //return '1st bd mysql 8 laravel_api categories';

        /*return response()->json([
            'message' => 'Category List',
        ]);*/

        return Category::all();
    }
}
