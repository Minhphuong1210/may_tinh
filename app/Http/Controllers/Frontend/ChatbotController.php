<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ChatbotController extends Controller
{
    public function handle(Request $request)
    {
        $message = strtolower($request->message);

// dd($request->all());

        $reply = "Mình chưa hiểu rõ, bạn thử mô tả cụ thể hơn nhé ";
        $products = [];

       
        if (str_contains($message, 'gaming')) {
            $products = Product::where('name', 'like', '%gaming%')
                ->orWhereHas('category', function($q){
                    $q->where('name', 'like', '%gaming%');
                })
                ->limit(5)
                ->get();

            $reply = " Đây là các laptop gaming nổi bật:";
        }

        elseif (str_contains($message, 'asus')) {
            $products = Product::whereHas('brand', function($q){
                $q->where('name', 'like', '%asus%');
            })->limit(5)->get();

            $reply = " Sản phẩm ASUS bạn có thể tham khảo:";
        }

       
        elseif (str_contains($message, 'bảo hành')) {
            $reply = "Laptop World bảo hành 12–24 tháng, hỗ trợ kỹ thuật trọn đời 👍";
        }

      
        else {
            $keywords = explode(' ', $message);

            $query = Product::query();

            foreach ($keywords as $word) {
                $query->orWhere('name', 'like', "%$word%");
            }

            $products = $query->limit(5)->get();

            if ($products->count()) {
                $reply = "🔎 Mình tìm thấy các sản phẩm phù hợp:";
            }
        }

        return response()->json([
            'reply' => $reply,
            'products' => $products
        ]);
    }
}