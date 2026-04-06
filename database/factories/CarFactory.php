<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $carModels = ['Toyota Camry 2024', 'Honda Civic Type-R', 'Ford Mustang GT', 'Tesla Model 3', 'BMW 3 Series M-Sport', 'Mercedes C300 AMG', 'Porsche 911 Carrera'];
        $carDescriptions = [
            'Mẫu xe cao cấp mang đậm phong cách sang trọng, động cơ êm ái cực kỳ tiết kiệm nhiên liệu.',
            'Dòng xe thể thao hiệu suất cao, thiết kế nội thất hiện đại bao quanh bởi da cao cấp.',
            'Xe điện thông minh của tương lai, được trang bị hàng loạt công nghệ tự lái bậc nhất AI.',
            'Đại diện cho sự tiện nghi và rộng rãi, dòng xe gia đình hoàn hảo để đi du lịch xa cuối tuần.'
        ];

        return [
            'mf_id' => \App\Models\Mf::all()->random()->id,
            'description' => fake()->randomElement($carDescriptions), 
            'model' => fake()->randomElement($carModels),
            'produced_on' => fake()->date('Y-m-d', 'now'), 
            'image' => fake()->randomElement([
                'Capture.PNG', // Tên ảnh đã có sẵn
                'car1.jpg',     // Tên các ảnh bạn sẽ tải về và bỏ vào public/images
                'car2.jpg',
                'car3.jpg',
                'car4.jpg'
            ])
        ];
    }
}
