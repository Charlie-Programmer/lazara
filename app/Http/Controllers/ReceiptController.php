<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        // Staff and admin can open any receipt; a customer only their own
        abort_unless(
            $user->is_active && ($user->isAdmin() || $user->isStaff() || $order->user_id === $user->id),
            403
        );

        return view('receipt', ['order' => $order->load('items')]);
    }
}