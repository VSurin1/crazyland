<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $content = require __DIR__.'/data/home-page.php';

        DB::transaction(function () use ($content) {
            foreach ($content['sections'] as $code => $section) {
                DB::table('home_sections')->insert(['code' => $code, ...$section]);
            }

            $linkIds = [];
            foreach ($content['links'] as $placement => $links) {
                foreach ($links as $position => $link) {
                    $linkIds[$link['code']] = DB::table('home_links')->insertGetId([
                        'placement' => $placement,
                        'position' => $position,
                        ...$link,
                    ]);
                }
            }

            foreach ($content['slides'] as $position => $slide) {
                DB::table('home_slides')->insert([
                    'position' => $position,
                    'link_id' => $slide['code'] === 'tariffs' ? $linkIds['tickets'] : null,
                    ...$slide,
                ]);
            }

            foreach (['promotions' => 'home_promotions', 'phones' => 'home_phones', 'categories' => 'home_activity_categories'] as $key => $table) {
                foreach ($content[$key] as $position => $row) {
                    DB::table($table)->insert(['position' => $position, ...$row]);
                }
            }

            $locationIds = [];
            foreach ($content['locations'] as $position => $location) {
                $locationIds[$location['code']] = DB::table('home_locations')->insertGetId(['position' => $position, ...$location]);
            }

            DB::table('home_page_settings')->insert([
                'page' => 'home',
                'default_location_id' => $locationIds['kropyvnytskyi'],
            ]);

            foreach ($content['groups'] as $position => $group) {
                $attractions = $group['activities'];
                unset($group['activities']);
                $groupId = DB::table('home_age_groups')->insertGetId(['position' => $position, ...$group]);

                foreach ($attractions as $attractionPosition => $attraction) {
                    $attractionId = DB::table('home_attractions')->insertGetId($attraction);
                    DB::table('home_age_group_attraction')->insert([
                        'age_group_id' => $groupId,
                        'attraction_id' => $attractionId,
                        'position' => $attractionPosition,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        $content = require __DIR__.'/data/home-page.php';

        DB::transaction(function () use ($content) {
            $links = array_merge(...array_values($content['links']));
            $attractions = array_merge(...array_column($content['groups'], 'activities'));

            DB::table('home_page_settings')->where('page', 'home')->delete();
            DB::table('home_age_groups')->whereIn('code', array_column($content['groups'], 'code'))->delete();
            DB::table('home_attractions')->whereIn('href', array_column($attractions, 'href'))->delete();
            DB::table('home_activity_categories')->whereIn('code', array_column($content['categories'], 'code'))->delete();
            DB::table('home_locations')->whereIn('code', array_column($content['locations'], 'code'))->delete();
            DB::table('home_phones')->whereIn('number', array_column($content['phones'], 'number'))->delete();
            DB::table('home_promotions')->whereIn('code', array_column($content['promotions'], 'code'))->delete();
            DB::table('home_slides')->whereIn('code', array_column($content['slides'], 'code'))->delete();
            DB::table('home_links')->whereIn('code', array_column($links, 'code'))->delete();
            DB::table('home_sections')->whereIn('code', array_keys($content['sections']))->delete();
        });
    }
};
