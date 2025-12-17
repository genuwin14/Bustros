<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting...</title>
    <link rel="stylesheet" href="../css/loading.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }

        /* Styling for the text */
        .redirect-text {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="loader">
        <div class="loader__bar"></div>
        <div class="loader__bar"></div>
        <div class="loader__bar"></div>
        <div class="loader__bar"></div>
        <div class="loader__bar"></div>
        <div class="loader__ball"></div>
    </div>

    <div class="redirect-text">Redirecting<span id="dots">.</span></div>

    <script>
        // Animate the "Redirecting..." dots (1, 2, 3)
        let count = 0;
        setInterval(() => {
            count = (count % 3) + 1; // Cycle through 1 to 3
            document.getElementById("dots").textContent = ".".repeat(count);
        }, 500); // Change every second

        // Redirect after 5 seconds
        setTimeout(() => {
            window.location.href = "{{ route('Login.indexs') }}";
        }, 5000);
    </script>
</body>
</html>
