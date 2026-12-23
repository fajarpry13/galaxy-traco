<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    private array $locales = ['en', 'id', 'zh'];

    public function run(): void
    {
        foreach ($this->services() as $data) {
            $name = [];
            $description = [];

            foreach ($this->locales as $locale) {
                $name[$locale] = __($data['name'], [], $locale);
                $description[$locale] = __($data['description'], [], $locale);

                if ($name[$locale] === $data['name'] || $description[$locale] === $data['description']) {
                    $this->command?->warn("Terjemahan '{$locale}' belum ada untuk {$data['name']} / {$data['description']}");
                }
            }

            $service = Service::withTrashed()->where('name->en', $name['en'])->first() ?? new Service;

            $service->fill([
                'name' => $name,
                'description' => $description,
            ]);

            $service->deleted_at = null;
            $service->save();
        }
    }

    private function services(): array
    {
        return [
            ['name' => 'messages.sea_freight', 'description' => 'messages.desc_sf'],
            ['name' => 'messages.air_freight', 'description' => 'messages.desc_af'],
            ['name' => 'messages.import_custom_clearance', 'description' => 'messages.desc_icc'],
            ['name' => 'messages.dtd_service', 'description' => 'messages.desc_dtd_service'],
            ['name' => 'messages.warehouse', 'description' => 'messages.desc_warehouse'],
            ['name' => 'messages.lcl-fcl', 'description' => 'messages.desc_lcl-fcl'],
        ];
    }
}