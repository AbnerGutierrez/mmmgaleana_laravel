<?php

namespace App\Support;

use App\Models\ChurchProfile;
use App\Models\LandingSection;
use App\Models\Pastor;
use App\Models\ServiceSchedule;

class ChurchContent
{
    public static function definitions(): array
    {
        return [
            'iglesia' => [ChurchProfile::class, 'Información de la iglesia', [
                'name' => ['Nombre', 'text'], 'introduction' => ['Presentación', 'textarea'],
                'address' => ['Dirección', 'text'], 'phone' => ['Teléfono internacional (solo números)', 'tel'], 'email' => ['Correo de contacto', 'email'],
                'maps_url' => ['Enlace de Google Maps', 'url'], 'facebook_url' => ['Facebook', 'url'], 'instagram_url' => ['Instagram', 'url'],
            ]],
            'lema' => [LandingSection::class, 'Lema', [
                'motto' => ['Lema', 'text'], 'title' => ['Título', 'text'], 'body' => ['Contenido', 'textarea'], 'image' => ['Imagen', 'file'], 'image_alt' => ['Descripción de imagen', 'text'],
            ]],
            'secciones' => [LandingSection::class, 'Contenido de la landing y páginas', [
                'title' => ['Título', 'text'], 'body' => ['Contenido', 'textarea'], 'image' => ['Imagen', 'file'], 'image_alt' => ['Descripción de imagen', 'text'], 'sort_order' => ['Orden', 'number'],
            ]],
            'pastores' => [Pastor::class, 'Pastores', [
                'name' => ['Nombre', 'text'], 'description' => ['Descripción', 'textarea'], 'image' => ['Fotografía', 'file'], 'image_alt' => ['Descripción de imagen', 'text'], 'sort_order' => ['Orden', 'number'], 'is_visible' => ['Visible', 'checkbox'],
            ]],
            'horarios' => [ServiceSchedule::class, 'Horarios de servicios', [
                'day' => ['Día', 'day'], 'starts_at' => ['Inicio', 'time'], 'ends_at' => ['Fin', 'time'], 'description' => ['Descripción', 'text'], 'sort_order' => ['Orden', 'number'], 'is_visible' => ['Visible', 'checkbox'],
            ]],
        ];
    }

    public static function get(string $kind): array
    {
        return self::definitions()[$kind];
    }
}
