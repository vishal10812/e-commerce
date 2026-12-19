<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(): View
    {
        $merchants = User::query()
            ->with('creator')
            ->whereHas('role', function ($query): void {
                $query->where('name', 'Merchant');
            })
            ->latest()
            ->get();

        $totalCustomers = User::query()
            ->whereHas('role', function ($query): void {
                $query->where('name', 'Customer');
            })
            ->count();

        return view('super-admin.dashboard', [
            'merchants' => $merchants,
            'totalMerchants' => $merchants->count(),
            'activeMerchants' => $merchants->where('status', 'active')->count(),
            'inactiveMerchants' => $merchants->where('status', '!=', 'active')->count(),
            'totalCustomers' => $totalCustomers,
        ]);
    }

    public function storeMerchant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $merchantRole = Role::where('name', 'Merchant')->firstOrFail();
        $hashedPassword = Hash::make($validated['password']);

        $merchantData = [
            'role_id' => $merchantRole->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password_hash' => $hashedPassword,
            'status' => 'active',
            'created_by' => $request->user()->id,
        ];

        if (Schema::hasColumn('users', 'password')) {
            $merchantData['password'] = $hashedPassword;
        }

        User::create($merchantData);

        return redirect()->route('super-admin.dashboard')
            ->with('success', 'Merchant account created successfully.');
    }

    public function updateMerchant(Request $request, User $merchant): RedirectResponse
    {
        $this->ensureMerchantUser($merchant);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($merchant->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
            'updated_by' => $request->user()->id,
        ];

        if (! empty($validated['password'])) {
            $hashedPassword = Hash::make($validated['password']);
            $updateData['password_hash'] = $hashedPassword;

            if (Schema::hasColumn('users', 'password')) {
                $updateData['password'] = $hashedPassword;
            }
        }

        $merchant->update($updateData);

        return redirect()->route('super-admin.dashboard')
            ->with('success', 'Merchant account updated successfully.');
    }

    public function toggleStatus(Request $request, User $merchant): RedirectResponse
    {
        $this->ensureMerchantUser($merchant);

        $nextStatus = $merchant->status === 'active' ? 'inactive' : 'active';

        $merchant->update([
            'status' => $nextStatus,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('super-admin.dashboard')
            ->with('success', "Merchant status changed to {$nextStatus}.");
    }

    public function destroyMerchant(User $merchant): RedirectResponse
    {
        $this->ensureMerchantUser($merchant);

        $merchant->delete();

        return redirect()->route('super-admin.dashboard')
            ->with('success', 'Merchant account removed successfully.');
    }

    private function ensureMerchantUser(User $user): void
    {
        if ($user->role?->name !== 'Merchant') {
            abort(404);
        }
    }
}
