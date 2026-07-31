<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Seed the catalogue cars listed in results.txt.
     */
    public function run(): void
    {
        foreach ($this->cars() as $car) {
            $ratings = [
                $car['comfort'],
                $car['interior_design'],
                $car['performance'],
                $car['value_for_money'],
                $car['exterior_styling'],
                $car['reliability'],
            ];

            $record = Car::firstOrNew(
                [
                    'make' => $car['make'],
                    'model' => $car['model'],
                    'year' => $car['year'],
                ]
            );

            $record->forceFill(
                [
                    ...collect($car)->except('type')->all(),
                    'overview' => $this->overview($car),
                    'global' => round(array_sum($ratings) / count($ratings), 2),
                ]
            );
            $record->save();
        }
    }

    /** @return array<int, array<string, int|string>> */
    private function cars(): array
    {
        return [
            $this->car('BMW', '3 Series', 2023, 'executive saloon', 4, 5, 5, 3, 5, 4),
            $this->car('BMW', 'X1', 2023, 'premium compact SUV', 4, 4, 4, 3, 4, 4),
            $this->car('BMW', 'X3', 2023, 'premium family SUV', 4, 4, 4, 3, 4, 4),
            $this->car('Citroen', 'Berlingo', 2020, 'practical leisure vehicle', 4, 3, 2, 5, 3, 4),
            $this->car('Citroen', 'Berlingo', 2024, 'practical leisure vehicle', 4, 4, 2, 5, 3, 4),
            $this->car('Citroen', 'C3', 2023, 'comfortable city hatchback', 4, 3, 2, 4, 4, 4),
            $this->car('Dacia', 'Duster', 2023, 'value-focused compact SUV', 3, 3, 3, 5, 4, 4),
            $this->car('Dacia', 'Logan', 2021, 'straightforward family saloon', 3, 2, 2, 5, 2, 4),
            $this->car('Dacia', 'Sandero', 2021, 'value-focused supermini', 3, 2, 2, 5, 3, 4),
            $this->car('Fiat', 'Fiorino', 2023, 'compact urban van', 3, 2, 2, 4, 2, 3),
            $this->car('Fiat', 'Tipo', 2024, 'practical compact family car', 3, 3, 3, 4, 3, 3),
            $this->car('Ford', 'Fiesta', 2022, 'agile supermini', 3, 3, 4, 4, 4, 4),
            $this->car('Ford', 'Focus', 2023, 'well-rounded family hatchback', 4, 4, 4, 4, 4, 4),
            $this->car('Ford', 'Kuga', 2023, 'versatile family SUV', 4, 4, 4, 4, 4, 4),
            $this->car('Hyundai', 'Accent', 2021, 'sensible compact saloon', 3, 3, 2, 4, 3, 4),
            $this->car('Hyundai', 'i20', 2022, 'modern supermini', 3, 4, 3, 4, 4, 4),
            $this->car('Hyundai', 'Tucson', 2023, 'comfortable family SUV', 4, 5, 4, 4, 5, 4),
            $this->car('Kia', 'Ceed', 2022, 'practical family hatchback', 4, 4, 3, 4, 4, 4),
            $this->car('Kia', 'Picanto', 2022, 'compact city car', 3, 3, 2, 5, 3, 4),
            $this->car('Kia', 'Sportage', 2023, 'stylish family SUV', 4, 5, 4, 4, 5, 4),
            $this->car('Land Rover', 'Defender', 2023, 'premium off-road SUV', 4, 4, 4, 2, 5, 3),
            $this->car('Land Rover', 'Discovery Sport', 2020, 'versatile premium SUV', 4, 4, 3, 2, 4, 3),
            $this->car('Mercedes Benz', 'A Class', 2022, 'premium compact hatchback', 4, 5, 4, 3, 5, 4),
            $this->car('Mercedes Benz', 'C Class', 2023, 'premium executive saloon', 5, 5, 4, 3, 5, 4),
            $this->car('Mercedes Benz', 'GLE', 2024, 'luxury large SUV', 5, 5, 4, 2, 5, 4),
            $this->car('Nissan', 'Qashqai', 2023, 'family-friendly compact SUV', 4, 4, 3, 4, 4, 4),
            $this->car('Nissan', 'X Trail', 2023, 'spacious family SUV', 4, 4, 3, 4, 4, 4),
            $this->car('Opel', 'Astra', 2022, 'refined family hatchback', 4, 4, 3, 4, 4, 4),
            $this->car('Opel', 'Corsa', 2024, 'smart supermini', 3, 4, 3, 4, 4, 4),
            $this->car('Peugeot', '2008', 2022, 'stylish compact SUV', 4, 5, 3, 4, 5, 4),
            $this->car('Peugeot', '208', 2023, 'stylish supermini', 3, 5, 3, 4, 5, 4),
            $this->car('Peugeot', '3008', 2023, 'upmarket family SUV', 4, 5, 3, 3, 5, 4),
            $this->car('Range Rover', 'Range Rovre Evoque', 2023, 'fashion-led premium compact SUV', 4, 5, 3, 2, 5, 3),
            $this->car('Range Rover', 'Range Rovre Velar', 2023, 'design-led premium SUV', 4, 5, 4, 2, 5, 3),
            $this->car('Renault', 'Captur', 2023, 'adaptable compact SUV', 4, 4, 3, 4, 4, 4),
            $this->car('Renault', 'Clio', 2022, 'polished supermini', 3, 4, 3, 4, 4, 4),
            $this->car('Renault', 'Megane', 2021, 'comfortable family hatchback', 4, 4, 3, 4, 4, 3),
            $this->car('Toyota', 'Corolla', 2023, 'efficient family hatchback', 4, 4, 3, 4, 4, 5),
            $this->car('Toyota', 'HiLux', 2023, 'hard-working pickup truck', 3, 3, 4, 3, 4, 5),
            $this->car('Toyota', 'Yaris', 2022, 'dependable city hatchback', 3, 4, 3, 4, 4, 5),
            $this->car('Volkswagen', 'Golf', 2023, 'mature family hatchback', 4, 4, 4, 3, 4, 4),
            $this->car('Volkswagen', 'Polo', 2022, 'solid supermini', 3, 4, 3, 4, 4, 4),
            $this->car('Volkswagen', 'Tiguan', 2023, 'practical family SUV', 4, 4, 3, 3, 4, 4),
        ];
    }

    /** @return array<string, int|string> */
    private function car(string $make, string $model, int $year, string $type, int $comfort, int $interiorDesign, int $performance, int $valueForMoney, int $exteriorStyling, int $reliability): array
    {
        return compact('make', 'model', 'year', 'type', 'comfort') + [
            'interior_design' => $interiorDesign,
            'performance' => $performance,
            'value_for_money' => $valueForMoney,
            'exterior_styling' => $exteriorStyling,
            'reliability' => $reliability,
        ];
    }

    /** @param array<string, int|string> $car */
    private function overview(array $car): string
    {
        $name = "{$car['make']} {$car['model']} {$car['year']}";

        return "The {$name} is a {$car['type']} aimed at drivers who want a balanced everyday vehicle. "
            . "It combines a usable cabin with a character that suits commuting, family journeys, and regular city or motorway use. "
            . "Its ratings reflect the overall ownership experience, considering passenger comfort, cabin presentation, driving response, running-value appeal, visual presence, and expected dependability. "
            . "It is a sensible option for buyers who should compare trim level, condition, and local pricing before choosing the version that best fits their needs.";
    }
}
