<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function salary()
    {
        // Staff members who receive salary
        $employees = DB::table('tbl_info_user')
            ->whereIn('role', ['admin', 'manager', 'cashier'])
            ->orderBy('first_name')
            ->get();

        // Salary records with employee name
        $accounts = DB::table('tbl_user_accounts')
            ->join('tbl_info_user', 'tbl_user_accounts.user_id', '=', 'tbl_info_user.id')
            ->select(
                'tbl_user_accounts.*',
                'tbl_info_user.first_name',
                'tbl_info_user.last_name',
                'tbl_info_user.role'
            )
            ->latest('tbl_user_accounts.id')
            ->get();

        // Expenses
        $expenses = Expense::latest()->get();

        return view('admin.salary.index', compact('employees', 'accounts', 'expenses'));
    }

    public function salaryStore(Request $request)
    {
        $request->validate([
            'user_id'      => 'required|exists:tbl_info_user,id',
            'amount'       => 'required|numeric|min:0',
            'type'         => 'required|in:salary,bonus,advance,deduction',
            'salary_month' => 'nullable|integer|between:1,12',
            'salary_year'  => 'nullable|integer|min:2000|max:2100',
            'paid_date'    => 'nullable|date',
            'note'         => 'nullable|string|max:500',
        ]);

        DB::table('tbl_user_accounts')->insert([
            'user_id'      => $request->user_id,
            'amount'       => $request->amount,
            'type'         => $request->type,
            'salary_month' => $request->salary_month,
            'salary_year'  => $request->salary_year,
            'paid_date'    => $request->paid_date,
            'note'         => $request->note,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        // Update base salary on user profile if type = salary
        if ($request->type === 'salary') {
            DB::table('tbl_info_user')
                ->where('id', $request->user_id)
                ->update(['salary' => $request->amount, 'updated_at' => now()]);
        }

        return redirect()->route('admin.salary.index')->with('success', 'Salary record added successfully.');
    }

    public function salaryUpdate(Request $request, $id)
    {
        $request->validate([
            'amount'       => 'required|numeric|min:0',
            'type'         => 'required|in:salary,bonus,advance,deduction',
            'salary_month' => 'nullable|integer|between:1,12',
            'salary_year'  => 'nullable|integer|min:2000|max:2100',
            'paid_date'    => 'nullable|date',
            'note'         => 'nullable|string|max:500',
        ]);

        DB::table('tbl_user_accounts')->where('id', $id)->update([
            'amount'       => $request->amount,
            'type'         => $request->type,
            'salary_month' => $request->salary_month,
            'salary_year'  => $request->salary_year,
            'paid_date'    => $request->paid_date,
            'note'         => $request->note,
            'updated_at'   => now(),
        ]);

        return redirect()->route('admin.salary.index')->with('success', 'Salary record updated successfully.');
    }

    public function salaryDelete($id)
    {
        DB::table('tbl_user_accounts')->where('id', $id)->delete();

        return redirect()->route('admin.salary.index')->with('success', 'Record deleted successfully.');
    }

    public function storeExpense(Request $request)
    {
        $request->validate([
            'category'     => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'note'         => 'nullable|string|max:500',
        ]);

        Expense::create([
            'category'     => $request->category,
            'amount'       => $request->amount,
            'expense_date' => $request->expense_date,
            'note'         => $request->note,
            'created_by'   => Auth::id(),
        ]);

        return redirect()->route('admin.salary.index')->with('success', 'Expense added successfully.');
    }

    public function destroyExpense($id)
    {
        Expense::findOrFail($id)->delete();

        return redirect()->route('admin.salary.index')->with('success', 'Expense deleted successfully.');
    }
}
