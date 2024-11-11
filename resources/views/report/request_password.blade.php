<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Form</title>
    <style>
        /* Basic reset */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Modal styling */
        .modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 20px;
            width: 300px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: none; /* Hidden by default */
        }
        .modal.active {
            display: block;
        }

        /* Form styling */
        #passwordForm label {
            display: block;
            font-size: 1rem;
            margin-bottom: 8px;
            color: #333;
        }
        #passwordForm input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        #passwordForm button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: #fff;
            font-size: 1rem;
            cursor: pointer;
        }
        #passwordForm button:hover {
            background-color: #0056b3;
        }

        /* Error message styling */
        #error-message {
            color: red;
            margin-top: 8px;
            text-align: center;
            font-size: 0.9rem;
            display: none;
        }

        /* Eye icon styling */
        #eyeIcon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            color: #777;
        }
    </style>
    <!-- Add Font Awesome for eye icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <!-- Password Modal -->
    <div id="passwordModal" class="modal active">
        <form id="passwordForm">
            @csrf
            <label for="password">Please enter your password:</label>
            <div style="position: relative;">
                <input type="password" id="password" name="password" required>
                <i id="eyeIcon" class="fas fa-eye-slash"></i>
            </div>
            <input type="hidden" name="encrypted_credit_id" value="{{ $encrypted_credit_id }}">
            <button type="submit">Submit</button>
        </form>
        <div id="error-message">Incorrect password. Please try again.</div>
    </div>

    <script>
        // Toggle password visibility
        const passwordField = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        eyeIcon.addEventListener('click', function() {
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });

        // Handle form submission
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            fetch('{{ route("check-password") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    password: document.getElementById('password').value,
                    encrypted_credit_id: document.querySelector('input[name="encrypted_credit_id"]').value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(data.redirectUrl)
                    // window.open(data.redirectUrl, '_blank');
                } else {
                    document.getElementById('error-message').style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>