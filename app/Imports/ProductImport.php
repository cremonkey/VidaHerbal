<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ProductImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Find category by name or ID
        $category = null;
        if (!empty($row['category'])) {
            $category = Category::where('name', $row['category'])
                ->orWhere('id', $row['category'])
                ->first();
        }
        
        return new Product([
            'name' => $row['name'],
            'slug' => $row['slug'] ?? Str::slug($row['name']),
            'category_id' => $category?->id ?? $row['category_id'] ?? null,
            'description' => $row['description'] ?? null,
            'purity_percentage' => $row['purity_percentage'] ?? null,
            'moisture_percentage' => $row['moisture_percentage'] ?? null,
            'moq_kg' => $row['moq_kg'] ?? null,
            'origin' => $row['origin'] ?? null,
            'drying_method' => $row['drying_method'] ?? null,
            'packaging' => $row['packaging'] ?? null,
            'is_featured' => $this->parseFeatured($row['is_featured'] ?? 'no'),
            'image' => $row['image'] ?? null,
            'sort_order' => $row['sort_order'] ?? 0,
        ]);
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'price' => 'nullable|numeric|min:0',
            'stock_status' => 'nullable|in:in_stock,out_of_stock,pre_order',
        ];
    }

    /**
     * Parse featured column (yes/no, 1/0, true/false)
     */
    private function parseFeatured($value): bool
    {
        $value = strtolower(trim($value));
        return in_array($value, ['yes', '1', 'true', 'y']);
    }
}

