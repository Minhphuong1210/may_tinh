<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::all_map();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
{
   
    $imageFields = [
        'site_logo',
        'site_favicon',
        'site_footer_logo',
        'site_banner',         
        'site_og_image'         
    ];

   
    foreach ($imageFields as $field) {
        if ($request->hasFile($field)) {
            $path = $request->file($field)->store('uploads/settings', 'public');
            SiteSetting::set($field, $path);
        }
    }

    // Xử lý các field thường
    $data = $request->except(['_token', '_method', ...$imageFields]);

    foreach ($data as $key => $value) {
        SiteSetting::set($key, $value);
    }

    return redirect()->route('admin.settings.index')
        ->with('success', ' Đã lưu cài đặt thành công!');
}
}
