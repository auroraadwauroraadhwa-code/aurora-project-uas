<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $selisih = null;

        if ($user->berat_badan && $user->target_berat) {
            $selisih = round(
                abs($user->berat_badan - $user->target_berat),
                2
            );
        }

        return view('user.dashboard', compact('user', 'selisih'));
    }
}