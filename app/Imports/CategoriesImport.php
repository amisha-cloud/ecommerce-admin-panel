<?php

namespace App\Imports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class CategoriesImport implements ToModel, WithStartRow
{
    /**
     * Skip the first row (header).
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
     * Import each row.
     */
    public function model(array $row)
    {
        return new Category([
            'name' => $row[1],          // Column B
            'description' => $row[2],   // Column C
            'status' => true,           // Default Active
        ]);
    }
}