<?php
$title = 'Banner Team — Client Dashboard';
$brand = 'The Banner Team';
$previewBadge = true;
$footerNote = 'Banner Team dashboard · Powered by Media Squad';
require __DIR__ . '/_head.php';
$sent = flash_get('sent');
$month = new DateTime('first day of this month');
$days = (int)$month->format('t');
$startDow = (int)$month->format('N'); // 1 = Monday
?>
<section class="hero">
  <h1>Banner Team Dashboard</h1>
  <p class="sub">Requests, approvals, the content calendar and weekly updates — in one place. <span class="badge preview">Preview</span></p>
</section>

<section>
  <h2>Send a request</h2>
  <hr class="rule">
  <?php if ($sent): ?><div class="notice">Request received — thank you. Urgent items are routed to Susie right away.</div><?php endif; ?>
  <form class="lead" method="post" action="/request">
    <label>Your name <input name="name" required></label>
    <label>Request type
      <select name="request_type">
        <option>New listing</option><option>Social post</option><option>Story</option>
        <option>Open house</option><option>Just sold / under contract</option><option>Other</option>
      </select>
    </label>
    <label>Details <textarea name="details" required></textarea></label>
    <label><span><input type="checkbox" name="urgent" value="yes" style="width:auto"> Urgent — route to Susie now</span></label>
    <button class="btn grad" type="submit">Submit request</button>
  </form>
</section>

<section>
  <h2>Approvals</h2>
  <hr class="rule">
  <div class="card">
    <span class="badge preview">Preview — sample items</span>
    <ul class="clean">
      <li>Holiday carousel — “Many Hats We Wear” · <strong>Approved</strong></li>
      <li>Friday open-house stories · <strong>Waiting for review</strong></li>
      <li>New listing post — sample property · <strong>Waiting for review</strong></li>
    </ul>
  </div>
</section>

<section>
  <h2>Content calendar — <?= e($month->format('F Y')) ?></h2>
  <hr class="rule">
  <div class="card">
    <span class="badge preview">Preview — sample layout</span>
    <table class="cal">
      <tr><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr>
      <?php
      $cell = 1 - $startDow;
      for ($w = 0; $w < 6; $w++) {
          echo '<tr>';
          for ($d = 0; $d < 7; $d++) {
              $cell++;
              if ($cell < 1 || $cell > $days) { echo '<td></td>'; continue; }
              $note = '';
              $dow = ($cell + $startDow - 2) % 7; // 0=Mon
              if ($dow === 4) $note = 'Open-house stories';
              if ($dow === 0) $note = 'Listing post';
              echo '<td><strong>' . $cell . '</strong>' . ($note ? '<br>' . e($note) : '') . '</td>';
          }
          echo '</tr>';
          if ($cell >= $days) break;
      }
      ?>
    </table>
    <p class="small">Team input (photo picks, special requests) plugs into each calendar item in the full version.</p>
  </div>
</section>

<section>
  <h2>Updates</h2>
  <hr class="rule">
  <div class="card">
    <span class="badge preview">Preview</span>
    <h3>Done this week</h3>
    <p>The weekly summary of completed posts, stories and listings will appear here.</p>
  </div>
</section>
<?php require __DIR__ . '/_foot.php'; ?>
