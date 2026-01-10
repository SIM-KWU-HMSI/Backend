<?php

namespace App\Exports;

use App\Models\ProductionExpense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductionTransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return ProductionExpense::latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Keterangan',
            'Jumlah (Rp)',
            'Dibuat Pada'
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            optional($row->date)->format('Y-m-d') ?? ($row->tanggal ?? '-'),
            $row->description ?? $row->keterangan ?? '-',
            $row->amount ?? $row->jumlah ?? 0,
            optional($row->created_at)->format('Y-m-d H:i:s'),
        ];
    }
}
