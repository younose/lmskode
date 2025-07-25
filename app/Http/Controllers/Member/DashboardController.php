<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();

        $totalCourses = DB::table('transactions')
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->where('transactions.user_id', $user->id)
            ->where('transactions.status', 'success')
            ->distinct('transaction_details.course_id')
            ->count('transaction_details.course_id');


        return inertia('Member/Dashboard/Index', [
            'totalCourses' => $totalCourses
        ]);
    }
}
