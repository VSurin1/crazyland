<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            if (DB::table('home_page_settings')->where('page', 'home')->exists()) {
                return;
            }

            $content = require __DIR__.'/data/home-page.php';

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
}
