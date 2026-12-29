<?php

namespace App\Support;

use App\Models\Medicine;
use App\Models\StoreSetting;
use Illuminate\Support\Facades\Schema;
use Throwable;

class StoreResolver
{
    /**
     * Load live store data from the database when available and migrated;
     * otherwise fall back to StoreDefaults so read-only demo hosts (like Vercel)
     * continue working cleanly with zero errors.
     */
    public static function resolve(): array
    {
        $store = StoreDefaults::data();

        try {
            if (Schema::hasTable('store_settings')) {
                $settings = StoreSetting::allAsMap();
                foreach ($settings as $key => $val) {
                    if ($key === 'licences') {
                        $decoded = json_decode((string) $val, true);
                        if (is_array($decoded)) {
                            $store['licences'] = $decoded;
                        }
                    } elseif (in_array($key, ['hospital', 'proposal_watermark'], true)) {
                        $store[$key] = $val === '1' || $val === 'true';
                    } else {
                        $store[$key] = $val;
                    }
                }
            }

            if (Schema::hasTable('medicines')) {
                $rows = Medicine::query()->orderBy('brand')->get();
                $store['medicines'] = $rows->map(fn (Medicine $m) => $m->toStoreRow())->all();
                $store['stock_report_url'] = route('stock.export');
            }
        } catch (Throwable) {
            // Fall back silently to StoreDefaults when no database is configured
        }

        return $store;
    }

    public static function databaseReady(): bool
    {
        try {
            return Schema::hasTable('users')
                && Schema::hasTable('medicines')
                && Schema::hasTable('store_settings');
        } catch (Throwable) {
            return false;
        }
    }
}
