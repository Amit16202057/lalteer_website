<?php

use App\Models\Service;
use App\Models\Designation;
use App\Models\CropsCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

function designationName($id)
{
    $designation = Designation::find($id);
    if ($designation) {
        return $designation->title;
    }
}
function getCropName($id)
{
    $crop = Service::find($id);
    if ($crop) {
        return $crop->title;
    }
}
function getCategoryName($id)
{
    $crop = CropsCategory::find($id);
    if ($crop) {
        return $crop->title;
    }
}
function getCategorySlug($id)
{
    $crop = CropsCategory::find($id);
    if ($crop) {
        return $crop->slug;
    }
}
function getCropSlug($id)
{
    $crop = Service::find($id);
    if ($crop) {
        return $crop->slug;
    }
}


function getTranslatedValue($table, $column, $id) {
    $lang = session('lang', 'en'); 
  
    $translation = DB::table('translation')
        ->where('table_name', $table)
        ->where('column_name', $column)
        ->where('row_id', $id)
        ->where('locale', $lang)
        ->value('translated_text');

    return $translation ?? DB::table($table)->where('id', $id)->value($column);
}

function storeTranslation($table, $column, $rowId, $locale, $translatedText) {
    $locale = strtolower(trim($locale)); // Normalize locale

    // Check if translation exists
    $existing = DB::table('translation')
        ->where([
            ['table_name', '=', $table],
            ['column_name', '=', $column],
            ['row_id', '=', $rowId],
            ['locale', '=', $locale]
        ])
        ->exists();

    if ($existing) {
        // Update existing translation
        DB::table('translation')
            ->where([
                ['table_name', '=', $table],
                ['column_name', '=', $column],
                ['row_id', '=', $rowId],
                ['locale', '=', $locale]
            ])
            ->update(['translated_text' => $translatedText]);
    } else {
        // Insert new translation
        DB::table('translation')->insert([
            'table_name' => $table,
            'column_name' => $column,
            'row_id' => $rowId,
            'locale' => $locale,
            'translated_text' => $translatedText
        ]);
    }

    // Clear Cache
    Cache::forget("translation_{$table}_{$column}_{$rowId}_{$locale}");
}