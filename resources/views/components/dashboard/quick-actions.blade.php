@props(['actions'])

<section>
    <h3 class="h6 fw-semibold text-secondary mb-3">Quick Actions</h3>
    <div class="row g-3">
        @foreach ($actions as $a)
            <div class="col-6 col-md-3">
                <a href="{{ $a['href'] }}"
                   class="btn w-100 h-100 d-flex align-items-center justify-content-center gap-2 py-3 {{ $a['primary'] ? 'btn-primary shadow-sm' : 'btn-light border text-dark' }}">
                    <x-icon :name="$a['icon']" style="width:20px;height:20px;"/>
                    <span class="small fw-semibold">{{ $a['label'] }}</span>
                </a>
            </div>
        @endforeach
    </div>
</section>
