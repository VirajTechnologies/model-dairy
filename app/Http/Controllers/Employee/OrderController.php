<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\Shop;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function create(Request $request): View|RedirectResponse
    {
        $employee = auth('employee')->user();
        $shops = Shop::query()->visibleToEmployee($employee->id)->orderBy('name')->get();

        if ($shops->isEmpty()) {
            return redirect()->route('employee.shops', ['new' => 1])
                ->with('success', 'Register a shop before taking an order.');
        }

        $shopId = $request->integer('shop_id');
        if (! $shopId) {
            return view('employee.order-select-shop', [
                'employee' => $employee,
                'shops' => $shops,
            ]);
        }

        $shop = $shops->firstWhere('id', $shopId);
        abort_unless($shop, 404);
        $this->cart->setShop($shop->id);

        $products = Product::query()->where('availability', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        $quantities = $this->cart->get()['items'] ?? [];
        $categories = ProductCategory::query()
            ->where(function ($query) use ($products) {
                $query->where('status', 'Active')
                    ->orWhereIn('name', $products->pluck('category')->filter()->unique());
            })
            ->orderBy('code')
            ->get();

        $listed = $categories->pluck('name');
        $extra = $products->pluck('category')->filter()->unique()->diff($listed)->values();

        return view('employee.order-create', [
            'employee' => $employee,
            'shop' => $shop,
            'shops' => $shops,
            'products' => $products,
            'quantities' => $quantities,
            'categories' => $categories,
            'extraCategories' => $extra,
        ]);
    }

    public function saveCart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'shop_id' => ['required', 'integer'],
            'qty' => ['array'],
            'qty.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $employee = auth('employee')->user();
        $shop = Shop::query()->whereKey($data['shop_id'])->firstOrFail();
        abort_unless($shop->isVisibleToEmployee($employee->id), 403);
        $this->cart->putItems($shop->id, $data['qty'] ?? []);

        if (empty($this->cart->get()['items'])) {
            return back()->withErrors(['qty' => 'Add at least one product quantity.']);
        }

        return redirect()->route('employee.orders.review');
    }

    public function review(): View|RedirectResponse
    {
        $employee = auth('employee')->user();
        $shop = $this->cart->shop();

        if (! $shop) {
            return redirect()->route('employee.orders.create');
        }

        abort_unless($shop->isVisibleToEmployee($employee->id), 403);

        $summary = $this->cart->summary($shop);
        if ($summary['items_count'] === 0) {
            return redirect()->route('employee.orders.create', ['shop_id' => $shop->id]);
        }

        return view('employee.order-review', [
            'employee' => $employee,
            'shop' => $shop,
            'summary' => $summary,
        ]);
    }

    public function cancel(): RedirectResponse
    {
        $this->cart->clear();

        return redirect()->route('employee.home')->with('success', 'Order cancelled.');
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = auth('employee')->user();
        $shop = $this->cart->shop();
        $data = $request->validate([
            'payment_mode' => ['required', 'in:Cash,UPI,Credit'],
        ]);

        if (! $shop) {
            return redirect()->route('employee.orders.create');
        }

        abort_unless($shop->isVisibleToEmployee($employee->id), 403);

        $summary = $this->cart->summary($shop);
        if ($summary['items_count'] === 0) {
            return redirect()->route('employee.orders.create', ['shop_id' => $shop->id]);
        }

        $order = DB::transaction(function () use ($employee, $shop, $summary, $data) {
            $order = Order::query()->create([
                'receipt_no' => Setting::nextReceiptNumber(),
                'shop_id' => $shop->id,
                'employee_id' => $employee->id,
                'payment_mode' => $data['payment_mode'],
                'subtotal' => $summary['subtotal'],
                'discount_percent' => $summary['discount_percent'],
                'discount_amount' => $summary['discount_amount'],
                'total' => $summary['total'],
                'items_count' => $summary['items_count'],
                'units_count' => $summary['units_count'],
                'status' => 'Confirmed',
            ]);

            foreach ($summary['lines'] as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'unit' => $line['product']->unit,
                    'qty' => $line['qty'],
                    'rate' => $line['rate'],
                    'amount' => $line['amount'],
                ]);
            }

            if ($data['payment_mode'] === 'Credit') {
                $shop->increment('credit_due', $summary['total']);
            }

            AuditLog::record('Created Order', $order->receipt_no, $shop->name.' • '.$data['payment_mode'], $employee->name);

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('employee.receipts.show', $order);
    }

    public function receipt(Order $order): View
    {
        $employee = auth('employee')->user();
        abort_unless($order->employee_id === $employee->id, 403);

        $order->load(['shop', 'employee', 'items']);

        return view('employee.receipt', [
            'employee' => $employee,
            'order' => $order,
        ]);
    }

    public function edit(Order $order): View|RedirectResponse
    {
        $employee = auth('employee')->user();
        abort_unless($order->employee_id === $employee->id, 403);

        if ($order->status === 'Voided') {
            return redirect()->route('employee.history')->withErrors(['order' => 'Cancelled orders cannot be edited.']);
        }

        $order->load(['shop', 'items']);
        $products = Product::query()->where('availability', 'Active')->orderBy('sort_order')->orderBy('name')->get();
        $quantities = $order->items->pluck('qty', 'product_id')->map(fn ($q) => (int) $q)->all();

        return view('employee.order-edit', [
            'employee' => $employee,
            'order' => $order,
            'shop' => $order->shop,
            'products' => $products,
            'quantities' => $quantities,
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $employee = auth('employee')->user();
        abort_unless($order->employee_id === $employee->id, 403);

        if ($order->status === 'Voided') {
            return redirect()->route('employee.history')->withErrors(['order' => 'Cancelled orders cannot be edited.']);
        }

        $data = $request->validate([
            'payment_mode' => ['required', 'in:Cash,UPI,Credit'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0'],
        ]);

        $filtered = [];
        foreach ($data['qty'] as $productId => $qty) {
            $qty = (int) $qty;
            if ($qty > 0) {
                $filtered[(int) $productId] = $qty;
            }
        }

        if (empty($filtered)) {
            return back()->withErrors(['qty' => 'Keep at least one product quantity.']);
        }

        $products = Product::query()->whereIn('id', array_keys($filtered))->get()->keyBy('id');
        $existingRates = $order->items()->pluck('rate', 'product_id');

        DB::transaction(function () use ($order, $data, $filtered, $products, $existingRates, $employee) {
            $order->load('shop');

            if ($order->payment_mode === 'Credit' && $order->shop) {
                $order->shop->decrement('credit_due', min((float) $order->shop->credit_due, (float) $order->total));
            }

            $order->items()->delete();

            $subtotal = 0.0;
            $unitsCount = 0;

            foreach ($filtered as $productId => $qty) {
                $product = $products->get($productId);
                if (! $product) {
                    continue;
                }
                $rate = (float) ($existingRates->get($productId) ?? $product->price);
                $amount = round($qty * $rate, 2);
                $subtotal += $amount;
                $unitsCount += $qty;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
            }

            $discountPercent = (float) $order->discount_percent;
            $discountAmount = round($subtotal * ($discountPercent / 100), 2);
            $total = max(0, round($subtotal - $discountAmount, 2));

            $order->update([
                'payment_mode' => $data['payment_mode'],
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'total' => $total,
                'items_count' => count($filtered),
                'units_count' => $unitsCount,
            ]);

            if ($data['payment_mode'] === 'Credit' && $order->shop) {
                $order->shop->increment('credit_due', $total);
            }

            AuditLog::record('Edited Order', $order->receipt_no, ($order->shop?->name ?? '').' • '.$data['payment_mode'], $employee->name);
        });

        return redirect()->route('employee.receipts.show', $order)->with('success', 'Order #'.$order->receipt_no.' updated!');
    }

    public function void(Request $request, Order $order): RedirectResponse
    {
        $employee = auth('employee')->user();
        abort_unless($order->employee_id === $employee->id, 403);

        if ($order->status === 'Voided') {
            return redirect()->route('employee.history')->withErrors(['order' => 'This order is already cancelled.']);
        }

        $reason = trim($request->string('reason')->toString()) ?: 'Cancelled by employee';

        DB::transaction(function () use ($order, $reason, $employee) {
            $order->load('shop');

            if ($order->payment_mode === 'Credit' && $order->shop) {
                $order->shop->decrement('credit_due', min((float) $order->shop->credit_due, (float) $order->total));
            }

            $order->update([
                'status' => 'Voided',
                'void_reason' => $reason,
                'voided_at' => now(),
            ]);

            AuditLog::record('Voided Bill', $order->receipt_no, $reason, $employee->name);
        });

        return redirect()->route('employee.history')->with('success', 'Order #'.$order->receipt_no.' cancelled.');
    }

    public function history(Request $request): View
    {
        $employee = auth('employee')->user();
        $now = now();
        $from = $now->day <= 10
            ? $now->copy()->subMonthNoOverflow()->startOfMonth()
            : $now->copy()->startOfMonth();
        $to = $now->copy()->endOfDay();

        $orders = $employee->orders()
            ->with(['shop', 'items'])
            ->whereBetween('created_at', [$from, $to])
            ->latest()
            ->get();

        return view('employee.history', [
            'employee' => $employee,
            'orders' => $orders,
            'shopFilter' => $request->string('shop')->toString(),
            'historyFrom' => $from,
            'historyTo' => $to,
        ]);
    }

    public function printer(): View
    {
        return view('employee.printer', [
            'employee' => auth('employee')->user(),
        ]);
    }
}
