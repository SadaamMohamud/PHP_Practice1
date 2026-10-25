<?php

require_once "functions.php";

$error = "";
$fileName = "";
$fileSize = 0;
$fileType = "";
$tempName = "";
$savedName = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $accountNumber = isset($_POST['account_number'])
        ? trim($_POST['account_number']) : "";
    $gender = isset($_POST['gender']) ? $_POST['gender'] : "";
    $accountType = isset($_POST['account_type'])
        ? $_POST['account_type'] : "";
    $openingBalance = isset($_POST['opening_balance'])
        ? $_POST['opening_balance'] : "";
    $transactionType = isset($_POST['transaction_type'])
        ? $_POST['transaction_type'] : "";
    $amount = isset($_POST['transaction_amount'])
        ? $_POST['transaction_amount'] : "";
    $duration = isset($_POST['duration'])
        ? $_POST['duration'] : "";

    
    if (isset($_FILES['document'])) {
        $fileName = $_FILES['document']['name'];
        $fileSize = $_FILES['document']['size'];
        $fileType = $_FILES['document']['type'];
        $tempName = $_FILES['document']['tmp_name'];
        $fileError = $_FILES['document']['error'];
    } else {
        $fileError = 1;
    }


    if ($name == "") {
        $error = "Customer name is required.";

    } elseif ($accountNumber == "") {
        $error = "Account number is required.";

    } elseif ($gender == "") {
        $error = "Please select gender.";

    } elseif (
        $accountType != "Savings" &&
        $accountType != "Current" &&
        $accountType != "Business"
    ) {
        $error = "Please select a valid account type.";

    } elseif (
        $openingBalance == "" ||
        !is_numeric($openingBalance) ||
        $openingBalance < 0
    ) {
        $error = "Opening balance must be zero or greater.";

    } elseif (
        $transactionType != "Deposit" &&
        $transactionType != "Withdrawal"
    ) {
        $error = "Please select a valid transaction type.";

    } elseif (
        $amount == "" ||
        !is_numeric($amount) ||
        $amount <= 0
    ) {
        $error = "Transaction amount must be greater than zero.";

    } elseif (
        $duration == "" ||
        !is_numeric($duration) ||
        $duration < 0 ||
        $duration != floor($duration)
    ) {
        $error = "Duration must be a non-negative whole number.";

    } elseif ($fileError != 0) {
        $error = "Please upload a valid identification document.";

    } elseif ($fileSize > 2097152) {
        $error = "File must not be larger than 2 MB.";

    } elseif (
        $fileType != "application/pdf" &&
        $fileType != "image/jpeg" &&
        $fileType != "image/png"
    ) {
        $error = "Only PDF, JPG, JPEG, and PNG files are allowed.";
    }


    if ($error == "") {
        $openingBalance = (float)$openingBalance;
        $amount = (float)$amount;
        $duration = (int)$duration;

     
        $fee = calculateTransactionFee(
            $transactionType,
            $amount
        );

    
        if (
            $transactionType == "Withdrawal" &&
            $amount + $fee > $openingBalance
        ) {
            $error = "Insufficient balance for withdrawal and fee.";
        }
    }

  
    if ($error == "") {

        if (!is_dir("uploads")) {
            $error = "The uploads folder does not exist. Please create it.";
        } else {

            if ($fileType == "application/pdf") {
                $extension = ".pdf";
            } elseif ($fileType == "image/jpeg") {
                $extension = ".jpg";
            } else {
                $extension = ".png";
            }

            $savedName = "id_" . time() . $extension;
            $uploadPath = "uploads/" . $savedName;

            if (file_exists($uploadPath)) {
                $error = "File already exists. Please try again.";

            } elseif (!move_uploaded_file($tempName, $uploadPath)) {
                $error = "File upload failed.";
            }
        }
    }

    if ($error != "") {

        echo "<h2>Transaction Error</h2>";
        echo "<p>" . htmlspecialchars($error) . "</p>";
        echo '<a href="index.html">Back to Banking Form</a>';

    } else {

        if ($transactionType == "Deposit") {
            $balanceBeforeCharges = calculateDeposit(
                $openingBalance,
                $amount
            );
        } else {
            $balanceBeforeCharges = calculateWithdrawal(
                $openingBalance,
                $amount
            );
        }

    
        $charges = calculateTotalCharges($fee);

        $finalBalance = calculateFinalBalance(
            $openingBalance,
            $amount,
            $transactionType,
            $charges
        );

   
        if ($accountType == "Savings") {
            $rate = 0.05;
            $rateDisplay = "5%";
        } elseif ($accountType == "Current") {
            $rate = 0.02;
            $rateDisplay = "2%";
        } else {
            $rate = 0.03;
            $rateDisplay = "3%";
        }

      
        $interest = calculateInterest(
            $accountType,
            $finalBalance,
            $duration
        );

        $status = checkAccountStatus($finalBalance);

        $futureBalance = calculateFutureBalance(
            $finalBalance,
            $rate,
            $duration
        );

  
        $safeName = htmlspecialchars($name);
        $safeAccountNumber = htmlspecialchars($accountNumber);
        $safeGender = htmlspecialchars($gender);
        $safeAccountType = htmlspecialchars($accountType);
        $safeTransactionType = htmlspecialchars($transactionType);
        $safeFileName = htmlspecialchars($fileName);
        $safeFileType = htmlspecialchars($fileType);
        $safeStatus = htmlspecialchars($status);


        echo "<!DOCTYPE html>";
        echo "<html>";
        echo "<head>";
        echo '<meta charset="UTF-8">';
        echo "<title>Banking Receipt</title>";

        echo "<style>
            body {
                font-family: Arial;
                background-color: #eeeeee;
                margin: 20px;
            }

            .container {
                max-width: 850px;
                margin: auto;
                background-color: white;
                padding: 20px;
            }

            h1 {
                text-align: center;
                color: blue;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th, td {
                border: 1px solid gray;
                padding: 10px;
                text-align: left;
            }

            th {
                background-color: lightblue;
            }

            a {
                display: inline-block;
                margin-top: 20px;
            }
        </style>";

        echo "</head>";
        echo "<body>";
        echo '<div class="container">';

        echo "<h1>Banking Transaction Receipt</h1>";
        echo "<table>";

        echo "<tr><th>Banking Information</th>";
        echo "<th>Displayed Value</th></tr>";

        echo "<tr><td>Customer Full Name</td>";
        echo "<td>$safeName</td></tr>";

        echo "<tr><td>Account Number</td>";
        echo "<td>$safeAccountNumber</td></tr>";

        echo "<tr><td>Gender</td>";
        echo "<td>$safeGender</td></tr>";

        echo "<tr><td>Account Type</td>";
        echo "<td>$safeAccountType</td></tr>";

        echo "<tr><td>Opening Balance</td>";
        echo "<td>$" . number_format($openingBalance, 2) . "</td></tr>";

        echo "<tr><td>Transaction Type</td>";
        echo "<td>$safeTransactionType</td></tr>";

        echo "<tr><td>Transaction Amount</td>";
        echo "<td>$" . number_format($amount, 2) . "</td></tr>";

        echo "<tr><td>Transaction Fee</td>";
        echo "<td>$" . number_format($fee, 2) . "</td></tr>";

        echo "<tr><td>Total Banking Charges</td>";
        echo "<td>$" . number_format($charges, 2) . "</td></tr>";

        echo "<tr><td>Balance Before Charges</td>";
        echo "<td>$" . number_format($balanceBeforeCharges, 2) . "</td></tr>";

        echo "<tr><td>Final Balance</td>";
        echo "<td>$" . number_format($finalBalance, 2) . "</td></tr>";

        echo "<tr><td>Account Status</td>";
        echo "<td>$safeStatus</td></tr>";

        echo "<tr><td>Account Duration</td>";
        echo "<td>$duration years</td></tr>";

        echo "<tr><td>Interest Rate</td>";
        echo "<td>$rateDisplay</td></tr>";

        echo "<tr><td>Calculated Interest</td>";
        echo "<td>$" . number_format($interest, 2) . "</td></tr>";

        echo "<tr><td>Projected Future Balance</td>";
        echo "<td>$" . number_format($futureBalance, 2) . "</td></tr>";

        echo "<tr><td>Document Name</td>";
        echo "<td>$safeFileName</td></tr>";

        echo "<tr><td>File Type</td>";
        echo "<td>$safeFileType</td></tr>";

        echo "<tr><td>File Size</td>";
        echo "<td>$fileSize bytes</td></tr>";

        echo "<tr><td>Saved Document</td>";
        echo "<td>" . htmlspecialchars($savedName) . "</td></tr>";

        echo "<tr><td>Upload Status</td>";
        echo "<td>Successful</td></tr>";

        echo "</table>";

        echo '<a href="index.html">Back to Banking Form</a>';

        echo "</div>";
        echo "</body>";
        echo "</html>";
    }

} else {
    echo "Please submit the banking form first.";
}

?>
```