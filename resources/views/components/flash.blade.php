@if (session('status'))
<div class="mb-8 rounded-2xl bg-accent px-6 py-4 font-semibold text-ink">
    {{ session('status') }}
</div>
@endif