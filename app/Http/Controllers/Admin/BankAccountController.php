<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function __construct()
    {
        $this->ensureUserHasRole('admin');
    }

    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $query = BankAccount::query();
        
        if ($type !== 'all') {
            $query->where('type', $type);
        }
        
        $bankAccounts = $query->orderBy('type')->orderBy('name')->paginate(10)->appends($request->query());
        
        $stats = [
            'total' => BankAccount::count(),
            'bank_transfer' => BankAccount::where('type', 'bank_transfer')->count(),
            'virtual_account' => BankAccount::where('type', 'virtual_account')->count(),
            'active' => BankAccount::where('is_active', true)->count(),
            'inactive' => BankAccount::where('is_active', false)->count(),
        ];
        
        return view('admin.bank-accounts', compact('bankAccounts', 'stats', 'type'));
    }

    public function create()
    {
        return view('admin.bank-account-form', ['bankAccount' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:bank_accounts,code',
            'account_number' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'type' => 'required|in:bank_transfer,virtual_account',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        BankAccount::create($validated);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        return view('admin.bank-account-form', compact('bankAccount'));
    }

    public function update(Request $request, $id)
    {
        $bankAccount = BankAccount::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:bank_accounts,code,' . $id,
            'account_number' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'type' => 'required|in:bank_transfer,virtual_account',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $bankAccount->update($validated);

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bankAccount = BankAccount::findOrFail($id);
        $bankAccount->delete();

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil dihapus.');
    }
}
