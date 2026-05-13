<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->paginate(20);
        return view('admin.promotions.index', compact('promotions'));
    }

    public function create()
    {
        return view('admin.promotions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'required|string|max:50|unique:promotions,code',
            'type'            => 'required|in:percent,fixed',
            'value'           => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'max_discount'    => 'nullable|numeric|min:0',
            'usage_limit'     => 'nullable|integer|min:1',
            'starts_at'       => 'nullable|date',
            'expires_at'      => 'nullable|date|after:starts_at',
            'status'          => 'required|in:0,1',
        ]);

        Promotion::create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Đã thêm mã khuyến mãi thành công!');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'code'            => 'required|string|max:50|unique:promotions,code,' . $promotion->id,
            'type'            => 'required|in:percent,fixed',
            'value'           => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'max_discount'    => 'nullable|numeric|min:0',
            'usage_limit'     => 'nullable|integer|min:1',
            'starts_at'       => 'nullable|date',
            'expires_at'      => 'nullable|date|after:starts_at',
            'status'          => 'required|in:0,1',
        ]);

        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Đã cập nhật mã khuyến mãi!');
    }

    public function destroy(Promotion $promotion)
    {
        $promotion->delete();
        return redirect()->route('admin.promotions.index')->with('success', 'Đã xoá mã khuyến mãi!');
    }
}
