<?php

namespace App\Livewire\Componentes\Publica;

use App\Models\Resena;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Mary\Traits\Toast;

class NosotrosComponent extends Component
{
    public $resenas = [
        [
            'id' => 1,
            'estrellas' => 5,
            'fecha' => '2023-05-15',
            'descripcion' => 'Excelente lugar, muy limpio y cómodo. Altamente recomendado. La ubicación es perfecta para quienes desean estar cerca del centro de la ciudad. El personal fue muy atento y servicial durante toda nuestra estancia.',
            'autor' => [
                'avatar' => 'https://ui-avatars.com/api/?name=Andrea+Lopez&background=0D8ABC&color=fff',
                'nombre' => 'Andrea López Pumarejo',
                'ciudad' => 'Cali',
            ],
        ],
    ];

    public function mount()
    {
        $this->resenas = $this->allResenas()->take(6);
    }

    #[Layout('components.layouts.publica')]
    public function render()
    {
        return view('livewire.componentes.publica.nosotros-component');
    }

    public function allResenas()
    {
        return Resena::all();
    }
}
