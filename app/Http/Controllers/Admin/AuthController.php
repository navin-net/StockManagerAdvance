<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{Auth, DB};
use App\Models\{ActivityLog, Payment, Products, Sale};
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);
        $remember = $request->has('remember');

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'Your account access has been denied.'
                ]);
            }
            if (!in_array($user->group_id, [1, 2, 3])) {
                Auth::logout();
                return back()->withErrors(['login' => 'No permission']);
            }

            $ip = $request->ip();

            if ($ip === '127.0.0.1' || $ip === '::1') {
                $ip = getHostByName(getHostName());
            }
            $user->update(['ip_address' => $ip,
            ]);

            $request->session()->regenerate();
            ActivityLog::record('login', 'user', $user->id, $user->first_name ?: $user->name, route('admin.dashboard'));

            return redirect()->intended('/admin');


        }
        return back()->withErrors([
            'login' => 'Invalid credentials',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLog::record('logout', 'user', $user->id, $user->first_name ?: $user->name, route('admin.dashboard'));
        }

        // $registerId = session('cash_register_id');

        // if ($registerId) {
        //     DB::table('cash_registers')->where('id', $registerId)->update([
        //         'closing_balance' => 0,
        //         'closed_at' => now(),
        //         'status' => 'closed'
        //     ]);
        // }

        // session()->forget(['register_opened', 'cash_register_id', 'opened_at']);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('status', 'You have been logged out.');
    }



    public function dashboard(): View
    {
        $currentUser = auth()->user();
        $today = Carbon::today();
        $weekStart = $today->copy()->subDays(6)->startOfDay();
        $weekEnd = $today->copy()->endOfDay();

        $todaySales = Sale::whereDate('date', $today)->where('status', '!=', 'cancelled');
        $todayPaid = Payment::where('status', 'completed')
            ->whereNotNull('sale_id')
            ->whereHas('sale', fn ($query) => $query->whereDate('date', $today)->where('status', '!=', 'cancelled'))
            ->sum('amount');

        $trendRows = Sale::whereBetween('date', [$weekStart, $weekEnd])
            ->where('status', '!=', 'cancelled')
            ->get(['date', 'total_amount'])
            ->groupBy(fn ($sale) => $sale->date->toDateString())
            ->map(fn ($sales) => $sales->sum('total_amount'));
        $salesTrend = collect(range(0, 6))->map(function ($offset) use ($today, $trendRows) {
            $date = $today->copy()->subDays(6 - $offset);
            return ['label' => $date->format('D'), 'total' => (float) ($trendRows[$date->toDateString()] ?? 0)];
        });

        $lowStockProducts = Products::where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity')->orderBy('name')->limit(8)
            ->get(['id', 'name', 'code', 'stock_quantity']);

        $recentSales = Sale::with('customer')
            ->withSum(['payments as paid_amount' => fn ($query) => $query->where('status', 'completed')], 'amount')
            ->where('status', '!=', 'cancelled')
            ->orderByDesc('date')->limit(8)
            ->get(['id', 'reference', 'customer_id', 'date', 'total_amount', 'payment_status']);

        return view('admin.dashboard', [
            'ipFromDB' => $currentUser->ip_address,
            'productCount' => Products::count(),
            'todaySalesCount' => (clone $todaySales)->count(),
            'todaySalesTotal' => (clone $todaySales)->sum('total_amount'),
            'todayPaid' => $todayPaid,
            'lowStockCount' => Products::where('stock_quantity', '<=', 5)->count(),
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
            'salesTrend' => $salesTrend,
        ]);
    }



}
