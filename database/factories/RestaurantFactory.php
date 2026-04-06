<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Restaurant>
 */
class RestaurantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Cơm Dĩa', 'Bánh mỳ', 'Bún phở'];
        $images = [
            'Cơm Dĩa' => 'com_sieu_mai.png',
            'Bánh mỳ' => 'banh_mi.png',
            'Bún phở' => 'bun_pho.png'
        ];
        $category = $this->faker->randomElement($categories);
        $names = [
            'Cơm Dĩa' => ['COM SIEU MAI', 'COM CHAY', 'COM BO KHO', 'COM GA XA', 'COM XA XIEU', 'COM NEM NUONG'],
            'Bánh mỳ' => ['BANH MI HEO QUAY', 'BANH MI GA XA', 'BANH MI SIEU MAI', 'BANH MI XA XIU', 'BANH MI CHAY', 'BANH MI NEM NUONG', 'BANH MI BO KHO', 'BANH MI CHA LUA'],
            'Bún phở' => ['PHO BO DAC BIET', 'PHO GA', 'BUN BO HUE', 'BUN CHA CA', 'BUN RIEU CUA', 'MI QUANG', 'PHO TAI NAM', 'BUN THIT NUONG'],
        ];

        $dishName = $this->faker->randomElement($names[$category]);

        $nameToImage = [
            'PHO BO DAC BIET' => 'pho_bo.png',
            'PHO TAI NAM' => 'pho_bo.png',
            'BUN BO HUE' => 'bun_bo_hue.png',
            'BANH MI HEO QUAY' => 'banh_mi_heo_quay.png',
            'COM SIEU MAI' => 'com_sieu_mai.png',
            'PHO GA' => 'bun_pho.png',
        ];

        return [
            'name' => $dishName,
            'description' => 'Bánh mì kẹp thịt heo Việt Nam',
            'price' => 69000.00,
            'image' => $nameToImage[$dishName] ?? $images[$category],
            'category' => $category,
            'ingredients' => implode("\n", [
                'xiên thịt lợn',
                'ướp dưa chua, cà rốt / củ cải',
                'ớt đỏ',
                'Hành đỏ',
                'ngò / rau mùi',
                'ớt mayonnaise'
            ]),
        ];
    }
}
