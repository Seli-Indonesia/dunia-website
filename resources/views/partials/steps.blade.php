<div class="hflow-wrap">
  <ol class="hflow" aria-label="Alur pengerjaan website 5 langkah">
    @foreach(config('dunia.steps') as $i => $s)
    <li class="hf-step">
      <div class="hf-node" aria-hidden="true"><span>{{ $i + 1 }}</span></div>
      <div class="hf-card">
        <div class="hf-body">
          <h3>{{ $s['title'] }}</h3>
          <p>{{ $s['desc'] }}</p>
        </div>
        <div class="hf-io">
          <div class="hf-tag hf-from"><small>Dari Anda</small><span>{{ $s['from'] }}</span></div>
          <div class="hf-tag hf-get"><small>Yang Anda Dapat</small><span>{{ $s['deliver'] }}</span></div>
        </div>
      </div>
    </li>
    @endforeach
  </ol>
</div>
