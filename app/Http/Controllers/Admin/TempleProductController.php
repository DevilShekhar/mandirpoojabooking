<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Temple;
use App\Models\TempleProduct;
use App\Models\ProductSamgri;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\NamedRange;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class TempleProductController extends Controller
{
    private function templeId(): int
    {
        $user = auth()->user();

        abort_unless($user && $user->hasRole('Store Manager'), 403);
        abort_unless($user->temple_id, 403, 'No temple is assigned to your account.');

        return (int) $user->temple_id;
    }

    private function allowedUnits(): array
    {
        return [
            'piece',
            'packet',
            'pack',
            'box',
            'ml',
            'litre',
            'gram',
            'kg',
            'mg',
            'metre',
            'cm',
            'roll',
            'kit',
            'dozen',
            'pair',
            'set',
            'bottle',
            'jar',
            'bag',
            'bundle',
            'mala',
            'garland',
            'offering',
            'plate',
            'bowl',
            'diya',
            'stick',
            'bunch',
            'basket',
            'thali',
            'pouch',
            'container',
            'can',
            'sachet',
            'tube',
            'string',
            'leaf',
            'flower',
            'coconut',
            'per_person',
            'per_day',
        ];
    }

    private function generateSku(Temple $temple): string
    {
        $prefix = Str::upper(Str::slug($temple->name)) ?: 'TEMPLE';
        $skuPrefix = $prefix . '-';

        $existingSkus = TempleProduct::where('temple_id', $temple->id)
            ->where('sku', 'like', $skuPrefix . '%')
            ->pluck('sku');

        $maxNumber = 0;

        foreach ($existingSkus as $existingSku) {
            if (preg_match('/^' . preg_quote($skuPrefix, '/') . '(\d+)$/i', $existingSku, $matches)) {
                $maxNumber = max($maxNumber, (int) $matches[1]);
            }
        }

        return $skuPrefix . str_pad((string) ($maxNumber + 1), 4, '0', STR_PAD_LEFT);
    }

    private function findProduct(int $id): TempleProduct
    {
        return TempleProduct::where('temple_id', $this->templeId())
            ->where('created_by', auth()->id())
            ->findOrFail($id);
    }

    public function index()
    {
        $templeId = $this->templeId();

        $products = TempleProduct::where('temple_id', $templeId)
            ->where('created_by', auth()->id())
            ->latest()
            ->get();

        return view('admin.temple-products.index', compact('products'));
    }

    public function create()
    {
        $this->templeId();

        $samgriProducts = ProductSamgri::where('status', 'active')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);
        return view('admin.temple-products.create', compact('samgriProducts'));
    }
    public function store(Request $request)
    {
        $templeId = $this->templeId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::exists('product_samgri', 'name')
                    ->where('status', 'active'),
                Rule::unique('temple_products', 'name')
                    ->where('temple_id', $templeId),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'qty' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', Rule::in($this->allowedUnits()),],
            'status' => ['required', 'boolean'],
        ], [
            'name.required' => 'Please select a product name.',
            'name.exists' => 'Please select a valid active product from Product Samgri.',
            'name.unique' => 'This product name already exists for your temple.',
            'qty.required' => 'Please enter the product quantity.',
            'qty.integer' => 'Quantity must be a whole number.',
            'qty.min' => 'Quantity cannot be negative.',
            'unit.required' => 'Please select a product unit.',
            'unit.in' => 'Please select a valid product unit.',
        ]);

        DB::transaction(function () use ($templeId, $validated) {
            $temple = Temple::whereKey($templeId)->lockForUpdate()->firstOrFail();

            $validated['sku'] = $this->generateSku($temple);
            $validated['temple_id'] = $templeId;
            $validated['created_by'] = auth()->id();
            $validated['updated_by'] = auth()->id();

            TempleProduct::create($validated);
        });

        return redirect()
            ->route('admin.temple-products.index')
            ->with('success', 'Temple product created successfully.');
    }

    public function show(int $id)
    {
        $product = $this->findProduct($id);

        return view('admin.temple-products.show', compact('product'));
    }

    public function edit(int $id)
    {
        $product = $this->findProduct($id);
        $samgriProducts = ProductSamgri::where('status', 'active')->orderBy('name', 'asc')->get(['id', 'name']);
        if (!$samgriProducts->contains('name', $product->name)) {
            $samgriProducts->push((object) [
                'id' => null,
                'name' => $product->name,
            ]);
        }
        return view('admin.temple-products.edit', compact('product','samgriProducts'));
    }

    public function update(Request $request, int $id)
    {
        $product = $this->findProduct($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::exists('product_samgri', 'name')->where('status', 'active'),
                Rule::unique('temple_products', 'name')
                    ->where('temple_id', $product->temple_id)
                    ->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99',],
            'qty' => ['required', 'integer', 'min:0',],
            'unit' => ['required', 'string', Rule::in($this->allowedUnits()),],
            'status' => ['required', 'boolean'],
        ], [
            'name.required' => 'Please select a product name.',
            'name.exists' => 'Please select a valid active product from Product Samgri.',
            'name.unique' => 'This product name already exists for your temple.',
            'qty.required' => 'Please enter the product quantity.',
            'qty.integer' => 'Quantity must be a whole number.',
            'qty.min' => 'Quantity cannot be negative.',
            'unit.required' => 'Please select a product unit.',
            'unit.in' => 'Please select a valid product unit.',
        ]);

        $validated['updated_by'] = auth()->id();

        $product->update($validated);

        return redirect()
            ->route('admin.temple-products.index')
            ->with('success', 'Temple product updated successfully.');
    }

    public function destroy(int $id)
    {
        $product = $this->findProduct($id);
        $product->delete();

        return redirect()
            ->route('admin.temple-products.index')
            ->with('success', 'Temple product deleted successfully.');
    }
    private function unitOptions(): array
    {
        return [
            'piece' => 'Piece',
            'packet' => 'Packet',
            'pack' => 'Pack',
            'box' => 'Box',
            'ml' => 'Millilitre (ml)',
            'litre' => 'Litre',
            'gram' => 'Gram (g)',
            'kg' => 'Kilogram (kg)',
            'mg' => 'Milligram (mg)',
            'metre' => 'Metre',
            'cm' => 'Centimetre (cm)',
            'roll' => 'Roll',
            'kit' => 'Kit',
            'dozen' => 'Dozen',
            'pair' => 'Pair',
            'set' => 'Set',
            'bottle' => 'Bottle',
            'jar' => 'Jar',
            'bag' => 'Bag',
            'bundle' => 'Bundle',
            'mala' => 'Mala',
            'garland' => 'Garland',
            'offering' => 'Offering',
            'plate' => 'Plate',
            'bowl' => 'Bowl',
            'diya' => 'Diya',
            'stick' => 'Stick',
            'bunch' => 'Bunch',
            'basket' => 'Basket',
            'thali' => 'Thali',
            'pouch' => 'Pouch',
            'container' => 'Container',
            'can' => 'Can',
            'sachet' => 'Sachet',
            'tube' => 'Tube',
            'string' => 'String',
            'leaf' => 'Leaf',
            'flower' => 'Flower',
            'coconut' => 'Coconut',
            'per_person' => 'Per Person',
            'per_day' => 'Per Day',
        ];
    } 
    public function sample()
    {
        $this->templeId();
        $products = ProductSamgri::where('status', 'active')
            ->orderBy('id', 'asc')
            ->get(['id', 'name']);
        $unitOptions = $this->unitOptions();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Products');
        $headers = [
            'id',
            'name',
            'description',
            'price',
            'qty',
            'unit',
        ];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);
        $sheet->getStyle('A1:F1')
            ->getFill()
            ->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A1:F1')
            ->getFill()
            ->getStartColor()
            ->setRGB('E8DCC5');
        $sheet->getStyle('A1:F1')
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );
        $rowNumber = 2;
        foreach ($products as $product) {
            $sheet->fromArray([
                $product->id,
                $product->name,
                '',
                0.00,
                0,
                'Piece',
            ], null, 'A' . $rowNumber);
            $rowNumber++;
        }
        $sheet->getColumnDimension('A')->setWidth(12);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(40);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(25);
        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('UnitOptions');
        $unitRow = 1;
        foreach ($unitOptions as $key => $label) {
            // Dropdown display label
            $unitSheet->setCellValue(
                'A' . $unitRow,
                $label
            );
            $unitSheet->setCellValue(
                'B' . $unitRow,
                $key
            );
            $unitRow++;
        }
        $lastUnitRow = count($unitOptions);
        $spreadsheet->addNamedRange(
            new NamedRange(
                'UnitList',
                $unitSheet,
                '$A$1:$A$' . $lastUnitRow
            )
        );
        $unitSheet->setSheetState(
            Worksheet::SHEETSTATE_HIDDEN
        );
        for ($i = 2; $i <= 1000; $i++) {
            $validation = $sheet
                ->getCell('F' . $i)
                ->getDataValidation();
            $validation->setType(
                DataValidation::TYPE_LIST
            );
            $validation->setErrorStyle(
                DataValidation::STYLE_STOP
            );
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Invalid Unit');
            $validation->setError(
                'Please select a valid unit from the dropdown list.'
            );
            $validation->setPromptTitle('Select Unit');
            $validation->setPrompt(
                'Please select a unit from the dropdown.'
            );
            $validation->setFormula1('=UnitList');
        }
        $sheet->getStyle('D2:D1000')
            ->getNumberFormat()
            ->setFormatCode('0.00');
        $sheet->getStyle('E2:E1000')
            ->getNumberFormat()
            ->setFormatCode('0');
        $sheet->getStyle('A1:F1000')
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );
        $sheet->freezePane('A2');
        $spreadsheet->setActiveSheetIndex(0);
        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
                $spreadsheet->disconnectWorksheets();
            },
            'temple-products-sample.xlsx',
            [
                'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
    public function import(Request $request)
    {
        $templeId = $this->templeId();
        $userId = auth()->id();
        $spreadsheet = null;
        try {
            $request->validate([
                'file' => [
                    'required',
                    'file',
                    'mimes:xlsx,xls,csv',
                    'max:5120',
                ],
            ], [
                'file.required' => 'Please select an import file.',
                'file.mimes' => 'Only XLSX, XLS and CSV files are allowed.',
                'file.max' => 'File size must not exceed 5 MB.',
            ]);
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());
            $spreadsheet = IOFactory::load($file->getRealPath());
            if ($extension === 'csv') {
                $sheet = $spreadsheet->getActiveSheet();
            } else {
                $sheet = $spreadsheet->getSheetByName('Products');
                if (!$sheet) {
                    throw new \Exception(
                        'Products worksheet not found. Please download the latest sample file.'
                    );
                }
            }
            $rows = $sheet->toArray(null, true, true, false);
            if (empty($rows) || count($rows) < 2) {
                throw new \Exception(
                    'No product records found in the uploaded file.'
                );
            }
            $headers = array_map(function ($header) {
                return mb_strtolower(trim((string) $header));
            }, $rows[0]);
            $requiredHeaders = [
                'id',
                'name',
                'description',
                'price',
                'qty',
                'unit',
            ];
            if ($headers !== $requiredHeaders) {
                throw new \Exception(
                    'Invalid file format. Required columns are exactly: id, name, description, price, qty, unit.'
                );
            }
            $unitOptions = $this->unitOptions();
            $allowedUnits = $this->allowedUnits();
            $unitMap = [];
            foreach ($unitOptions as $key => $label) {
                $unitMap[mb_strtolower(trim($label))] = $key;
                $unitMap[mb_strtolower(trim($key))] = $key;
            }
            $existingProducts = TempleProduct::where('temple_id', $templeId)
                ->pluck('name')
                ->map(function ($name) {
                    return mb_strtolower(trim($name));
                })
                ->flip()
                ->all();

            $importRows = [];
            $errors = [];
            $seenNames = [];
            foreach (array_slice($rows, 1) as $index => $row) {
                $rowNumber = $index + 2;

                $productName = trim((string) ($row[1] ?? ''));
                $description = trim((string) ($row[2] ?? ''));
                $price = trim((string) ($row[3] ?? ''));
                $qty = trim((string) ($row[4] ?? ''));
                $unitLabel = trim((string) ($row[5] ?? ''));

                if (
                    $productName === '' &&
                    $description === '' &&
                    $price === '' &&
                    $qty === '' &&
                    $unitLabel === ''
                ) {
                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDATE PRODUCT NAME
                |--------------------------------------------------------------------------
                */

                if ($productName === '') {

                    $errors[] = "Row {$rowNumber}: Product name is required.";

                    continue;
                }

                if (mb_strlen($productName) > 255) {

                    $errors[] = "Row {$rowNumber}: Product name cannot exceed 255 characters.";

                    continue;
                }

                $normalizedName = mb_strtolower(trim($productName));

                /*
                |--------------------------------------------------------------------------
                | VALIDATE DESCRIPTION
                |--------------------------------------------------------------------------
                */

                if (mb_strlen($description) > 5000) {

                    $errors[] = "Row {$rowNumber}: Description cannot exceed 5000 characters.";

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDATE PRICE
                |--------------------------------------------------------------------------
                */

                if (
                    $price === '' ||
                    !is_numeric($price) ||
                    !is_finite((float) $price) ||
                    (float) $price < 0 ||
                    (float) $price > 99999999.99
                ) {

                    $errors[] = "Row {$rowNumber}: Please enter a valid price.";

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDATE QUANTITY
                |--------------------------------------------------------------------------
                */

                if (
                    $qty === '' ||
                    !is_numeric($qty) ||
                    !is_finite((float) $qty) ||
                    (float) $qty < 0 ||
                    floor((float) $qty) != (float) $qty ||
                    (float) $qty > 2147483647
                ) {

                    $errors[] = "Row {$rowNumber}: Quantity must be a valid non-negative whole number.";

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDATE UNIT
                |--------------------------------------------------------------------------
                */

                $normalizedUnit = mb_strtolower(trim($unitLabel));

                $unit = $unitMap[$normalizedUnit] ?? null;

                if (
                    !$unit ||
                    !in_array($unit, $allowedUnits, true)
                ) {

                    $errors[] = "Row {$rowNumber}: Invalid unit '{$unitLabel}'. Please select a valid unit.";

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | CHECK DUPLICATE NAME IN EXCEL
                |--------------------------------------------------------------------------
                */

                if (isset($seenNames[$normalizedName])) {

                    $errors[] = "Row {$rowNumber}: Duplicate product name '{$productName}' in the uploaded file.";

                    continue;
                }

                $seenNames[$normalizedName] = true;

                /*
                |--------------------------------------------------------------------------
                | CHECK EXISTING TEMPLE PRODUCT
                |--------------------------------------------------------------------------
                */

                if (isset($existingProducts[$normalizedName])) {

                    $errors[] = "Row {$rowNumber}: Product '{$productName}' already exists in your temple.";

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | PREPARE IMPORT DATA
                |--------------------------------------------------------------------------
                */

                $importRows[] = [

                    'name' => $productName,

                    'description' => $description !== ''
                        ? $description
                        : null,

                    'price' => round((float) $price, 2),

                    'qty' => (int) $qty,

                    'unit' => $unit,

                ];
            }

            /*
            |--------------------------------------------------------------------------
            | STOP IMPORT IF VALIDATION ERRORS EXIST
            |--------------------------------------------------------------------------
            */

            if (!empty($errors)) {

                return redirect()
                    ->route('admin.temple-products.index')
                    ->with('import_errors', $errors);
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK IMPORT DATA
            |--------------------------------------------------------------------------
            */

            if (empty($importRows)) {

                throw new \Exception(
                    'No valid products found for import.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | INSERT PRODUCTS USING DATABASE TRANSACTION
            |--------------------------------------------------------------------------
            */

            DB::transaction(function () use (
                $templeId,
                $userId,
                $importRows
            ) {

                /*
                |--------------------------------------------------------------------------
                | LOCK TEMPLE RECORD
                |--------------------------------------------------------------------------
                */

                $temple = Temple::whereKey($templeId)
                    ->lockForUpdate()
                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | RECHECK EXISTING PRODUCT NAMES
                |--------------------------------------------------------------------------
                */

                $currentNames = TempleProduct::where('temple_id', $templeId)
                    ->lockForUpdate()
                    ->pluck('name')
                    ->map(function ($name) {
                        return mb_strtolower(trim($name));
                    })
                    ->flip()
                    ->all();

                foreach ($importRows as $product) {

                    $normalizedName = mb_strtolower(trim($product['name']));

                    if (isset($currentNames[$normalizedName])) {

                        throw new \Exception(
                            "Product '{$product['name']}' already exists in your temple. Please download the latest sample file."
                        );
                    }

                    $currentNames[$normalizedName] = true;
                }

                /*
                |--------------------------------------------------------------------------
                | INSERT TEMPLE PRODUCTS
                |--------------------------------------------------------------------------
                */

                foreach ($importRows as $product) {

                    TempleProduct::create([

                        'temple_id' => $templeId,

                        'sku' => $this->generateSku($temple),

                        'name' => $product['name'],

                        'description' => $product['description'],

                        'price' => $product['price'],

                        'qty' => $product['qty'],

                        'unit' => $product['unit'],

                        'status' => 1,

                        'created_by' => $userId,

                        'updated_by' => $userId,

                    ]);
                }
            });

            /*
            |--------------------------------------------------------------------------
            | SUCCESS RESPONSE
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('admin.temple-products.index')
                ->with(
                    'success',
                    count($importRows) . ' temple products imported successfully.'
                );

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            \Log::error('Temple Product Import Error', [

                'user_id' => $userId,

                'temple_id' => $templeId,

                'error' => $e->getMessage(),

                'file' => $e->getFile(),

                'line' => $e->getLine(),

            ]);

            return redirect()
                ->route('admin.temple-products.index')
                ->with(
                    'error',
                    'Product import failed: ' . $e->getMessage()
                );

        } finally {

            if ($spreadsheet !== null) {

                $spreadsheet->disconnectWorksheets();

            }
        }
    }
}
