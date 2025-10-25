<?php

namespace App\Exports;

use App\Models\PurchaseOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PurchaseOrdersExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return PurchaseOrder::select('po_id', 'txn_date', 'vendor_name', 'total_amt', 'status')->get();
    }
    public function headings(): array
    {
        return [
            'PO ID',
            'Transaction Date',
            'Vendor Name',
            'Total Amount',
            'Status',
        ];
    }
}
