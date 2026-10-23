<div class="filter-btns" id="portfolio-filters">
    <button class="active" data-filter="all">Tous</button>
    @foreach (\App\Models\Achievement::CATEGORIES as $slug => $label)
        <button data-filter="{{ $slug }}">{{ $label }}</button>
    @endforeach
</div>
<div class="row g-4" id="portfolio-grid">
    @foreach ($achievements as $a)
        <div class="col-md-6 col-lg-4 portfolio-col" data-category="{{ $a->category }}">
            <div class="portfolio-item" data-bs-toggle="modal" data-bs-target="#achievementModal"
                 data-title="{{ $a->title }}" data-img="{{ $a->image_url }}" data-client="{{ $a->client }}">
                <img src="{{ $a->image_url }}" alt="{{ $a->title }}" loading="lazy">
                <div class="caption">{{ $a->title }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="modal fade" id="achievementModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title"></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <img class="img-fluid rounded mb-3 w-100" alt="">
                <p class="mb-0"><strong>Maître d'ouvrage :</strong> <span class="client"></span></p>
            </div>
            <div class="modal-footer"><button class="btn btn-td-outline" data-bs-dismiss="modal">Fermer</button></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('#portfolio-filters button').forEach(btn => btn.addEventListener('click', () => {
    document.querySelectorAll('#portfolio-filters button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const f = btn.dataset.filter;
    document.querySelectorAll('.portfolio-col').forEach(c => c.style.display = (f === 'all' || c.dataset.category === f) ? '' : 'none');
}));
const m = document.getElementById('achievementModal');
m.addEventListener('show.bs.modal', e => {
    const d = e.relatedTarget.dataset;
    m.querySelector('.modal-title').textContent = d.title;
    m.querySelector('img').src = d.img;
    m.querySelector('.client').textContent = d.client || '—';
});
</script>
@endpush
