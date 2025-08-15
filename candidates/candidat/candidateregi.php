<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Registration</title>
    <style>
        :root {
            --bg-color: #E8FFD7;
            --form-bg: #93DA97;
            --text-color: #5E936C;
            --heading-color: #3E5F44;
            --input-bg: #f9fff7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            min-height: 100vh;
            padding: 20px;
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--form-bg);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(62, 95, 68, 0.3);
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            0% {
                transform: translateY(40px);
                opacity: 0;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h1 {
            color: var(--heading-color);
            margin-bottom: 10px;
            font-size: 36px;
        }

        .header p {
            color: var(--text-color);
            font-size: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--heading-color);
            font-weight: 600;
            font-size: 18px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 8px;
            border: 1px solid var(--text-color);
            border-radius: 8px;
            font-size: 18px;
            background-color: var(--input-bg);
            color: var(--heading-color);
            transition: box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            box-shadow: 0 0 6px var(--text-color);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .file-input {
            position: relative;
            display: inline-block;
            cursor: pointer;
            width: 100%;
        }

        .file-input input[type=file] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            border: 2px dashed var(--text-color);
            border-radius: 8px;
            text-align: center;
            color: var(--text-color);
            background-color: var(--input-bg);
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            border-color: var(--heading-color);
            color: var(--heading-color);
            box-shadow: 0 0 6px var(--text-color);
        }

        .error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        .success {
            color: #27ae60;
            background: #d5f4e6;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .btn {
            background-color: #438b50;
            color: #ffffff;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #4CAF50;
            transform: scale(1.02);
        }

        .btn:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-group.full-width {
                grid-column: span 1;
            }

            .container {
                padding: 30px 20px;
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Candidate Registration</h1>
            <p>Fill in the details below to register as a candidate</p>
        </div>



        <form method="POST" action="./../connect/candidateinfo.php" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label for="candidate_id">Candidate ID *</label>
                    <input type="text" id="cid" name="cid" required>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="fullname" name="fullname" required>
                </div>

                <div class="form-group full-width">
                    <label for="address">Address *</label>
                    <textarea id="address" name="address" required></textarea>
                </div>

                <div class="form-group">
                    <label for="phone_number">Phone Number *</label>
                    <input type="tel" id="phonenumber" name="phonenumber" pattern="[0-9]{10}" maxlength="10" required>
                </div>

                <div class="form-group">
                    <label for="age">Age *</label>
                    <input type="number" id="age" name="age" min="18" max="100" required>
                </div>

                <div class="form-group full-width">
                    <label for="party_name">Party Name *</label>
                    <input type="text" id="partyname" name="partyname" required>
                </div>

                <div class="form-group full-width">
                    <label for="intention">Intention *</label>
                    <textarea id="intention" name="intention" placeholder="Describe your goals and intentions as a candidate..." required></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="logo">Party Logo</label>
                    <div class="file-input">
                        <input type="file" id="logo" name="logo" accept="image/*">
                        <label for="logo" class="file-input-label">
                            Click to upload party logo (JPG, PNG, GIF)
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Create Password *</label>
                    <input type="password" id="password" name="password" required minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password *</label>
                    <input type="password" id="cpassword" name="cpassword" required minlength="6">
                </div>
            </div>

            <button type="submit" class="btn">Register</button>
        </form>
    </div>

    <script>
        // File input preview
        document.getElementById('logo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const label = document.querySelector('.file-input-label');
            
            if (file) {
                label.textContent = `Selected: ${file.name}`;
                label.style.color = '#27ae60';
                label.style.borderColor = '#27ae60';
            } else {
                label.textContent = 'Click to upload party logo (JPG, PNG, GIF)';
                label.style.color = '#666';
                label.style.borderColor = '#ddd';
            }
        });

        // Password confirmation validation
        document.getElementById('confirm_password').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                this.style.borderColor = '#e74c3c';
            } else {
                this.style.borderColor = '#ddd';
            }
        });
    </script>
</body>
</html>