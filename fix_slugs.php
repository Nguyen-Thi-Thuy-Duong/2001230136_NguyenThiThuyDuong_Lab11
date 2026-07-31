<?php
use App\Models\TinTuc;
use Illuminate\Support\Str;

$tinTucs = TinTuc::whereNull('slug')->orWhere('slug', '')->get();
$count = 0;
foreach ($tinTucs as $tin) {
    $slug = Str::slug($tin->tieude) ?: Str::random(8);
    // Make sure it's unique
    $original = $slug;
    $i = 2;
    while (TinTuc::where('slug', $slug)->where('id', '<>', $tin->id)->exists()) {
        $slug = "{$original}-{$i}";
        $i++;
    }
    
    $tin->slug = $slug;
    $tin->save();
    $count++;
}
echo "Updated $count news articles with missing slugs.\n";
