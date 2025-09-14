<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Loan - QuickLoan</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        body {
            background: linear-gradient(to right, #1976d2, #42a5f5);
            color: #333;
        }

        /* HEADER */
        header {
            background: #1565c0;
            padding: 15px 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
        }
        header img {
            height: 60px;
        }

        /* FORM SECTION */
        .apply-form {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }
        .apply-form h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #1565c0;
        }
        label {
            display: block;
            text-align: left;
            margin: 15px 0 5px;
            font-weight: 600;
            color: #444;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 15px;
            transition: 0.3s;
        }
        input:focus, select:focus {
            border-color: #1565c0;
            outline: none;
            box-shadow: 0 0 8px rgba(21,101,192,0.3);
        }

        /* BUTTONS */
        .form-buttons {
            display: flex;
            justify-content: space-between;
            gap: 15px;
        }
        .submit-btn, .reset-btn {
            flex: 1;
            padding: 12px;
            border-radius: 30px;
            border: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn {
            background: #1565c0;
            color: #fff;
        }
        .submit-btn:hover {
            background: #0d47a1;
        }
        .reset-btn {
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ccc;
        }
        .reset-btn:hover {
            background: #e0e0e0;
        }

        /* MOBILE */
        @media(max-width: 600px) {
            .apply-form {
                margin: 30px 20px;
                padding: 25px;
            }
            .form-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <img src="images/quickloan_logo.png" alt="QuickLoan Logo">
        </div>
    </header>
    <section class="apply-form">
        <h2>Apply for Loan</h2>
        <form action="submit_application.php" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="contact">Contact Number:</label>
            <input type="tel" id="contact" name="contact" required>

            <label for="email">Email Address:</label>
            <input type="email" id="email" name="email" required>

            <label for="loan_type">Type of Loan:</label>
            <select id="loan_type" name="loan_type" required>
                <option value="Home Loan">Home Loan</option>
                <option value="Gold Loan">Gold Loan</option>
                <option value="Vehicle Loan">Vehicle Loan</option>
                <option value="Personal Loan">Personal Loan</option>
            </select>

            <div class="form-buttons">
                <button type="submit" class="submit-btn">Submit</button>
                <button type="reset" class="reset-btn">Reset</button>
            </div>
        </form>
    </section>
    <script>
        document.querySelector('form').addEventListener('submit', function(event) {
            alert('Application submitted successfully. Our representative will contact you shortly.');
        });
    </script>
</body>
</html>
