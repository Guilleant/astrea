<?php

namespace App\Livewire\Componentes\Publica;

use App\Services\inmuebleServices;
use Hashids\Hashids;
use Livewire\Attributes\Layout;
use Livewire\Component;

class HabitacionComponent extends Component
{
    public $habitacion = [];
    public $cantidadResenas = 12;

    public function mount($id)
    {
        $id = $this->decodificarId($id);
        $habitacionSeleccionada = $this->allHabitaciones()->firstWhere('id', $id);
        $this->habitacion = $habitacionSeleccionada;
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.habitacion-component', ['habitacion' => $this->habitacion]);
    }

    public function allHabitaciones()
    {
        return inmuebleServices::all();
        /*  return collect([
            [
                'id' => 1,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion1.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 1500000,
                'ciudad' => 'Medellin',
                'resenas' => [
                    [
                        'id' => 1,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Excelente lugar, muy limpio y cómodo. Altamente recomendado. La ubicación es perfecta para quienes desean estar cerca del centro de la ciudad. El personal fue muy atento y servicial durante toda nuestra estancia.',
                        'autor' => [
                            'nombre' => 'María Luisa González',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 2,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Buena habitación, el lugar estaba limpio y era bastante cómodo. La cama era muy confortable y el baño estaba bien equipado.',
                        'autor' => [
                            'nombre' => 'Jhon Jaider Sanchez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 4,
                        'estrellas' => 3,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'El lugar estaba bien, pero había un poquito ruido por la noche. La habitación era cómoda y estaba bien decorada. Aparte de eso, el personal fue amable y las instalaciones estaban limpias.',
                        'autor' => [
                            'nombre' => 'Carlos Ramiro Valdez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
            [
                'id' => 2,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion2.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 3600000,
                'ciudad' => 'Bogota',
                'resenas' => [
                    [
                        'id' => 4,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La habitación era perfecta para mi estancia. Personal muy amable. Las instalaciones están bien mantenidas y la habitación tenía todas las comodidades necesarias para una estancia confortable.',
                        'autor' => [
                            'nombre' => 'Jose Gregorio Martinez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 5,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Muy buen lugar, pero el aire acondicionado no enfriaba mucho.',
                        'autor' => [
                            'nombre' => 'Luis Antonio Perez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 6,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La ubicación es buena, bonita cocina y personal muy amable, lo unico negativo es que el baño necesitaba más limpieza.',
                        'autor' => [
                            'nombre' => 'Jorge Andres Serpa',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
            [
                'id' => 3,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion3.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 2700000,
                'ciudad' => 'Cali',
                'resenas' => [
                    [
                        'id' => 7,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Un lugar muy acogedor, volvería sin dudarlo. El personal fue muy atento y los espacios cercanos estaban muy bien.',
                        'autor' => [
                            'nombre' => 'Camilo Mago Pardo',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 8,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Todo estaba bien, pero me hubiera gustado una mejor vista.',
                        'autor' => [
                            'nombre' => 'Carolina Andrea Lopez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 9,
                        'estrellas' => 3,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La habitación era cómoda, pero había poco espacio para moverse.',
                        'autor' => [
                            'nombre' => 'María Luisa González',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
            [
                'id' => 4,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion4.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 1800000,
                'ciudad' => 'Barranquilla',
                'resenas' => [
                    [
                        'id' => 10,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Excelente lugar, muy limpio y cómodo. Altamente recomendado. La ubicación es perfecta para quienes desean estar cerca del centro de la ciudad. El personal fue muy atento y servicial durante toda nuestra estancia.',
                        'autor' => [
                            'nombre' => 'María Luisa González',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 11,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Buena habitación, el lugar estaba limpio y era bastante cómodo. La cama era muy confortable y el baño estaba bien equipado.',
                        'autor' => [
                            'nombre' => 'Jhon Jaider Sanchez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 12,
                        'estrellas' => 3,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'El lugar estaba bien, pero había un poquito ruido por la noche. La habitación era cómoda y estaba bien decorada. Aparte de eso, el personal fue amable y las instalaciones estaban limpias.',
                        'autor' => [
                            'nombre' => 'Carlos Ramiro Valdez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
            [
                'id' => 5,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion5.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 2100000,
                'ciudad' => 'Medellin',
                'resenas' => [
                    [
                        'id' => 13,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La habitación era perfecta para mi estancia. Personal muy amable. Las instalaciones están bien mantenidas y la habitación tenía todas las comodidades necesarias para una estancia confortable.',
                        'autor' => [
                            'nombre' => 'Jose Gregorio Martinez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 14,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Muy buen lugar, pero el aire acondicionado no enfriaba mucho.',
                        'autor' => [
                            'nombre' => 'Luis Antonio Perez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 15,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La ubicación es buena, bonita cocina y personal muy amable, lo unico negativo es que el baño necesitaba más limpieza.',
                        'autor' => [
                            'nombre' => 'Jorge Andres Serpa',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
            [
                'id' => 6,
                'descripcion' => 'Habitación con baño privado, cama doble, closet, escritorio y silla.',
                'galeria' => ['img/habitaciones/habitacion6.avif', 'img/habitaciones/habitacion1-1.avif', 'img/habitaciones/habitacion1-2.avif'],
                'precio' => 2400000,
                'ciudad' => 'Cali',
                'resenas' => [
                    [
                        'id' => 16,
                        'estrellas' => 5,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Un lugar muy acogedor, volvería sin dudarlo. El personal fue muy atento y los espacios cercanos estaban muy bien.',
                        'autor' => [
                            'nombre' => 'Camilo Mago Pardo',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 17,
                        'estrellas' => 4,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'Todo estaba bien, pero me hubiera gustado una mejor vista.',
                        'autor' => [
                            'nombre' => 'Carolina Andrea Lopez',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                    [
                        'id' => 18,
                        'estrellas' => 3,
                        'fecha' => '2023-05-15',
                        'descripcion' => 'La habitación era cómoda, pero había poco espacio para moverse.',
                        'autor' => [
                            'nombre' => 'María Jose González',
                            'ciudad' => 'Bogotá',
                        ],
                    ],
                ],
            ],
        ]); */
    }

    public function decodificarId($encodedId)
    {
        $hashids = $this->getHashids();
        $decodedValues = $hashids->decode($encodedId);

        return !empty($decodedValues) ? $decodedValues[0] : null;
    }

    private function getHashids()
    {
        return new Hashids(env('HASHIDS_SALT'), 8);
    }
}
