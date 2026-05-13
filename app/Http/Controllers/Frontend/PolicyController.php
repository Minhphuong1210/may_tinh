<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class PolicyController extends Controller
{
    public function baoHanh()
    {
        return view('frontend.policies.baohanh');
    }

    public function doiTra()
    {
        return view('frontend.policies.doitra');
    }

    public function vanChuyen()
    {
        return view('frontend.policies.vanchuyen');
    }

    public function thanhToan()
    {
        return view('frontend.policies.thanhtoan');
    }

    public function huongDan()
    {
        return view('frontend.policies.huongdan');
    }

    public function baoMat()
    {
        return view('frontend.policies.baomat');
    }
}