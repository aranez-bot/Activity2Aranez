<?php
namespace App\Http\Controllers;

use App\Services\GreetingService;
use App\Services\MathService;
use App\Services\InfoService;

class ComponentDemoController extends Controllers
{
    public function index(
        GreetingService $greet,
        MathService $math,
        InfoService $info
    ) {
        return [
        "Info" =>$info->getSystemInfo(),
        "greeting" =>$greet->greet("Student"),
        "sum" =>$math->add(10, 20),
    ];
    }
}