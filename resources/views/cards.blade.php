<div class="grid g3">
    @forelse ($disasters as $d)
        <div class="card">
            @if ($d->photo)
                <img src="{{ asset('storage/'.$d->photo) }}" alt="{{ $d->name }}" style="width:100%">
            @endif
            <h3>{{ $d->name }}</h3>
            <span class="badge">{{ $d->status }}</span>
            <p class="mut">{{ $d->location }} · {{ $d->event_date->format('d-m-Y') }} · {{ $d->victim_count }} korban</p>
            <p>{{ $d->description }}</p>
        </div>
    @empty
        <p class="mut">Belum ada informasi bencana.</p>
    @endforelse
</div>