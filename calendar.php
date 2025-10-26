<?php
// calendar.php — Date & Time assignment (wrapped with template.php)

date_default_timezone_set('America/Chicago');

$pageTitle = "Calendar";

$timeImages = [
  'morning'   => 'images/time/morning.jpg',
  'afternoon' => 'images/time/afternoon.jpg',
  'evening'   => 'images/time/evening.jpg',
  'night'     => 'images/time/night.jpg',
];

$seasonImages = [
  'spring' => 'images/season/spring.jpg',
  'summer' => 'images/season/summer.jpg',
  'fall'   => 'images/season/fall.jpg',
  'winter' => 'images/season/winter.jpg',
];

$now = new DateTime();
$dt = clone $now;
$sourceLabel = "Current server time";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sim_datetime']) && $_POST['sim_datetime'] !== '') {
  $candidate = DateTime::createFromFormat('Y-m-d\TH:i', $_POST['sim_datetime']);
  if ($candidate instanceof DateTime) {
    $dt = $candidate;
    $sourceLabel = "Simulated time from form";
  }
}

$friendlyDate = $dt->format("l, F j, Y");
$friendlyTime = $dt->format("g:i A");
$fullLine = "Today is {$friendlyDate}. The time is {$friendlyTime}.";

$hour = (int)$dt->format('G');
if ($hour >= 5 && $hour <= 11) {
  $timeOfDay = 'morning';
  $greeting  = 'Good morning!';
} elseif ($hour >= 12 && $hour <= 16) {
  $timeOfDay = 'afternoon';
  $greeting  = 'Good afternoon!';
} elseif ($hour >= 17 && $hour <= 20) {
  $timeOfDay = 'evening';
  $greeting  = 'Good evening!';
} else {
  $timeOfDay = 'night';
  $greeting  = 'Good night!';
}
$timeImg = $timeImages[$timeOfDay] ?? '';

$mon = (int)$dt->format('n');
if ($mon >= 1 && $mon <= 5) {
  $semester = 'spring';
  $semesterMsg = 'Spring semester in session.';
} elseif ($mon >= 6 && $mon <= 7) {
  $semester = 'summer';
  $semesterMsg = 'Summer semester in session.';
} else {
  $semester = 'fall';
  $semesterMsg = 'Fall semester in session.';
}
$seasonForImage = $semester;
if ($mon == 12 || $mon == 1) {
  $seasonForImage = 'winter';
}
$seasonImg = $seasonImages[$seasonForImage] ?? '';

$year = (int)$dt->format('Y');
$christmas = new DateTime("{$year}-12-25");
if ($dt > $christmas) {
  $christmas->modify('+1 year');
}
$daysUntil = (int)$dt->diff($christmas)->days;
if ($daysUntil === 0 && $dt->format('m-d') === '12-25') {
  $holidayLine = "🎄 Merry Christmas! Today is the big day!";
} else {
  $holidayLine = "🎄 There are {$daysUntil} day(s) until Christmas.";
}

ob_start();
?>
<section class="container py-4">
  <div class="row g-4">
    <div class="col-12">
      <div class="d-flex align-items-center justify-content-between">
        <h2 class="h3 mb-0">Calendar</h2>
        <span class="text-muted small"><?= htmlspecialchars($sourceLabel) ?></span>
      </div>
      <p class="lead mt-2 mb-0"><?= htmlspecialchars($fullLine) ?></p>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm">
        <?php if ($timeImg): ?>
          <img src="<?= htmlspecialchars($timeImg) ?>" class="card-img-top" alt="Time of day image (<?= htmlspecialchars($timeOfDay) ?>)">
        <?php endif; ?>
        <div class="card-body">
          <h3 class="h5 mb-2"><?= htmlspecialchars($greeting) ?></h3>
          <p class="mb-0">It looks like <strong><?= htmlspecialchars(ucfirst($timeOfDay)) ?></strong> right now.</p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm">
        <?php if ($seasonImg): ?>
          <img src="<?= htmlspecialchars($seasonImg) ?>" class="card-img-top" alt="Seasonal image (<?= htmlspecialchars($seasonForImage) ?>)">
        <?php endif; ?>
        <div class="card-body">
          <h3 class="h5 mb-2">Semester & Season</h3>
          <p class="mb-0"><?= htmlspecialchars($semesterMsg) ?> (Showing <strong><?= htmlspecialchars(ucfirst($seasonForImage)) ?></strong> theme.)</p>
        </div>
      </div>
    </div>
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="h5 mb-2">Holiday Countdown</h3>
          <p class="mb-0"><?= htmlspecialchars($holidayLine) ?></p>
        </div>
      </div>
    </div>
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="h5 mb-3">Simulate a Different Date/Time</h3>
          <form method="post" class="row g-3" novalidate>
            <div class="col-md-6">
              <label for="sim_datetime" class="form-label">Choose date & time</label>
              <input type="datetime-local" class="form-control" id="sim_datetime" name="sim_datetime" value="<?= htmlspecialchars($dt->format('Y-m-d\TH:i')) ?>" aria-describedby="simHelp">
              <div id="simHelp" class="form-text">Pick any date/time to preview greetings, seasons, and countdown.</div>
            </div>
            <div class="col-12">
              <button class="btn btn-primary">Update</button>
              <a href="<?= htmlspecialchars(basename(__FILE__)) ?>" class="btn btn-outline-secondary">Reset to Now</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
$pageContent = ob_get_clean();
include __DIR__ . "/template.php";
?>
