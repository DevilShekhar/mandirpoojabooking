<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductSamgri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductSamgriController extends Controller
{
    public function index()
    {
        $products = ProductSamgri::with(['creator', 'updater'])->latest()->get();
        return view('admin.product-samgri.index', compact('products'));
    }

    public function create()
    {
        return view('admin.product-samgri.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255',
                Rule::unique('product_samgri', 'name'),
            ],
            'status' => ['required',Rule::in(['active', 'inactive']),],
        ], [
            'name.required' => 'Please enter Product Samgri name.',
            'name.unique' => 'This Product Samgri name already exists. Please use a different name.',
            'status.required' => 'Please select product status.',
            'status.in' => 'Invalid product status selected.',
        ]);
        $validated['created_by'] = Auth::id();
        $validated['updated_by'] = Auth::id();
        ProductSamgri::create($validated);
        return redirect()->route('admin.product-samgri.index')->with('success', 'Product Samgri created successfully.');
    }

    public function show(ProductSamgri $productSamgri)
    {
        $productSamgri->load(['creator', 'updater']);
        return view('admin.product-samgri.show', compact('productSamgri'));
    }

    public function edit(ProductSamgri $productSamgri)
    {
        return view('admin.product-samgri.edit', compact('productSamgri'));
    }
    public function update(Request $request, ProductSamgri $productSamgri)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:255',
                Rule::unique('product_samgri', 'name')->ignore($productSamgri->id),
            ],
            'status' => ['required',Rule::in(['active', 'inactive']),],
        ], [
            'name.required' => 'Please enter Product Samgri name.',
            'name.unique' => 'This Product Samgri name already exists. Please use a different name.',
            'status.required' => 'Please select product status.',
            'status.in' => 'Invalid product status selected.',
        ]);
        $validated['updated_by'] = Auth::id();
        $productSamgri->update($validated);
        return redirect()->route('admin.product-samgri.index')->with('success', 'Product Samgri updated successfully.');
    }

    public function destroy(ProductSamgri $productSamgri)
    {
        if ($productSamgri->status === 'inactive') {
            return redirect()
                ->route('admin.product-samgri.index')
                ->with('info', 'This Product Samgri is already inactive.');
        }
        $productSamgri->update([
            'status' => 'inactive',
            'updated_by' => Auth::id(),
        ]);
        return redirect()->route('admin.product-samgri.index')->with('success', 'Product Samgri deactivated successfully.');
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);
        try {
            $userId = Auth::id();
            if (!$userId) {
                return redirect()->back()->with('error', 'Please login first.');
            }
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load(
                $request->file('file')->getRealPath()
            );
            $rows = $spreadsheet->getActiveSheet()->toArray(
                null,
                true,
                true,
                false
            );
            if (empty($rows)) {
                return redirect()->back()->with('error', 'The uploaded file is empty.');
            }
            $firstValue = strtolower(trim((string) ($rows[0][0] ?? '')));
            if ($firstValue === 'name') {
                array_shift($rows);
            }
            $names = [];
            $duplicates = [];
            $seenNames = [];
            foreach ($rows as $index => $row) {
                $name = trim((string) ($row[0] ?? ''));
                if ($name === '') {
                    continue;
                }
                $normalizedName = mb_strtolower($name);
                if (in_array($normalizedName, $seenNames, true)) {
                    $duplicates[] = $name;
                    continue;
                }
                $seenNames[] = $normalizedName;
                $names[] = $name;
            }
            $existingNames = ProductSamgri::pluck('name')
                ->map(fn($name) => mb_strtolower(trim($name)))
                ->toArray();
            foreach ($names as $name) {
                if (in_array(mb_strtolower($name), $existingNames, true)) {
                    $duplicates[] = $name;
                }
            }
            if (!empty($duplicates)) {
                $duplicates = array_unique($duplicates);
                return redirect()->back()->withInput()
                    ->with(
                        'error',
                        'Import cancelled! Duplicate product name(s) found: '
                        . implode(', ', $duplicates)
                        . '. Please remove duplicate names and upload again.'
                    );
            }
            if (empty($names)) {
                return redirect()->back()
                    ->with('error', 'No valid product names found in the uploaded file.');
            }
            DB::transaction(function () use ($names, $userId) {
                foreach ($names as $name) {
                    ProductSamgri::create([
                        'name'       => $name,
                        'created_by' => $userId,
                        'updated_by' => $userId,
                        'status'     => 'active',
                    ]);
                }
            });
            return redirect()
                ->route('admin.product-samgri.index')
                ->with('success', count($names) . ' products imported successfully!');

        } catch (\Throwable $e) {
            \Log::error('Product Samagri Import Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while importing products.');
        }
    }
}