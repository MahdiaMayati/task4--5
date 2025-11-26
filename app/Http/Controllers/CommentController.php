<?php

namespace App\Http\Controllers;

use App\Models\comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
   public function index(){
        $comm= comment::find(1);
        return $comm->post  ;
    }
}
