<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickBooks Purchase Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3>QuickBooks Purchase Orders</h3>

    <div class="mb-3">
        @if(!$connected)
            <a href="{{ route('qb.connect') }}" class="btn btn-primary">Connect to QuickBooks</a>
            <a href="{{ route('qb.export') }}" class="btn btn-outline-secondary">Export CSV</a>
        @else
            <a href="{{ route('qb.fetch') }}" class="btn btn-success">Fetch Purchase Orders</a>
            <a href="{{ route('qb.export') }}" class="btn btn-outline-secondary">Export CSV</a>
            <a href="{{ route('qb.disconnect') }}" class="btn btn-danger">Disconnect</a>
        @endif
    </div>
    <div class="d-flex justify-content-end align-items-end mb-3">
        <form action="{{ route('home') }}" method="GET" class="d-flex" style="max-width: 300px;">
            <input type="text" name="search" class="form-control me-2" placeholder="Search..." value="{{ $search ?? '' }}">
            <button class="btn btn-outline-primary" type="submit">Search</button>
        </form>
    </div>

    <table class="table table-striped table-responsive">
        <thead>
        <tr>
            <th>ID</th>
            <th>Txn Date</th>
            <th>Vendor</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody>
        @forelse($pos as $po)
            <tr>
                <td>{{ $po->po_id }}</td>
                <td>{{ $po->txn_date }}</td>
                <td>{{ $po->vendor_name }}</td>
                <td>{{ $po->total_amt }}</td>
                <td>{{ $po->status }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">No purchase orders yet.</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-3">
        {{ $pos->links('pagination::bootstrap-5') }}
    </div>
</div>
<!-- toast noti -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1100">
    @if(session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // toast js
    document.addEventListener('DOMContentLoaded', function () {
        const toasts = document.querySelectorAll('.toast');
        toasts.forEach(toastEl => {
            const bsToast = new bootstrap.Toast(toastEl, { delay: 4000 });
            bsToast.show();
        });
    });
</script>
</body>
</html>
