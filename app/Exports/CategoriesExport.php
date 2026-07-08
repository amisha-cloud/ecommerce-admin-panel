<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoriesExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Category::select(
            'id',
            'name',
            'description',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Category Name',
            'Description',
            'Status'
        ];
    }
}