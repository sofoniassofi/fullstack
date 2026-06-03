<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Full-Stack Self Test</title>
    <style>
        /* CSS: Dark Theme Interface Styling */
        body {
            background-color: #121212;
            color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            text-align: center;
            width: 350px;
            border: 1px solid #333;
        }
        h2 { color: #4CAF50; margin-top: 0; }
        input[type="text"] {
            width: 90%;
            padding: 10px;
            background-color: #2a2a2a;
            border: 1px solid #444;
            color: #fff;
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .badge {
            background-color: #007bff;
            padding: 15px;
            border-radius: 6px;
            font-size: 14px;
            margin-top: 15px;
            text-align: left;
        }
    </style>
</head>
<body>

    <!-- HTML: Frontend Structure -->
    <div class="container">
        <h2>Full-Stack Sandbox 🛠️</h2>
        <p>Type below to test live JavaScript processing:</p>
        
        <input type="text" id="testInput" placeholder="Type something...">
        <p>Character Count: <strong id="charCount" style="color: #FF9800;">0</strong></p>

        <!-- PHP: Backend Server Processing -->
        <div class="badge">
            <strong>Active Backend Status:</strong>
            <?php
                echo "<p style='color: #81C784; margin: 5px 0 0 0;'>✓ Local Apache server processing active.</p>";
                echo "<p style='margin: 5px 0 0 0; font-size: 12px; color: #aaa;'>🕒 Server Time: " . date("h:i:s A") . "</p>";
            ?>
        </div>
    </div>

    <!-- JAVASCRIPT: Frontend Real-Time Interaction -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const inputField = document.getElementById("testInput");
            const counterDisplay = document.getElementById("charCount");

            // Listen for typing events inside the input field
            inputField.addEventListener("input", function() {
                counterDisplay.textContent = inputField.value.length;
            });
        });
    </script>

</body>
</html>
