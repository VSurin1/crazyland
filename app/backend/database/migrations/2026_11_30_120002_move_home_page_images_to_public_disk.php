<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replacePaths($this->imagePaths());
    }

    public function down(): void
    {
        $this->replacePaths(array_flip($this->imagePaths()));
    }

    private function imagePaths(): array
    {
        $paths = [
            'home/birthday.webp',
            'home/catalog/aeroxokei-dlia-doroslix.webp',
            'home/catalog/aeroxokei.webp',
            'home/catalog/basketbol.webp',
            'home/catalog/batut-dlia-doroslix.webp',
            'home/catalog/batut-dlia-maleci.webp',
            'home/catalog/batut.webp',
            'home/catalog/category-akvagrim.webp',
            'home/catalog/category-pinyata.webp',
            'home/catalog/category-platni-poslugi.webp',
            'home/catalog/category-poslugi.webp',
            'home/catalog/kacalocka.webp',
            'home/catalog/karusel1.webp',
            'home/catalog/kineticnii-pisok.webp',
            'home/catalog/kolotuska.webp',
            'home/catalog/kulkovii-basei.webp',
            'home/catalog/lazertag.webp',
            'home/catalog/multiediina-kimnata.webp',
            'home/catalog/naduvnii-batut.webp',
            'home/catalog/ninzia-park.webp',
            'home/catalog/roledrom-dlia-doroslix.webp',
            'home/catalog/tiubing-2.webp',
            'home/catalog/tiubing.webp',
            'home/hero.webp',
            'home/promotions/offers.webp',
            'home/promotions/party-pattern.webp',
            'home/promotions/tariffs-pattern.webp',
            'home/promotions/tariffs.webp',
            'home/shows.webp',
            'home/workshops.webp',
        ];

        return array_combine(array_map(fn (string $path) => '/media/'.$path, $paths), $paths);
    }

    private function replacePaths(array $paths): void
    {
        $columnsByTable = [
            'home_sections' => ['image'],
            'home_slides' => ['image', 'background'],
            'home_activity_categories' => ['image'],
            'home_attractions' => ['image'],
        ];

        DB::transaction(function () use ($columnsByTable, $paths) {
            foreach ($columnsByTable as $table => $columns) {
                foreach ($columns as $column) {
                    foreach ($paths as $oldPath => $newPath) {
                        DB::table($table)->where($column, $oldPath)->update([$column => $newPath]);
                    }
                }
            }
        });
    }
};
