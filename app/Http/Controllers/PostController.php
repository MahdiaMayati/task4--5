<?php

namespace App\Http\Controllers;
use App\Models\post;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        $post= post::find(1);
        return $post->comments  ;

    }
}
