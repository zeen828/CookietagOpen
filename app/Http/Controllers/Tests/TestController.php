<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Model
use App\Models\Website\WebsiteCountry;
use App\Models\Website\WebsiteCity;
use App\Models\Website\WebsiteArea;

class TestController extends Controller
{
    //
    public function TestController(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestModel(Request $request)
    {
        $data = [];
        $data['country'] = WebsiteCountry::with('rCity', 'rArea')->find(1);
        $data['city'] = WebsiteCity::with('rbCountry', 'rArea')->find(1);
        $data['area'] = WebsiteArea::with('rbCountry', 'rbCity')->find(1);

        return response()->json($data);
    }

    public function TestRedis(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestView(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestEmail(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestSms(Request $request)
    {
        $data = [];

        return response()->json($data);
    }

    public function TestGcs(Request $request)
    {
        $data = [];

        return response()->json($data);
    }
}
