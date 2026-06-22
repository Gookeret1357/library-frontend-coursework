<?php

namespace App\Http\Controllers\Api;

use App\Models\Book;
use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        // Безопасно — используется параметризированный запрос
        return Book::where('title', 'like', "%{$query}%")->get();
        
        // Опасно — НИКОГДА не делай так!
        // return DB::select("SELECT * FROM books WHERE title LIKE '%{$query}%'");
    }
}
