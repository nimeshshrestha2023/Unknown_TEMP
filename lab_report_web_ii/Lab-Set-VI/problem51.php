<!-- 51. Write a PHP program to calculate the annual income tax of an individual according to the
specified Nepal Government income-tax rates for FY 2083/84. Create an HTML form to
accept the annual taxable income and apply the progressive tax slabs specified in the lab
question. Display the annual taxable income, tax calculated under each applicable slab,
total tax payable, and net income after tax. -->
<?php
$income = 0;
$tax = 0;
$taxes = [];

if (isset($_POST['calculate'])) {
    $income = (float) $_POST['income'];

    if ($income < 0) {
        $error = "Please enter a valid income!";
    } else {
        $slabs = [
            [1000000, 0.01],
            [500000, 0.10],
            [1000000, 0.20],
            [1500000, 0.27]
        ];

        $remaining = $income;

        foreach ($slabs as $slab) {
            $amount = min($remaining, $slab[0]);
            $slabTax = $amount * $slab[1];

            $taxes[] = $slabTax;
            $tax += $slabTax;
            $remaining -= $amount;
        }

        if ($remaining > 0) {
            $slabTax = $remaining * 0.29;
            $taxes[] = $slabTax;
            $tax += $slabTax;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Annual Income Tax Calculator</h2>

    <form method="POST">
        Annual Taxable Income (NPR):
        <input type="number" name="income" min="0"
               step="0.01" required>
        <button type="submit" name="calculate">
            Calculate Tax
        </button>
    </form>

    <?php if (isset($error)) { ?>
        <p><?php echo $error; ?></p>
    <?php } elseif (isset($_POST['calculate'])) { ?>

        <h3>Tax Calculation Result</h3>

        <p>Annual Taxable Income: Rs.
            <?php echo number_format($income, 2); ?></p>

        <?php
        $labels = [
            "First Rs. 10,00,000 (1%)",
            "Next Rs. 5,00,000 (10%)",
            "Next Rs. 10,00,000 (20%)",
            "Next Rs. 15,00,000 (27%)",
            "Above Rs. 40,00,000 (29%)"
        ];

        foreach ($taxes as $i => $amount) {
            echo "<p>" . $labels[$i] . ": Rs. "
                 . number_format($amount, 2) . "</p>";
        }
        ?>

        <hr>
        <p>Total Tax Payable: Rs.
            <?php echo number_format($tax, 2); ?></p>

        <p>Net Income After Tax: Rs.
            <?php echo number_format($income - $tax, 2); ?></p>

    <?php } ?>
</body>
</html>
