<form class="calc card" data-calc>
  <label>Incoming calls per month
    <input type="number" name="units" value="120" min="0">
  </label>
  <label>% of calls missed (after hours, busy, on a job)
    <input type="number" name="pctA" value="30" min="0" max="100">
  </label>
  <label>% of those callers who would have booked
    <input type="number" name="pctB" value="40" min="0" max="100">
  </label>
  <label>Average job value ($)
    <input type="number" name="value" value="450" min="0">
  </label>
  <p class="result" data-calc-result>Estimated loss: —</p>
  <p class="small">Example above: 120 calls × 30% missed × 40% would book × $450 = $6,480/month walking to a competitor who answered.</p>
</form>
