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
        $shops = Shop::query()->orderBy('name')->get();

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

        $products = Product::query()->where('availability', 'Active')->orderBy('category')->orderBy('name')->get();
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

        $shop = Shop::query()->whereKey($data['shop_id'])->firstOrFail();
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

    public function history(Request $request): View
    {
        $employee = auth('employee')->user();
        $orders = $employee->orders()
            ->with(['shop', 'items'])
            ->whereDate('created_at', today())
            ->latest()
            ->get();

        return view('employee.history', [
            'employee' => $employee,
            'orders' => $orders,
            'shopFilter' => $request->string('shop')->toString(),
        ]);
    }

    public function printer(): View
    {
        return view('employee.printer', [
            'employee' => auth('employee')->user(),
        ]);
    }
}
