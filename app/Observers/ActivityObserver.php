<?php

namespace App\Observers;

use App\Models\{ActivityLog, Brand, Categories, Companies, Payment, PosRegisters, Products, Purchase, Qualitys, Sale, SubCategory, Units, User, Warehouses};
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class ActivityObserver
{
    public function created(Model $model): void { $this->record('created', $model); }

    public function updated(Model $model): void
    {
        $changed = array_diff(array_keys($model->getChanges()), ['updated_at', 'ip_address', 'last_login_at']);
        if (!$changed) return;

        // Stock movement caused by a sale is already represented by the sale activity.
        $route = request()->route()?->getName();
        if ($model instanceof Products && in_array($route, ['sales.store', 'sales.update', 'pos.store', 'purchases.store', 'purchases.update'], true)) return;
        if ($model instanceof PosRegisters && !array_diff($changed, ['total_cash'])) return;
        $this->record('updated', $model);
    }

    public function deleted(Model $model): void { $this->record('deleted', $model); }

    private function record(string $action, Model $model): void
    {
        $subject = $this->subject($model);
        if (!$subject) return;

        [$type, $name, $routeName, $routeId] = $subject;
        $url = Route::has($routeName) ? route($routeName, $routeId) : route('admin.dashboard');
        ActivityLog::record($action, $type, $model->getKey(), $name, $url);
    }

    private function subject(Model $model): ?array
    {
        if ($model instanceof Products) return ['product', $model->name . ($model->code ? ' (' . $model->code . ')' : ''), 'products.show', $model->id];
        if ($model instanceof Sale) return ['sale', (string) ($model->reference ?? ('Sale #' . $model->id)), 'sales.show', $model->id];
        if ($model instanceof Purchase) return ['purchase', (string) ($model->reference ?? ('Purchase #' . $model->id)), 'purchases.edit', $model->id];
        if ($model instanceof User) return ['user', $model->name, 'users.index', []];
        if ($model instanceof Companies) {
            $group = (int) $model->group_id;
            [$type, $route] = match ($group) { 3 => ['biller', 'billers.edit'], 4 => ['customer', 'customers.edit'], 5 => ['supplier', 'suppliers.edit'], default => ['company', 'admin.dashboard'] };
            return [$type, $model->name, $route, $route === 'admin.dashboard' ? [] : $model->id];
        }
        if ($model instanceof Payment) {
            $sale = $model->sale;
            $purchase = $model->purchase;
            $parent = $sale?->reference ?? $purchase?->reference;
            return ['payment', '$' . number_format((float) $model->amount, 2) . ($parent ? ' · ' . $parent : ''), $sale ? 'sales.show' : ($purchase ? 'purchases.edit' : 'admin.dashboard'), $sale?->id ?? $purchase?->id ?? []];
        }
        if ($model instanceof Categories) return ['category', $model->name, 'categories.index', []];
        if ($model instanceof SubCategory) return ['subcategory', $model->name, 'sub_category.index', []];
        if ($model instanceof Brand) return ['brand', $model->name, 'brands.index', []];
        if ($model instanceof Units) return ['unit', $model->name, 'units.index', []];
        if ($model instanceof Warehouses) return ['warehouse', $model->name, 'warehouse.index', []];
        if ($model instanceof Qualitys) return ['quality', $model->name, 'qualitys.index', []];
        if ($model instanceof PosRegisters) return ['register', $model->reference ?? ('#' . $model->id), 'reports.open-register', []];

        return null;
    }
}
