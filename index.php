
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>

<body>

<div class="form-container">

    <h1>Student Online Application Form</h1>

    <p class="subtitle">
        Please fill in your details carefully.
    </p>

    <form action="process.php" method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter 10-digit phone number"
               pattern="[0-9]{10}" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>

        <div class="radio-group">
            <label>
                <input type="radio" name="gender"
                       value="Female" required>
                Female
            </label>

            <label>
                <input type="radio" name="gender"
                       value="Male">
                Male
            </label>

            <label>
                <input type="radio" name="gender"
                       value="Other">
                Other
            </label>
        </div>

        <label>Select Course</label>

        <select name="course" required>
            <option value="">-- Select Course --</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Science">Information Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
            <option value="Civil">Civil</option>
        </select>

        <label>Skills Known</label>

        <div class="radio-group">
            <label>
                <input type="checkbox" name="skills[]"
                       value="HTML">
                HTML
            </label>

            <label>
                <input type="checkbox" name="skills[]"
                       value="CSS">
                CSS
            </label>

            <label>
                <input type="checkbox" name="skills[]"
                       value="JavaScript">
                JavaScript
            </label>

            <label>
                <input type="checkbox" name="skills[]"
                       value="Python">
                Python
            </label>
        </div>

        <label>Address</label>
        <textarea name="address" rows="4"
                  placeholder="Enter your address"
                  required></textarea>

        <button type="submit">Submit Application</button>

    </form>

</div>

</body>
</html>
