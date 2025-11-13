<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Support\Str;

class LeaveController extends Controller
{
    // 🟡 Show Leave Form
    public function create($user_id)
    {
        $user = User::findOrFail($user_id);
        return view('users.leave', compact('user'));
    }

    // 🟢 Store Leave Data
    public function store(Request $request)
    {
        $request->validate([
            'user_id'   => 'required',
            'reason'    => 'required',
            'from_date' => 'required|date',
            'to_date'   => 'required|date|after_or_equal:from_date',
        ]);

        Leave::create([
            'leave_id'  => strtoupper(Str::random(6)), // generate unique leave_id
            'user_id'   => $request->user_id,
            'reason'    => $request->reason,
            'from_date' => $request->from_date,
            'to_date'   => $request->to_date,
            'status'    => 'Pending',
        ]);

        return redirect()->route('users.index')->with('success', 'Leave request submitted successfully!');
    }

   public function userLeaves($user_id)
{
    // Find the user
    $user = User::findOrFail($user_id);

    // Get only this user's leaves
    $leaves = Leave::where('user_id', $user_id)->get();

    return view('users.leave-list', compact('leaves', 'user'));
}
}
