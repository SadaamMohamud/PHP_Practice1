# PHP Programming - Assignment 4

This assignment creates a simple banking account processing system using PHP and HTML forms. The project collects customer information, validates the input, calculates transaction charges and interest, and uploads an identification document.

## Project purpose

The form is designed to:

- collect customer details
- allow deposit or withdrawal transactions
- validate account and transaction inputs
- calculate transaction fees and final balance
- calculate interest for different account types
- save an uploaded ID document to the server
- display a final banking receipt

## Files in this assignment

- `index.html` - the customer banking form
- `process.php` - validates form data and processes the transaction
- `functions.php` - reusable PHP functions for banking calculations
- `Uploads/` - folder used to save uploaded files

## Features included

### Customer information form
The form asks for:

- customer full name
- account number
- gender
- account type
- opening balance
- transaction type (Deposit or Withdrawal)
- transaction amount
- account duration in years
- upload of an ID document

### Validation checks
The application checks that:

- name and account number are not empty
- gender and account type are selected
- opening balance is valid and not negative
- transaction amount is greater than zero
- duration is a non-negative whole number
- the uploaded file is valid
- file size is not more than 2 MB
- allowed file types are PDF, JPG, JPEG, and PNG
- a withdrawal is not larger than the available balance plus fee

### Banking calculations
The project uses functions to calculate:

- balance after deposit or withdrawal
- transaction fee
- interest based on account type
- final balance after charges
- account status (`High Balance`, `Medium Balance`, or `Low Balance`)
- projected future balance after interest

### Account type interest
The interest rate is based on the selected account type:

- Savings: 5%
- Current: 2%
- Business: 3%

### File upload handling
The system accepts only approved document types and saves uploaded files into the `Uploads` folder with a generated name such as:

`id_1712345678.jpg`

## How to run the project

1. Start Apache in XAMPP.
2. Make sure the project is inside `htdocs`.
3. Open the browser and go to:

   `http://localhost/PHP_Practice1/Assignment4/index.html`

4. Fill in the form and click the submit button.
5. If the data is valid, the system will process the transaction and display a receipt.

## Important note

Before submitting, ensure the `Uploads` folder exists inside the `Assignment4` folder. The project checks for it and shows an error if it is missing.

## Example output

After submission, the page displays a receipt containing:

- customer full name
- account number
- transaction type
- opening balance
- transaction amount
- fee charged
- final balance
- calculated interest
- projected future balance
- uploaded document information

## Summary

Assignment 4 demonstrates PHP form handling, validation, calculations, file upload processing, and output formatting in a simple banking application.
