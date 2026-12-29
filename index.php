<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
$user = require_auth();
$role = (string) ($user['role'] ?? 'member');
$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$history = [];
$activity = [];
$checkinCount = 0;
$memberCount = 0;
$staffCount = 0;
$totalBmiCount = 0;
$latest = null;
$latestGlobal = null;
$databaseReady = true;

try {
    $connection = db();
    $query = $connection->prepare('SELECT id, height_cm, weight_kg, bmi_value, created_at FROM bmi_records WHERE user_id = :user_id ORDER BY created_at DESC, id DESC LIMIT 8');
    $query->execute(['user_id' => $user['id']]);
    $history = $query->fetchAll();
    $latest = $history[0] ?? null;
    $countQuery = $connection->prepare('SELECT COUNT(*) FROM bmi_records WHERE user_id = :user_id');
    $countQuery->execute(['user_id' => $user['id']]);
    $checkinCount = (int) $countQuery->fetchColumn();
    $memberCount = (int) $connection->query("SELECT COUNT(*) FROM users WHERE role = 'member'")->fetchColumn();
    $staffCount = (int) $connection->query("SELECT COUNT(*) FROM users WHERE role = 'staff'")->fetchColumn();
    $totalBmiCount = (int) $connection->query('SELECT COUNT(*) FROM bmi_records')->fetchColumn();
    $latestGlobal = $connection->query('SELECT u.name, b.bmi_value, b.created_at FROM bmi_records b INNER JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC, b.id DESC LIMIT 1')->fetch() ?: null;

    if ($role === 'member') {
        foreach (array_slice($history, 0, 4) as $record) {
            $activity[] = [
                'title' => 'BMI check-in recorded',
                'detail' => 'BMI ' . number_format((float) $record['bmi_value'], 1),
                'date' => date('M j, g:i A', strtotime((string) $record['created_at'])),
            ];
        }
    } else {
        $recentQuery = $connection->query('SELECT u.name, b.bmi_value, b.created_at FROM bmi_records b INNER JOIN users u ON u.id = b.user_id ORDER BY b.created_at DESC, b.id DESC LIMIT 4');
        foreach ($recentQuery->fetchAll() as $record) {
            $activity[] = [
                'title' => 'Member BMI check-in recorded',
                'detail' => (string) $record['name'] . ' - BMI ' . number_format((float) $record['bmi_value'], 1),
                'date' => date('M j, g:i A', strtotime((string) $record['created_at'])),
            ];
        }
    }
} catch (Throwable $exception) {
    $databaseReady = false;
}

$bmiValue = $latest !== null ? (float) $latest['bmi_value'] : null;
$latestGlobalDate = $latestGlobal !== null ? date('M j', strtotime((string) $latestGlobal['created_at'])) : '--';
$firstName = explode(' ', trim((string) $user['name']))[0] ?: 'Member';
$welcomeName = $role === 'admin' ? 'Admin' : ($role === 'staff' ? 'Staff' : $firstName);
$welcomeSubtitle = $role === 'member' ? 'Here is your fitness overview.' : 'Here is your gym management overview.';

if ($role === 'admin') {
    $stats = [
        ['Total Members', (string) $memberCount, 'Registered member accounts'],
        ['Active Members', (string) $memberCount, 'Current member accounts'],
        ['Total Staff', (string) $staffCount, 'Registered staff accounts'],
        ['BMI Check-ins', (string) $totalBmiCount, 'Saved member readings'],
    ];
} elseif ($role === 'staff') {
    $stats = [
        ['Members', (string) $memberCount, 'Registered member accounts'],
        ['Check-ins', (string) $totalBmiCount, 'Saved BMI readings'],
        ['Staff Accounts', (string) $staffCount, 'Gym team members'],
        ['Latest Check-in', $latestGlobalDate, 'Most recent BMI reading'],
    ];
} else {
    $stats = [
        ['Latest BMI', $bmiValue !== null ? number_format($bmiValue, 1) : '--', $bmiValue !== null ? bmi_category($bmiValue) : 'Add a reading to start'],
        ['Last Weight', $latest !== null ? number_format((float) $latest['weight_kg'], 1) . ' kg' : '--', 'From your latest check-in'],
        ['Check-ins', (string) $checkinCount, 'Total measurements saved'],
        ['Last Check-in', $latest !== null ? date('M j', strtotime((string) $latest['created_at'])) : '--', 'Most recent BMI reading'],
    ];
}

$quickLinks = $role === 'member'
    ? [['My Profile', 'profile'], ['My Attendance', 'my-attendance'], ['My Payments', 'my-payments'], ['Shop', 'shop']]
    : [['Members', 'members'], ['Attendance', 'attendance'], ['Payments', 'payments'], ['Shop', 'shop']];
$markerPosition = $bmiValue === null ? 50 : max(3, min(97, (($bmiValue - 14) / 26) * 100));
require __DIR__ . '/includes/header.php';
?>
<section class="page-heading">
    <div>
        <h1>Welcome, <?= escape($welcomeName) ?>!</h1>
        <p><?= escape($welcomeSubtitle) ?></p>
    </div>
    <a class="button button-primary button-heading" href="#bmi-reader">Check BMI</a>
</section>

<?php if (!$databaseReady): ?>
    <div class="flash flash-error" role="alert">Could not connect to the database. Check your settings and import schema.sql in phpMyAdmin.</div>
<?php endif; ?>

<section class="stat-grid dashboard-stats" aria-label="Dashboard summary">
    <?php foreach ($stats as $stat): ?>
        <article class="stat-card">
            <div class="stat-label"><?= escape($stat[0]) ?></div>
            <div class="stat-number dashboard-stat-value"><?= escape($stat[1]) ?></div>
            <div class="stat-foot"><?= escape($stat[2]) ?></div>
        </article>
    <?php endforeach; ?>
</section>

<section class="overview-grid">
    <article class="panel overview-activity">
        <h2>Overview</h2>
        <h3>Recent Activity</h3>
        <?php if ($activity === []): ?>
            <div class="activity-empty">No recent activity yet. Your saved updates will appear here.</div>
        <?php else: ?>
            <ul class="activity-list">
                <?php foreach ($activity as $item): ?>
                    <li><span class="activity-check" aria-hidden="true">&#10003;</span><span class="activity-copy"><strong><?= escape($item['title']) ?></strong><small><?= escape($item['detail']) ?></small></span><time><?= escape($item['date']) ?></time></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </article>
    <article class="panel quick-links-panel">
        <h2>Quick Links</h2>
        <div class="quick-links-list">
            <?php foreach ($quickLinks as [$label, $target]): ?>
                <a href="portal.php?view=<?= escape($target) ?>"><span><?= escape($label) ?></span><b aria-hidden="true">&rsaquo;</b></a>
            <?php endforeach; ?>
        </div>
    </article>
</section>

<section class="content-grid dashboard-tools">
    <article class="panel bmi-panel" id="bmi-reader">
        <div class="panel-heading">
            <div><div class="eyebrow">BODY METRICS</div><h2>BMI Reader</h2></div>
            <span class="panel-symbol" aria-hidden="true">BMI</span>
        </div>
        <p class="panel-copy">Enter your height and weight to calculate and save a BMI check-in.</p>
        <form class="bmi-form" action="bmi/save.php" method="post" id="bmi-form">
            <input type="hidden" name="csrf_token" value="<?= escape(csrf_token()) ?>">
            <div class="input-row">
                <label class="field-label" for="height-cm">Height (cm)
                    <div class="input-wrap"><input id="height-cm" name="height_cm" type="number" min="80" max="250" step="0.1" placeholder="170" required value="<?= $latest !== null ? escape((string) $latest['height_cm']) : '' ?>"></div>
                </label>
                <label class="field-label" for="weight-kg">Weight (kg)
                    <div class="input-wrap"><input id="weight-kg" name="weight_kg" type="number" min="25" max="400" step="0.1" placeholder="68" required value="<?= $latest !== null ? escape((string) $latest['weight_kg']) : '' ?>"></div>
                </label>
            </div>
            <div class="bmi-result" id="bmi-result" aria-live="polite">
                <div class="result-copy"><span class="result-label">YOUR BMI ESTIMATE</span><strong id="bmi-number"><?= $bmiValue !== null ? number_format($bmiValue, 1) : '--' ?></strong><span class="result-category" id="bmi-category"><?= $bmiValue !== null ? escape(bmi_category($bmiValue)) : 'Enter your measurements' ?></span></div>
                <div class="bmi-scale" aria-label="BMI category scale"><div class="scale-track"><span class="scale-marker" id="scale-marker" style="left: <?= number_format($markerPosition, 1, '.', '') ?>%"></span></div><div class="scale-labels"><span>Low</span><span>Healthy</span><span>High</span></div></div>
            </div>
            <button class="button button-primary button-full" type="submit">Save BMI Reading</button>
        </form>
        <p class="fine-print">Adult reference only. BMI is a screening estimate, not a diagnosis; interpretation for people under 20 is age- and sex-specific.</p>
    </article>
    <article class="panel guide-panel">
        <div class="guide-art" aria-hidden="true"><div class="guide-ring guide-ring-one"></div><div class="guide-ring guide-ring-two"></div><div class="guide-center">G<span>.</span></div><span class="guide-spark guide-spark-one">*</span><span class="guide-spark guide-spark-two">+</span></div>
        <div class="eyebrow">YOUR FITNESS JOURNEY</div>
        <h2>Progress you can track.</h2>
        <p>Keep your measurements together and review each saved check-in as you go.</p>
        <a class="text-link" href="portal.php?view=progress">View Fitness Progress <span aria-hidden="true">&rarr;</span></a>
    </article>
</section>

<section class="panel history-panel" id="history">
    <div class="panel-heading history-heading"><div><div class="eyebrow">YOUR SAVED CHECK-INS</div><h2>Fitness Progress</h2></div><span class="history-count"><?= count($history) ?> recent</span></div>
    <?php if ($history === []): ?>
        <div class="empty-state"><span class="empty-icon" aria-hidden="true">R</span><div><strong>No BMI readings yet</strong><p>Your saved measurements will appear here.</p></div><a href="#bmi-reader">Add your first reading</a></div>
    <?php else: ?>
        <div class="table-wrap"><table class="history-table"><thead><tr><th>DATE</th><th>HEIGHT</th><th>WEIGHT</th><th>BMI</th><th>RANGE</th></tr></thead><tbody>
        <?php foreach ($history as $record): $recordBmi = (float) $record['bmi_value']; ?>
            <tr><td><?= escape(date('M j, Y g:i A', strtotime((string) $record['created_at']))) ?></td><td><?= number_format((float) $record['height_cm'], 1) ?> cm</td><td><?= number_format((float) $record['weight_kg'], 1) ?> kg</td><td><strong><?= number_format($recordBmi, 1) ?></strong></td><td><span class="range-pill"><?= escape(bmi_category($recordBmi)) ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
