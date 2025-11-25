<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * The base controller class that all other controllers should extend.
 * It uses the AuthorizesRequests and ValidatesRequests traits.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}