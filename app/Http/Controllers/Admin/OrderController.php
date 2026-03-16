<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * List orders with status filter, search, and pagination.
     */
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $orders = $query->withCount('items')->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show order detail with items.
     */
    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status and send email notification.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,confirmed,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Send email notification
        if ($order->customer_email && $oldStatus !== $request->status) {
            try {
                Mail::to($order->customer_email)->send(new OrderStatusUpdated($order));
            } catch (\Exception $e) {
                // Log the error but don't fail the status update
                \Log::error('Failed to send order status email: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated to "' . $request->status . '" successfully.');
    }

    /**
     * Delete an order and its items.
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->items()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order #' . $order->order_number . ' deleted successfully.');
    }
}
