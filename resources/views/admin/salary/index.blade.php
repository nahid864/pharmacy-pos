@extends('admin.layouts.app')

@section('title', 'Salary & Expenses')

@push('styles')
<style>
    .stat-card { border-radius: 12px; padding: 18px 20px; color: #fff; }
    .emp-avatar {
        width: 38px; height: 38px; border-radius: 50%;
        background: #1a7a3e; color: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 15px; flex-shrink: 0;
    }
</style>
@endpush

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0">Salary & Expenses</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">Salary & Expenses</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- ── TOP BUTTONS ── --}}
    <div class="d-flex justify-content-end mb-3 gap-2">
        <button class="btn btn-success mr-2" data-toggle="modal" data-target="#salaryModal">
            <i class="fas fa-plus mr-1"></i> Add Salary
        </button>
        <button class="btn btn-warning" data-toggle="modal" data-target="#expenseModal">
            <i class="fas fa-file-invoice-dollar mr-1"></i> Add Expense
        </button>
    </div>

    {{-- ════════════════════════════════════════
         SECTION 1: EMPLOYEES
    ════════════════════════════════════════ --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-users mr-2 text-success"></i>Employees
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Base Salary</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="emp-avatar mr-3">
                                            {{ strtoupper(substr($emp->first_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong>{{ $emp->first_name }} {{ $emp->last_name }}</strong>
                                            @if($emp->phone ?? $emp->mobile_no)
                                                <br><small class="text-muted">{{ $emp->phone ?? $emp->mobile_no }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge
                                        {{ $emp->role === 'admin' ? 'badge-danger' : '' }}
                                        {{ $emp->role === 'manager' ? 'badge-primary' : '' }}
                                        {{ $emp->role === 'cashier' ? 'badge-success' : '' }}
                                        px-2 py-1">
                                        {{ ucfirst($emp->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($emp->salary)
                                        <strong class="text-success">৳ {{ number_format($emp->salary, 2) }}</strong>
                                    @else
                                        <span class="text-muted">Not set</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-success open-salary-btn"
                                        data-user-id="{{ $emp->id }}"
                                        data-name="{{ $emp->first_name }} {{ $emp->last_name }}"
                                        title="Add Salary">
                                        <i class="fas fa-plus mr-1"></i> Add Salary
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         SECTION 2: SALARY RECORDS
    ════════════════════════════════════════ --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-money-bill-wave mr-2 text-primary"></i>Salary Records
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Month / Year</th>
                            <th>Paid Date</th>
                            <th>Note</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $acc)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <strong>{{ $acc->first_name }} {{ $acc->last_name }}</strong><br>
                                    <small class="text-muted">{{ ucfirst($acc->role) }}</small>
                                </td>
                                <td>
                                    @php
                                        $typeColor = ['salary'=>'success','bonus'=>'primary','advance'=>'warning','deduction'=>'danger'];
                                    @endphp
                                    <span class="badge badge-{{ $typeColor[$acc->type] ?? 'secondary' }} px-2 py-1">
                                        {{ ucfirst($acc->type) }}
                                    </span>
                                </td>
                                <td class="font-weight-bold text-success">
                                    ৳ {{ number_format($acc->amount, 2) }}
                                </td>
                                <td>
                                    @if($acc->salary_month && $acc->salary_year)
                                        {{ date('F', mktime(0,0,0,$acc->salary_month,1)) }} {{ $acc->salary_year }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($acc->paid_date)
                                        {{ \Carbon\Carbon::parse($acc->paid_date)->format('d M Y') }}
                                    @else
                                        {{ \Carbon\Carbon::parse($acc->created_at)->format('d M Y') }}
                                    @endif
                                </td>
                                <td>{{ $acc->note ?? '—' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary edit-salary-btn mr-1"
                                        data-id="{{ $acc->id }}"
                                        data-amount="{{ $acc->amount }}"
                                        data-type="{{ $acc->type }}"
                                        data-month="{{ $acc->salary_month }}"
                                        data-year="{{ $acc->salary_year }}"
                                        data-paid_date="{{ $acc->paid_date }}"
                                        data-note="{{ $acc->note }}"
                                        title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </button>
                                    <form action="{{ route('admin.salary.delete', $acc->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Delete this salary record?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No salary records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════
         SECTION 3: EXPENSES
    ════════════════════════════════════════ --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom d-flex align-items-center">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-file-invoice-dollar mr-2 text-warning"></i>Expenses
            </h3>
            @php
                $totalExpenses = $expenses->sum('amount');
            @endphp
            <span class="ml-auto font-weight-bold text-danger">
                Total: ৳ {{ number_format($totalExpenses, 2) }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge badge-secondary px-2 py-1">{{ $exp->category }}</span>
                                </td>
                                <td class="font-weight-bold text-danger">
                                    ৳ {{ number_format($exp->amount, 2) }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($exp->expense_date)->format('d M Y') }}</td>
                                <td>{{ $exp->note ?? '—' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.expenses.destroy', $exp->id) }}" method="POST"
                                          class="d-inline" onsubmit="return confirm('Delete this expense?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No expenses recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</section>


{{-- ═══════════════════════════════════════════════════
     MODAL: ADD / EDIT SALARY
═══════════════════════════════════════════════════ --}}
<div class="modal fade" id="salaryModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.salary.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-money-bill-wave mr-2"></i>Add Salary Record</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label class="font-weight-semibold">Employee <span class="text-danger">*</span></label>
                    <select name="user_id" id="salary-user-id" class="form-control" required>
                        <option value="">— Select Employee —</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->first_name }} {{ $emp->last_name }} ({{ ucfirst($emp->role) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Amount (৳) <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="salary">Salary</option>
                                <option value="bonus">Bonus</option>
                                <option value="advance">Advance</option>
                                <option value="deduction">Deduction</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Month</label>
                            <select name="salary_month" class="form-control">
                                <option value="">— Month —</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}" {{ now()->month == $m ? 'selected' : '' }}>
                                        {{ date('F', mktime(0,0,0,$m,1)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Year</label>
                            <select name="salary_year" class="form-control">
                                @foreach(range(now()->year, now()->year - 3) as $y)
                                    <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-semibold">Payment Date</label>
                    <input type="date" name="paid_date" class="form-control" value="{{ now()->toDateString() }}">
                </div>

                <div class="form-group mb-0">
                    <label class="font-weight-semibold">Note</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="Optional note..."></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Save Record
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     MODAL: EDIT SALARY
═══════════════════════════════════════════════════ --}}
<div class="modal fade" id="editSalaryModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editSalaryForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-pen mr-2"></i>Edit Salary Record</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Amount (৳)</label>
                            <input type="number" name="amount" id="edit-amount" class="form-control" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Type</label>
                            <select name="type" id="edit-type" class="form-control" required>
                                <option value="salary">Salary</option>
                                <option value="bonus">Bonus</option>
                                <option value="advance">Advance</option>
                                <option value="deduction">Deduction</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Month</label>
                            <select name="salary_month" id="edit-month" class="form-control">
                                <option value="">— Month —</option>
                                @foreach(range(1, 12) as $m)
                                    <option value="{{ $m }}">{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-semibold">Year</label>
                            <select name="salary_year" id="edit-year" class="form-control">
                                @foreach(range(now()->year, now()->year - 3) as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-semibold">Payment Date</label>
                    <input type="date" name="paid_date" id="edit-paid-date" class="form-control">
                </div>

                <div class="form-group mb-0">
                    <label class="font-weight-semibold">Note</label>
                    <textarea name="note" id="edit-note" class="form-control" rows="2"></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Update
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════
     MODAL: ADD EXPENSE
═══════════════════════════════════════════════════ --}}
<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.expenses.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header bg-warning">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-file-invoice-dollar mr-2"></i>Add Expense</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">

                <div class="form-group">
                    <label class="font-weight-semibold">Category <span class="text-danger">*</span></label>
                    <select name="category" class="form-control" required>
                        <option value="">— Select Category —</option>
                        <option value="Rent">Rent</option>
                        <option value="Utilities">Utilities (Electric/Water/Gas)</option>
                        <option value="Office Supplies">Office Supplies</option>
                        <option value="Equipment">Equipment & Maintenance</option>
                        <option value="Transport">Transport</option>
                        <option value="Salary">Salary Payment</option>
                        <option value="Marketing">Marketing & Advertising</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="font-weight-semibold">Amount (৳) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" class="form-control" min="0" step="0.01" required>
                </div>

                <div class="form-group">
                    <label class="font-weight-semibold">Date <span class="text-danger">*</span></label>
                    <input type="date" name="expense_date" class="form-control" value="{{ now()->toDateString() }}" required>
                </div>

                <div class="form-group mb-0">
                    <label class="font-weight-semibold">Note</label>
                    <textarea name="note" class="form-control" rows="2" placeholder="Optional details..."></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning font-weight-bold">
                    <i class="fas fa-save mr-1"></i> Save Expense
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    // Open salary modal pre-filled with employee from row button
    $(document).on('click', '.open-salary-btn', function () {
        var userId = $(this).data('user-id');
        var name   = $(this).data('name');
        $('#salary-user-id').val(userId);
        $('#salaryModal .modal-title').html('<i class="fas fa-money-bill-wave mr-2"></i>Add Salary — ' + name);
        $('#salaryModal').modal('show');
    });

    // Edit salary — populate modal
    $(document).on('click', '.edit-salary-btn', function () {
        var id       = $(this).data('id');
        var amount   = $(this).data('amount');
        var type     = $(this).data('type');
        var month    = $(this).data('month');
        var year     = $(this).data('year');
        var paidDate = $(this).data('paid_date');
        var note     = $(this).data('note');

        $('#edit-amount').val(amount);
        $('#edit-type').val(type);
        $('#edit-month').val(month);
        $('#edit-year').val(year);
        $('#edit-paid-date').val(paidDate || '');
        $('#edit-note').val(note || '');

        $('#editSalaryForm').attr('action', '/admin/salary/' + id + '/update');
        $('#editSalaryModal').modal('show');
    });

});
</script>
@endpush
