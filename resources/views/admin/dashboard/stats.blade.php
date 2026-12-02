<section class="stats-grid">
    @foreach ($dash['stats'] as $stat)
        <x-stat-card
            :label="$stat['label']"
            :value="$stat['value']"
            :meta="$stat['meta']"
            :icon="$stat['icon']"
            :tone="$stat['tone']"
            :action="$stat['action']"
            :route="$stat['route']"
            :trend="$stat['trend']"
            :trend-tone="$stat['trendTone']"
            :sample="$stat['sample']"
        />
    @endforeach
</section>
