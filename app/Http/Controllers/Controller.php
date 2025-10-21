<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    /**
     * The middleware registered on this controller.
     *
     * @var array
     */
    protected $middleware = [];

    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}