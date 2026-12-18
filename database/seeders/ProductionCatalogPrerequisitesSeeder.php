<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductionCatalogPrerequisitesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
             * 1. Required production categories
             * Existing records will not be modified.
             */

            $categories = [
                'Natural Gemstones' => 'natural-gemstones',
                'Beaded Bracelets & Crystals' => 'beaded-bracelets-crystals',
                'Healing Crystals' => 'healing-crystals',
                'Best Sellers' => 'best-sellers',
                'Money Magnet Collection' => 'money-magnet-collection',
                'Zodiac Bracelets' => 'zodiac-bracelets',
                'Seven Chakra Healing' => 'seven-chakra-healing',
                'Sacred Pyramids' => 'sacred-pyramids',
                'Sacred Essentials' => 'sacred-essentials',
                'Home Energy Decor' => 'home-energy-decor',
                'Rudraksha Malas' => 'rudraksha-malas',
                'Puja & Rituals' => 'puja-rituals',
                'Japa Malas' => 'japa-malas',
                'Pendants & Amulets' => 'pendants-amulets',
            ];

            $createdCategories = 0;

            foreach ($categories as $name => $slug) {

                $exists = DB::table('categories')
                    ->where('slug', $slug)
                    ->orWhere('name', $name)
                    ->exists();

                if ($exists) {
                    continue;
                }

                DB::table('categories')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'display_order' => 0,
                    'is_active' => true,
                    'is_featured_home' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $createdCategories++;
            }

            /*
             * 2. Required zodiac signs
             * Existing records will not be modified.
             */

            $zodiacSigns = [
                'Aries' => 'aries',
                'Taurus' => 'taurus',
                'Gemini' => 'gemini',
                'Cancer' => 'cancer',
                'Leo' => 'leo',
                'Virgo' => 'virgo',
                'Libra' => 'libra',
                'Scorpio' => 'scorpio',
                'Sagittarius' => 'sagittarius',
                'Capricorn' => 'capricorn',
                'Aquarius' => 'aquarius',
                'Pisces' => 'pisces',
            ];

            $createdZodiacSigns = 0;

            foreach ($zodiacSigns as $name => $slug) {

                $exists = DB::table('zodiac_signs')
                    ->where('slug', $slug)
                    ->orWhere('name', $name)
                    ->exists();

                if ($exists) {
                    continue;
                }

                DB::table('zodiac_signs')->insert([
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                    'display_order' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $createdZodiacSigns++;
            }

            echo "ProductionCatalogPrerequisitesSeeder completed successfully.\n";
            echo "New categories created: {$createdCategories}\n";
            echo "New zodiac signs created: {$createdZodiacSigns}\n";
        });
    }
}
