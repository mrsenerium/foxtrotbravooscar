<div class="p-4">
    <input
        type="text"
        wire:model.debounce.300ms="query"
        placeholder="Search by ICAO, name, city, or state..."
        class="form-control mb-4"
        name="search"
        id="search"
    >
    <input
        type="submit"
        wire:click="search"
        value="Search"
        class="btn btn-primary mb-4"
    >
    <div class="mb-4">
        <button class="btn btn-secondary" wire:click="resetSearch">Reset</button>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ICAO</th>
                <th>FAA</th>
                <th>Name</th>
                <th>City</th>
                <th>State</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($airports as $airport)
                <tr>
                    <td>{{ $airport->icao_code }}</td>
                    <td>{{ $airport->faa_code }}</td>
                    <td>{{ $airport->name }}</td>
                    <td>{{ $airport->city }}</td>
                    <td>{{ $airport->state }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No airports found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $airports->links() }}
</div>