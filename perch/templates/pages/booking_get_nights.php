<?php if (!defined('PERCH_RUNWAY')) include($_SERVER['DOCUMENT_ROOT'].'/perch/runtime.php'); ?>
<?php
/*
 * Returns the valid "length of stay" options for an arrival date, applying the
 * SAME minimum-stay / changeover rules as the "Your Stay" block on /booking
 * (templates/pages/booking.php). The booking modal on a property page calls this
 * so both places offer exactly the same nights, avoiding any confusion.
 *
 * POST: unit (slug), arrival (Y-m-d)
 * Returns JSON: { options: [ { nights, label }, ... ] }
 */

header('Content-Type: application/json');

$unit    = strip_tags($_POST['unit']    ?? '');
$arrival = strip_tags($_POST['arrival'] ?? '');

if (!$unit || !$arrival) {
	echo json_encode(['error' => 'Missing parameters', 'options' => []]);
	exit;
}

$SimpleCalendar = new Simple_Calendars();
$unitData       = $SimpleCalendar->unitbySlug($unit, '');

if (!$unitData) {
	echo json_encode(['error' => 'Unit not found', 'options' => []]);
	exit;
}

// Same min / max the booking page uses (getMaxNights already caps at 14 nights)
$minN = (int) getMinNights($unit, $arrival);
$maxN = (int) getMaxNights($unit, $arrival);
if ($minN < 1)     { $minN = 1; }
if ($maxN > 14)    { $maxN = 14; }
if ($maxN < $minN) { $maxN = $minN; }

$aD = explode('-', $arrival); // [Y, m, d]

// 'Any Day' strict stays depart on the same weekday as the minimum-stay departure
// (mirrors $depDay in booking.php, which is computed once from arrival + minNights).
$depDay = date('D', mktime(0, 0, 0, $aD[1], (int)$aD[2] + $minN, $aD[0]));

$blocked = ['12-24', '12-25', '12-26', '12-31', '01-01']; // festive departure blackout
$options = [];

for ($i = $minN; $i <= $maxN; $i++) {

	$ts        = mktime(0, 0, 0, $aD[1], (int)$aD[2] + $i, $aD[0]);
	$thisDate  = date('Y-m-d',     $ts); // departure date
	$dateShort = date('m-d',       $ts);
	$thisDay   = date('D',         $ts); // departure weekday
	$depLabel  = date('l jS F Y',  $ts);

	// Pricing period covering the departure date (same lookup as booking.php's getPricing)
	$unitPricing = $SimpleCalendar->getUnitPricingDate($thisDate, $unitData['unitID']);

	$valid = false;

	if (isset($unitPricing['strict']) && $unitPricing['strict'] === 'on') {

		// Strict changeover: the departure weekday must match the period's rule.
		switch ($unitPricing['changeOver']) {
			case 'Sat - Sat': $valid = ($thisDay === 'Sat'); break;
			case 'Fri - Fri': $valid = ($thisDay === 'Fri'); break;
			case 'Fri/Mon':   $valid = ($thisDay === 'Fri' || $thisDay === 'Mon'); break;
			case 'Sat/Tue':   $valid = ($thisDay === 'Sat' || $thisDay === 'Tue'); break;
			case 'Any Day':   $valid = ($thisDay === $depDay); break;
			// Any other changeover value offers no online nights — matches booking.php.
		}

	} else {

		// Not strict: any length is allowed, except departing on a festive blackout date.
		$valid = !in_array($dateShort, $blocked, true);
	}

	if ($valid) {
		$options[] = [
			'nights' => $i,
			'label'  => $i . ' Night' . ($i === 1 ? '' : 's') . ' (Depart on ' . $depLabel . ')',
		];
	}
}

echo json_encode(['options' => $options]);
