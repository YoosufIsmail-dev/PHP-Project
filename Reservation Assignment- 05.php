<?php
//  Hotel Reservation 

$rates = [
    "River Side Hotel" => ["Standard Double" => 7500,  "Deluxe Twin Room" => 8500,  "Executive Suite" => 10000],
    "Lagoon View Hotel" => ["Standard Double" => 8500,  "Deluxe Twin Room" => 10000, "Executive Suite" => 12500],
    "Nature Villa"      => ["Standard Double" => 10000, "Deluxe Twin Room" => 12500, "Executive Suite" => 15000],
    "Beach Resort"      => ["Standard Double" => 12500, "Deluxe Twin Room" => 15000, "Executive Suite" => 20000],
];

$activities = ["Spa" => 5000, "Cycling" => 400, "Swimming" => 1000, "Gym" => 850];
$fullBoardFee = 3500;

$errors = [];
$receipt = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = trim($_POST["customer"] ?? "");
    $checkIn  = $_POST["checkin"] ?? "";
    $checkOut = $_POST["checkout"] ?? "";
    $hotel    = $_POST["hotel"] ?? "";
    $room     = $_POST["room"] ?? "";
    $board    = $_POST["board"] ?? "";

    if ($name === "") $errors[] = "Please enter the customer name.";
    if (!isset($rates[$hotel])) $errors[] = "Please select a hotel.";
    elseif (!isset($rates[$hotel][$room])) $errors[] = "Please select a room type.";
    if ($board !== "Half board" && $board !== "Full board") $errors[] = "Please select half board or full board.";

    $days = 0;
    $d1 = DateTime::createFromFormat("Y-m-d", $checkIn);
    $d2 = DateTime::createFromFormat("Y-m-d", $checkOut);
    if (!$d1 || !$d2) {
        $errors[] = "Please enter valid check-in and check-out dates.";
    } else {
        $days = (int)$d1->diff($d2)->format("%r%a");
        if ($days < 1) $errors[] = "Check-out date must be after the check-in date.";
    }

    $chosen = [];
    foreach ($activities as $act => $rate) {
        if (isset($_POST["act"][$act])) {
            $hours = $_POST["hours"][$act] ?? "";
            if (!ctype_digit((string)$hours) || (int)$hours < 1) {
                $errors[] = "Enter a valid number of hours for $act.";
            } else {
                $chosen[$act] = ["hours" => (int)$hours, "cost" => (int)$hours * $rate];
            }
        }
    }

    if (!$errors) {
        $roomCost  = $rates[$hotel][$room] * $days;
        $boardCost = ($board === "Full board") ? $fullBoardFee : 0;
        $actTotal  = array_sum(array_column($chosen, "cost"));
        $receipt = [
            "name" => $name, "hotel" => $hotel, "room" => $room, "days" => $days,
            "roomCost" => $roomCost, "board" => $board, "boardCost" => $boardCost,
            "acts" => $chosen, "total" => $roomCost + $boardCost + $actTotal,
        ];
    }
}

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
function money($n) { return number_format($n, 2, ".", ""); }
function old($k, $d = "") { return h($_POST[$k] ?? $d); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Hotel Reservation</title>
<style>
    body { font-family: "Times New Roman", serif; }
    .box { border: 1px solid #000; width: 560px; margin: 20px auto; padding: 8px; }
    .error { color: #b00020; width: 560px; margin: 10px auto; }
    table { border-collapse: collapse; }
    td, th { padding: 2px 4px; text-align: left; vertical-align: top; }
    .receipt { font-size: 13px; width: 100%; }
    .receipt h2 { text-align: center; margin: 4px 0 12px; }
    .right { text-align: right; }
</style>
</head>
<body>

<?php if ($errors): ?>
    <div class="error"><ul><?php foreach ($errors as $e) echo "<li>" . h($e) . "</li>"; ?></ul></div>
<?php endif; ?>

<?php if ($receipt): ?>
    <div class="box">
        <div class="receipt">
            <h2>Reservation Receipt</h2>
            <p><strong>Customer Name : <?= h($receipt["name"]) ?></strong></p>
            <table style="width:100%">
                <tr><td style="width:45%"></td><td style="width:30%"></td><th class="right">Charges (Rs.)</th></tr>
                <tr><td>Hotel:</td><td><?= h($receipt["hotel"]) ?></td><td></td></tr>
                <tr><td>Room type:</td><td><?= h($receipt["room"]) ?></td><td></td></tr>
                <tr><td>Number of days you stay:</td><td><?= $receipt["days"] ?></td><td class="right"><?= money($receipt["roomCost"]) ?></td></tr>
                <tr><td>Full board/ half board:</td><td><?= h($receipt["board"]) ?></td><td class="right"><?= money($receipt["boardCost"]) ?></td></tr>
                <?php if ($receipt["acts"]): ?>
                    <tr><th colspan="3">Activities</th></tr>
                    <?php foreach ($receipt["acts"] as $act => $a): ?>
                        <tr><td><?= h($act) ?> (<?= $a["hours"] ?>h)</td><td></td><td class="right"><?= money($a["cost"]) ?></td></tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                <tr><td></td><th>Total</th><th class="right"><?= money($receipt["total"]) ?></th></tr>
            </table>
        </div>
    </div>
    <p style="text-align:center"><a href="index.php">New reservation</a></p>

<?php else: ?>
    <form method="post" action="index.php" class="box">
        <table>
            <tr>
                <td>Customer name</td>
                <td colspan="3"><input type="text" name="customer" value="<?= old("customer") ?>"></td>
            </tr>
            <tr>
                <td>Check-in date</td>
                <td><input type="date" name="checkin" value="<?= old("checkin") ?>"></td>
                <td>Check-out date</td>
                <td><input type="date" name="checkout" value="<?= old("checkout") ?>"></td>
            </tr>
            <tr>
                <td>Hotel</td>
                <td colspan="3">
                    <select name="hotel">
                        <?php foreach ($rates as $hn => $_): ?>
                            <option value="<?= h($hn) ?>" <?= (($_POST["hotel"] ?? "") === $hn) ? "selected" : "" ?>><?= h($hn) ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Room Type</td>
                <td colspan="3">
                    <?php $i = 0; foreach (["Standard Double", "Deluxe Twin Room", "Executive Suite"] as $rt): ?>
                        <label><input type="radio" name="room" value="<?= h($rt) ?>"
                            <?= (($_POST["room"] ?? "Standard Double") === $rt) ? "checked" : "" ?>> <?= h($rt) ?></label><br>
                    <?php endforeach; ?>
                </td>
            </tr>
            <tr><th>Activities</th><th colspan="3">Number of hours</th></tr>
            <?php foreach ($activities as $act => $_): ?>
                <tr>
                    <td><label><input type="checkbox" name="act[<?= h($act) ?>]" value="1"
                        <?= isset($_POST["act"][$act]) ? "checked" : "" ?>> <?= h($act) ?></label></td>
                    <td colspan="3"><input type="number" min="1" name="hours[<?= h($act) ?>]" value="<?= h($_POST["hours"][$act] ?? "") ?>"></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4">
                    <label><input type="radio" name="board" value="Half board"
                        <?= (($_POST["board"] ?? "Half board") === "Half board") ? "checked" : "" ?>> Half board</label>
                    <label><input type="radio" name="board" value="Full board"
                        <?= (($_POST["board"] ?? "") === "Full board") ? "checked" : "" ?>> Full board</label>
                </td>
            </tr>
            <tr><td colspan="4" class="right"><input type="submit" value="Reserve"></td></tr>
        </table>
    </form>
<?php endif; ?>

</body>
</html>
