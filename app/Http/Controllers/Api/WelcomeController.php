<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use App\Traits\HttpResponseTrait;

class WelcomeController extends Controller
{
    use HttpResponseTrait;
    public function index(): JsonResponse
    {
        return $this->success([
                "name" => "ByteAPI - Laravel API Boilerplate",
                "Github" => "John Doe",
                "Developer" => "Obinna Ukpabi",
                "twitter" => "@askphantom",
            ], 'Welcome to the API');
    }
}
