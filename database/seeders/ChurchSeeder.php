<?php

namespace Database\Seeders;

use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;
use Illuminate\Database\Seeder;

class ChurchSeeder extends Seeder
{
    public function run(): void
    {
        ChurchProfile::firstOrCreate(['id' => 1], [
            'name' => 'Iglesia Cristiana MMM Galeana',
            'introduction' => 'Una comunidad cristiana comprometida con la fe, el servicio y el amor al prójimo. Te esperamos en Galeana, Morelos, para compartir la Palabra de Dios.',
            'motto' => 'Yo y mi casa serviremos a Jehová · Josué 24:15',
            'address' => 'Mariano Matamoros 55, Vicente Guerrero, 62785 San Nicolás Galeana, Morelos.',
            'phone' => '527341243576', 'email' => 'contacto@mmmgaleana.com',
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query=Mariano+Matamoros+55+San+Nicolas+Galeana+Morelos',
        ]);
        foreach ([
            ['portada', 'Un lugar para creer.', 'Una familia para pertenecer.'],
            ['nosotros', 'Una fe que nos une', 'Somos la Iglesia Cristiana Pentecostés del Movimiento Misionero Mundial en Galeana, Morelos. Compartimos el evangelio y acompañamos a las familias con un sólido fundamento bíblico.'],
            ['concilio', 'Nuestro concilio', 'El Movimiento Misionero Mundial nació en 1963 en Puerto Rico, fundado por el pastor Luis M. Ortiz y un grupo de colaboradores para promover la evangelización y la formación cristiana.'],
            ['fundadores', 'Nuestros fundadores', 'El pastor Samuel Cruz y su esposa Laura Cruz fundaron y pastorearon nuestra congregación. Su legado continúa en una comunidad dedicada a compartir la Palabra de Dios.'],
            ['lema', 'La fe comienza en el hogar', 'La familia es la base donde se forma y preserva la fe cristiana. Cuando los hogares se fortalecen, la obra de Dios se afirma y se proyecta hacia el futuro.'],
        ] as $order => [$key, $title, $body]) {
            $section = LandingSection::firstOrNew(['key' => $key]);
            if (! $section->exists) {
                $section->fill(compact('title', 'body') + ['sort_order' => $order])->save();
            }
        }
        Pastor::firstOrCreate(['id' => 1], ['name' => 'Alejandra Altamirano Rios y Roman Gutierrez Sanchez', 'description' => 'Nuestros pastores. Sirviendo a Dios y acompañando a la congregación de Galeana.', 'sort_order' => 0]);
        foreach ([['Martes', '17:00', '18:30'], ['Miércoles', '17:00', '18:30'], ['Jueves', '17:00', '18:30'], ['Domingo', '10:30', '11:30'], ['Domingo', '17:00', '18:30']] as $order => [$day, $start, $end]) {
            ServiceSchedule::firstOrCreate(['id' => $order + 1], ['day' => $day, 'starts_at' => $start.':00', 'ends_at' => $end.':00', 'description' => 'Servicio de culto', 'sort_order' => $order]);
        }
    }
}
