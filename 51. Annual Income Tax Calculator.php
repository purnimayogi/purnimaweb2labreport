
<form method="post">
    Annual Taxable Income:
    <input type="number" name="income" min="0" required>
    <input type="submit" name="submit" value="Calculate Tax">
</form>

<?php
if (isset($_POST['submit'])) {
    $income = $_POST['income'];

    if ($income < 0) {
        echo "Invalid income.";
    }
    else {
        $slabs = [
            [1000000, 0.01],
            [1500000, 0.10],
            [2500000, 0.20],
            [4000000, 0.27],
            [INF, 0.29]
        ];

        $previous = 0;
        $total = 0;

        echo "<h3>Tax Calculation</h3>";
        echo "Income: Rs. $income <br>";

        foreach ($slabs as $slab) {
            $limit = $slab[0];
            $rate = $slab[1];

            $amount = min(max($income - $previous, 0),
                          $limit - $previous);

            $tax = $amount * $rate;
            $total += $tax;

            if ($amount > 0) {
                echo "Rs. $amount x " . ($rate * 100) .
                     "% = Rs. $tax <br>";
            }

            $previous = $limit;

            if ($income <= $limit)
                break;
        }

        echo "<br>Total Tax: Rs. $total";
        echo "<br>Net Income: Rs. " . ($income - $total);
    }
}
?>
