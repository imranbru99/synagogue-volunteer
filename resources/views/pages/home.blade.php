@extends('layouts.app')

@section('title', 'Chesedrota')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Judaism</p>
        <h1>Chesedrota</h1>
        <p>Chesedrota assigns a volunteer to kiddush, greeting, or a shiva meal, with the date and the shul.</p>
        <p>Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Rota</a></div>
        <ul><li><strong>Volunteer</strong> — recorded on each rota row.</li><li><strong>Date</strong> — recorded on each rota row.</li><li><strong>Duty</strong> — recorded on each rota row.</li><li><strong>Shul</strong> — recorded on each rota row.</li><li><strong>Confirmed</strong> — recorded on each rota row.</li><li><strong>Hours</strong> — recorded on each rota row.</li><li><strong>Note</strong> — recorded on each rota row.</li></ul>
    </div>
</section>
@endsection
