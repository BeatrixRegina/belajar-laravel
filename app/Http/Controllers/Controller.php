<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
//marshel suka depit kepala tajam babik ayam
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
