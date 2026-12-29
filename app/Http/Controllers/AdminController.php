<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\StoreSetting;
use App\Support\StoreDefaults;
use App\Support\StoreResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'dbReady' => StoreResolver::databaseReady(),
            'storeName' => StoreResolver::resolve()['name'] ?? 'Medical Store',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! StoreResolver::databaseReady()) {
            return back()->withErrors([
                'email' => 'Database is not migrated yet. Run php artisan migrate --seed on your server first.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('status', 'Signed out successfully.');
    }

    public function dashboard(): View
    {
        $store = StoreResolver::resolve();
        $total = Medicine::query()->count();
        $inStock = Medicine::query()->where('available', true)->count();
        $outStock = $total - $inStock;
        $categories = Medicine::query()->distinct()->count('category');

        return view('admin.dashboard', [
            'store' => $store,
            'total' => $total,
            'inStock' => $inStock,
            'outStock' => $outStock,
            'categories' => $categories,
            'recent' => Medicine::query()->latest('updated_at')->take(6)->get(),
        ]);
    }

    public function medicines(Request $request): View
    {
        $query = Medicine::query()->orderBy('brand');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                    ->orWhere('generic', 'like', "%{$search}%")
                    ->orWhere('manufacturer', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->query('stock') === 'in') {
            $query->where('available', true);
        } elseif ($request->query('stock') === 'out') {
            $query->where('available', false);
        }

        return view('admin.medicines', [
            'store' => StoreResolver::resolve(),
            'medicines' => $query->get(),
            'categories' => Medicine::query()->orderBy('category')->distinct()->pluck('category')->all(),
            'search' => $search,
            'stockFilter' => (string) $request->query('stock', 'all'),
        ]);
    }

    public function storeMedicine(Request $request): RedirectResponse
    {
        $data = $this->validateMedicine($request);
        Medicine::query()->create($data);
        StoreSetting::setValue('updated_on', now()->format('d/m/Y'));

        return back()->with('status', "Added \"{$data['brand']}\" to stock list.");
    }

    public function updateMedicine(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $this->validateMedicine($request);
        $medicine->update($data);
        StoreSetting::setValue('updated_on', now()->format('d/m/Y'));

        return back()->with('status', "Updated \"{$medicine->brand}\".");
    }

    public function toggleMedicine(Medicine $medicine): RedirectResponse
    {
        $medicine->update(['available' => ! $medicine->available]);
        StoreSetting::setValue('updated_on', now()->format('d/m/Y'));

        $label = $medicine->available ? 'In Stock' : 'Out of Stock';

        return back()->with('status', "Marked \"{$medicine->brand}\" as {$label}.");
    }

    public function destroyMedicine(Medicine $medicine): RedirectResponse
    {
        $name = $medicine->brand;
        $medicine->delete();
        StoreSetting::setValue('updated_on', now()->format('d/m/Y'));

        return back()->with('status', "Removed \"{$name}\" from stock list.");
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'mode' => ['required', 'in:replace,append'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->withErrors(['csv_file' => 'Could not read the uploaded CSV file.']);
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return back()->withErrors(['csv_file' => 'The uploaded CSV file is empty.']);
        }

        // Normalize header names so Marg/Busy/Excel variations all work
        $norm = array_map(fn ($h) => strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '_', $h), '_')), $header);
        $find = function (array $candidates) use ($norm): ?int {
            foreach ($candidates as $c) {
                $idx = array_search($c, $norm, true);
                if ($idx !== false) {
                    return $idx;
                }
            }

            return null;
        };

        $iBrand = $find(['brand_name', 'brand', 'medicine', 'item_name', 'name']);
        $iGeneric = $find(['generic_salt_name', 'generic_name', 'generic', 'salt', 'composition']);
        $iMaker = $find(['manufacturer', 'company', 'maker']);
        $iPack = $find(['dosage_form_pack_size', 'pack_size', 'pack', 'dosage_form']);
        $iMrp = $find(['mrp_inr', 'mrp', 'price']);
        $iPtr = $find(['ptr_inr', 'ptr']);
        $iPtc = $find(['ptc_inr', 'ptc']);
        $iStatus = $find(['availability_status', 'availability', 'status', 'in_stock', 'stock']);
        $iCategory = $find(['category', 'group']);

        if ($iBrand === null) {
            fclose($handle);

            return back()->withErrors([
                'csv_file' => 'CSV must contain a "Brand Name" (or "Brand" / "Name") column header.',
            ]);
        }

        $parsed = [];
        while (($row = fgetcsv($handle)) !== false) {
            $brand = trim((string) ($row[$iBrand] ?? ''));
            if ($brand === '') {
                continue;
            }

            $statusRaw = strtolower(trim((string) ($iStatus !== null ? ($row[$iStatus] ?? 'in stock') : 'in stock')));
            $available = ! in_array($statusRaw, ['out of stock', 'out', 'no', '0', 'false', 'unavailable'], true);

            $mrp = $iMrp !== null ? (float) preg_replace('/[^0-9.]/', '', (string) ($row[$iMrp] ?? '0')) : 0;
            $ptr = $iPtr !== null ? (float) preg_replace('/[^0-9.]/', '', (string) ($row[$iPtr] ?? '0')) : 0;
            $ptc = $iPtc !== null ? (float) preg_replace('/[^0-9.]/', '', (string) ($row[$iPtc] ?? '0')) : $mrp;

            $parsed[] = [
                'brand' => $brand,
                'generic' => trim((string) ($iGeneric !== null ? ($row[$iGeneric] ?? '') : '')),
                'manufacturer' => trim((string) ($iMaker !== null ? ($row[$iMaker] ?? '') : '')),
                'pack' => trim((string) ($iPack !== null ? ($row[$iPack] ?? '') : '')),
                'mrp' => $mrp,
                'ptr' => $ptr,
                'ptc' => $ptc,
                'available' => $available,
                'category' => trim((string) ($iCategory !== null ? ($row[$iCategory] ?? 'General') : 'General')) ?: 'General',
            ];
        }
        fclose($handle);

        if (count($parsed) === 0) {
            return back()->withErrors(['csv_file' => 'No valid medicine rows were found in that CSV.']);
        }

        if ($request->input('mode') === 'replace') {
            Medicine::query()->delete();
        }

        foreach ($parsed as $item) {
            Medicine::query()->updateOrCreate(
                ['brand' => $item['brand'], 'pack' => $item['pack']],
                $item
            );
        }

        $today = now()->format('d/m/Y');
        StoreSetting::setValue('updated_on', $today);

        $count = count($parsed);
        $action = $request->input('mode') === 'replace' ? 'Replaced stock list with' : 'Imported / updated';

        return back()->with('status', "{$action} {$count} medicines. \"Last Updated\" set to {$today}.");
    }

    public function exportCsv(): StreamedResponse
    {
        $rows = [];

        try {
            if (Schema::hasTable('medicines')) {
                $rows = Medicine::query()->orderBy('brand')->get()->map(fn (Medicine $m) => $m->toStoreRow())->all();
            } else {
                $rows = StoreDefaults::data()['medicines'];
            }
        } catch (Throwable) {
            $rows = StoreDefaults::data()['medicines'];
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'S. No.',
                'Brand Name',
                'Generic / Salt Name',
                'Manufacturer',
                'Dosage Form / Pack Size',
                'MRP (INR)',
                'Availability Status',
                'Category',
            ]);

            foreach ($rows as $i => $med) {
                [$brand, $generic, $maker, $pack, $mrp, , , $available] = $med;
                $category = $med[8] ?? 'General';
                fputcsv($out, [
                    $i + 1,
                    $brand,
                    $generic,
                    $maker,
                    $pack,
                    number_format((float) $mrp, 2, '.', ''),
                    $available ? 'In Stock' : 'Out of Stock',
                    $category,
                ]);
            }

            fclose($out);
        }, 'weekly-stock-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'store' => StoreResolver::resolve(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'tagline' => ['required', 'string', 'max:160'],
            'website' => ['required', 'url', 'max:255'],
            'holder' => ['required', 'string', 'max:160'],
            'gstin' => ['nullable', 'string', 'max:32'],
            'address' => ['required', 'string', 'max:400'],
            'phone' => ['required', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:160'],
            'hours' => ['required', 'string', 'max:160'],
            'delivery_note' => ['nullable', 'string', 'max:255'],
            'pharmacist' => ['required', 'string', 'max:160'],
            'qualification' => ['required', 'string', 'max:160'],
            'registration' => ['required', 'string', 'max:80'],
            'registration_valid_till' => ['nullable', 'string', 'max:30'],
            'pharmacist_note' => ['nullable', 'string', 'max:500'],
            'updated_on' => ['required', 'string', 'max:30'],
            'update_schedule' => ['required', 'string', 'max:80'],
            'counter_qr_notice' => ['required', 'string', 'max:255'],
            'licence_form20_no' => ['required', 'string', 'max:80'],
            'licence_form20_valid' => ['nullable', 'string', 'max:30'],
            'licence_form21_no' => ['required', 'string', 'max:80'],
            'licence_form21_valid' => ['nullable', 'string', 'max:30'],
            'licence_h1_no' => ['nullable', 'string', 'max:80'],
            'licence_h1_valid' => ['nullable', 'string', 'max:30'],
            'pharmacist_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $licences = [
            ['type' => 'Drug License No. (Form 20)', 'number' => $validated['licence_form20_no'], 'valid_till' => $validated['licence_form20_valid'] ?? ''],
            ['type' => 'Drug License No. (Form 21)', 'number' => $validated['licence_form21_no'], 'valid_till' => $validated['licence_form21_valid'] ?? ''],
            ['type' => 'Schedule H1 / Narcotics License', 'number' => $validated['licence_h1_no'] ?? '', 'valid_till' => $validated['licence_h1_valid'] ?? ''],
        ];

        $simpleKeys = [
            'name', 'tagline', 'website', 'holder', 'gstin', 'address', 'phone',
            'whatsapp', 'email', 'hours', 'delivery_note', 'pharmacist',
            'qualification', 'registration', 'registration_valid_till',
            'pharmacist_note', 'updated_on', 'update_schedule', 'counter_qr_notice',
        ];

        foreach ($simpleKeys as $key) {
            StoreSetting::setValue($key, $validated[$key] ?? '');
        }

        StoreSetting::setValue('licences', $licences);
        StoreSetting::setValue('hospital', $request->boolean('hospital'));
        StoreSetting::setValue('proposal_watermark', $request->boolean('proposal_watermark'));

        if ($request->hasFile('pharmacist_photo')) {
            $file = $request->file('pharmacist_photo');
            $uploadDir = public_path('uploads');
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = 'pharmacist-'.time().'.'.$file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            StoreSetting::setValue('photo', 'uploads/'.$filename);
        }

        if (! empty($validated['new_password'])) {
            $user = $request->user();
            $user->forceFill(['password' => Hash::make($validated['new_password'])])->save();
        }

        return back()->with('status', 'Store settings updated successfully.');
    }

    private function validateMedicine(Request $request): array
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:160'],
            'generic' => ['required', 'string', 'max:255'],
            'manufacturer' => ['nullable', 'string', 'max:160'],
            'pack' => ['nullable', 'string', 'max:100'],
            'mrp' => ['required', 'numeric', 'min:0'],
            'ptr' => ['nullable', 'numeric', 'min:0'],
            'ptc' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:80'],
        ]);

        return [
            'brand' => $validated['brand'],
            'generic' => $validated['generic'],
            'manufacturer' => $validated['manufacturer'] ?? '',
            'pack' => $validated['pack'] ?? '',
            'mrp' => (float) $validated['mrp'],
            'ptr' => (float) ($validated['ptr'] ?? 0),
            'ptc' => (float) ($validated['ptc'] ?? $validated['mrp']),
            'available' => $request->boolean('available'),
            'category' => ($validated['category'] ?? '') ?: 'General',
        ];
    }
}
