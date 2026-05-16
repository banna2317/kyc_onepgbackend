<?php

namespace App\Exports;

use App\Models\UserTopup;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class UserTopupsExport implements FromCollection, WithHeadings 
{
    /**
     * @return \Illuminate\Support\Collection
     */
   public function collection()
    {
        return UserTopup::with('user')
            ->get()
            ->map(function ($item) {
                return [
                    $item->user->name ?? '',
                    $item->user->email ?? '',
                    $item->invoice_id,
                    $item->amount,
                    $item->status,
                    $item->created_at->format('Y-m-d H:i:s'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Username',
            'User Email',
            'Invoice ID',
            'Amount',
            'Status',
            'Created At',
        ];
    }
}
