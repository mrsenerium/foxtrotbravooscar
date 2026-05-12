<?php
namespace App\Livewire;

use App\Models\Airport;
use Livewire\Component;
use Livewire\WithPagination;

class AirportSearch extends Component
{
    use WithPagination;

    public string $query = '';

    public function updatingQuery()
    {
        $this->resetPage();
    }

    public function render()
    {
        $airports = Airport::query()
            ->where('icao_code', 'like', "%{$this->query}%")
            ->orWhere('faa_code', 'like', "%{$this->query}%")
            ->orWhere('name', 'like', "%{$this->query}%")
            ->orWhere('city', 'like', "%{$this->query}%")
            ->orWhere('state', 'like', "%{$this->query}%")
            ->orderBy('icao_code')
            ->paginate(10);

        return view('livewire.airport-search', [
            'airports' => $airports,
        ]);
    }

    public function search()
    {
        $this->resetPage();
    }

    public function resetSearch()
    {
        $this->query = '';
        $this->resetPage();
    }
}