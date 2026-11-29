<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Flight[] $flights */
/** @var \App\Models\Airport[] $airports */
/** @var \App\Models\Airline[] $airlines */
/** @var array<string, \App\Models\Airport> $airportMap */
/** @var array<string, \App\Models\Airline> $airlineMap */
$e = static fn($value) => htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
$years = array_unique(array_map(static fn($flight) => substr((string)$flight->flight_date, 0, 4), $flights));
rsort($years);
$allDistance = array_sum(array_map(static fn($flight) => (int)($flight->distance_km ?? 0), $flights));
$allPrice = array_sum(array_map(static fn($flight) => (float)($flight->ticket_price ?? 0), $flights));
?>
<section class="page-heading" aria-labelledby="page-title">
    <div><h1 id="page-title">Môj denník letov</h1><p>Prehľad a správa absolvovaných letov</p></div>
    <a class="button button-primary" href="#formular-pridania">＋ Pridať let</a>
</section>

<section class="section panel flight-tools" aria-label="Filtrovanie a triedenie letov">
    <div class="table-heading">
        <h2>Vyhľadávanie a filtre</h2>
        <button class="button button-secondary" type="reset" form="flight-filters">Vymazať filtre</button>
    </div>
    <form id="flight-filters" class="filters flight-filter-grid">
        <div class="field"><label for="flight-search">Vyhľadať let</label><input id="flight-search" type="search" data-filter="search" placeholder="Číslo letu, trasa, letisko alebo spoločnosť"></div>
        <div class="field"><label for="filter-airport">Letisko</label><select id="filter-airport" data-filter="airport"><option value="">Všetky letiská</option><?php foreach ($airports as $airport): ?><option value="<?= $e($airport->id) ?>"><?= $e($airport->iata_code . ' - ' . $airport->city) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="filter-airline">Letecká spoločnosť</label><select id="filter-airline" data-filter="airline"><option value="">Všetky spoločnosti</option><?php foreach ($airlines as $airline): ?><option value="<?= $e($airline->id) ?>"><?= $e($airline->name) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="filter-year">Rok</label><select id="filter-year" data-filter="year"><option value="">Všetky roky</option><?php foreach ($years as $year): ?><option value="<?= $e($year) ?>"><?= $e($year) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="filter-payment">Spôsob úhrady</label><select id="filter-payment" data-filter="payment"><option value="">Všetky spôsoby</option><option value="Peniaze">Peniaze</option><option value="Míle">Míle</option><option value="Kombinácia">Kombinácia</option><option value="Nezadané">Nezadané</option></select></div>
    </form>
    <p class="flight-filter-status" data-filter-status aria-live="polite">Zobrazených <?= count($flights) ?> z <?= count($flights) ?> letov.</p>
</section>

<section class="section stats-grid flight-summary" aria-label="Súhrn zobrazených letov" data-flight-summary>
    <article class="stat-card"><p class="stat-label">Zobrazené lety</p><p class="stat-value" data-summary-count><?= count($flights) ?></p></article>
    <article class="stat-card"><p class="stat-label">Nalietaná vzdialenosť</p><p class="stat-value"><span data-summary-distance><?= number_format($allDistance, 0, ',', ' ') ?></span> km</p></article>
    <article class="stat-card"><p class="stat-label">Cena leteniek</p><p class="stat-value"><span data-summary-price><?= number_format($allPrice, 2, ',', ' ') ?></span> €</p></article>
</section>

<section class="section panel table-panel" aria-labelledby="flight-list-title" data-flight-table>
    <div class="table-heading"><h2 id="flight-list-title">Zoznam letov</h2></div>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th data-sort-column="date" aria-sort="descending"><button class="sort-button" type="button" data-sort="date">Dátum <span aria-hidden="true">↓</span></button></th>
                <th data-sort-column="number" aria-sort="none"><button class="sort-button" type="button" data-sort="number">Číslo letu <span aria-hidden="true">↕</span></button></th>
                <th data-sort-column="route" aria-sort="none"><button class="sort-button" type="button" data-sort="route">Trasa <span aria-hidden="true">↕</span></button></th>
                <th data-sort-column="airline" aria-sort="none"><button class="sort-button" type="button" data-sort="airline">Letecká spoločnosť <span aria-hidden="true">↕</span></button></th>
                <th data-sort-column="distance" aria-sort="none"><button class="sort-button" type="button" data-sort="distance">Vzdialenosť <span aria-hidden="true">↕</span></button></th>
                <th data-sort-column="price" aria-sort="none"><button class="sort-button" type="button" data-sort="price">Cena <span aria-hidden="true">↕</span></button></th>
                <th data-sort-column="payment" aria-sort="none"><button class="sort-button" type="button" data-sort="payment">Úhrada <span aria-hidden="true">↕</span></button></th>
                <th>Akcie</th>
            </tr></thead>
            <tbody>
            <?php foreach ($flights as $flight): ?>
                <?php $departure = $airportMap[(string)$flight->departure_airport_id] ?? null; $arrival = $airportMap[(string)$flight->arrival_airport_id] ?? null; $airline = $airlineMap[(string)$flight->airline_id] ?? null; $route = ($departure?->iata_code ?? '') . ' ' . ($departure?->city ?? '') . ' ' . ($arrival?->iata_code ?? '') . ' ' . ($arrival?->city ?? ''); $airlineName = $airline?->name ?? ''; $payment = $flight->payment_method ?: 'Nezadané'; ?>
                <tr data-flight-row data-id="<?= $e($flight->id) ?>" data-date="<?= $e($flight->flight_date) ?>" data-number="<?= $e($flight->flight_number) ?>" data-route="<?= $e($route) ?>" data-departure-id="<?= $e($flight->departure_airport_id) ?>" data-arrival-id="<?= $e($flight->arrival_airport_id) ?>" data-airline-id="<?= $e($flight->airline_id) ?>" data-airline="<?= $e($airlineName) ?>" data-payment="<?= $e($payment) ?>" data-distance="<?= $e($flight->distance_km ?? 0) ?>" data-price="<?= $e($flight->ticket_price ?? 0) ?>" data-search="<?= $e($flight->flight_number . ' ' . $route . ' ' . $airlineName . ' ' . $payment) ?>">
                    <td data-label="Dátum"><?= $e($flight->flight_date) ?></td>
                    <td data-label="Číslo letu"><?= $e($flight->flight_number) ?></td>
                    <td data-label="Trasa"><span class="route"><?= $departure ? $e($departure->iata_code) : '—' ?> → <?= $arrival ? $e($arrival->iata_code) : '—' ?></span></td>
                    <td data-label="Letecká spoločnosť" class="airline"><?= $airline ? $e($airline->name) : '—' ?></td>
                    <td data-label="Vzdialenosť"><?= $flight->distance_km !== null && $flight->distance_km !== '' ? $e($flight->distance_km) . ' km' : '—' ?></td>
                    <td data-label="Cena"><?= $flight->ticket_price !== null && $flight->ticket_price !== '' ? $e(number_format((float)$flight->ticket_price, 2, ',', ' ')) . ' €' : '—' ?></td>
                    <td data-label="Úhrada"><?= $e($payment) ?></td>
                    <td data-label="Akcie"><div class="actions">
                        <a class="button button-secondary action-button" href="<?= $link->url('home.editFlight', ['id' => $flight->id]) ?>">Upraviť</a>
                        <form method="post" action="<?= $link->url('home.deleteFlight') ?>" onsubmit="return confirm('Naozaj chcete vymazať tento let?')">
                            <input type="hidden" name="id" value="<?= $e($flight->id) ?>"><button class="button-secondary action-button" type="submit">Zmazať</button>
                        </form>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            <?php if ($flights): ?><tr data-empty-state hidden><td colspan="8">Žiadny let nezodpovedá zvoleným filtrom.</td></tr><?php endif; ?>
            <?php if (!$flights): ?><tr><td colspan="8">Zatiaľ nemáte uložený žiadny let. Pridajte prvý záznam nižšie.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section id="formular-pridania" class="section panel" aria-labelledby="add-flight-title">
    <h2 id="add-flight-title" class="section-title">Pridať let</h2>
    <?php $flight = new \App\Models\Flight(); $formAction = $link->url('home.createFlight'); $submitLabel = 'Uložiť let'; include __DIR__ . '/flight_fields.view.php'; ?>
</section>
