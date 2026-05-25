<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
        public function index()
    {
        $wishlist = Wishlist::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('wishlist', compact('wishlist'));
    }

    public function toggle($id)
    {
        // cek apakah user login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $wishlist = Wishlist::where('user_id', $user->id)
            ->where('buku_id', $id)
            ->first();

        if ($wishlist) {

            $wishlist->delete();

            return response()->json([
                'status' => 'removed'
            ]);

        } else {

            Wishlist::create([
                'user_id' => $user->id,
                'buku_id' => $id
            ]);

            return response()->json([
                'status' => 'added'
            ]);
        }

    }
}
