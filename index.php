
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration Form</title>

    <link rel="stylesheet" href="style.css">

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<div class="form-container">

    <h1>Student Registration</h1>

    <p class="subtitle">Enter your details to register</p>

    <form action="submit.php" method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="fullname" id="fullname"
            placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" id="email"
            placeholder="Enter your email" required>

        <label>Mobile Number</label>
        <input type="tel" name="mobile" id="mobile"
            placeholder="10 digit mobile number"
            pattern="[0-9]{10}" maxlength="10" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" id="dob" required>

        <label>Gender</label>

        <div class="gender">
            <label>
                <input type="radio" name="gender"
                    value="Male" required> Male
            </label>

            <label>
                <input type="radio" name="gender"
                    value="Female"> Female
            </label>

            <label>
                <input type="radio" name="gender"
                    value="Other"> Other
            </label>
        </div>

        <label>Select Course</label>

        <select name="course" id="course" required>
            <option value="">-- Select Course --</option>
            <option value="Artificial Intelligence">
                Artificial Intelligence
            </option>
            <option value="Computer Science">
                Computer Science
            </option>
            <option value="Data Science">
                Data Science
            </option>
            <option value="Information Science">
                Information Science
            </option>
        </select>

        <label>Skills</label>

        <div class="skills">
            <label>
                <input type="checkbox" name="skills[]" value="Python">
                Python
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="Java">
                Java
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="HTML">
                HTML
            </label>

            <label>
                <input type="checkbox" name="skills[]" value="SQL">
                SQL
            </label>
        </div>

        <label>Address</label>

        <textarea name="address" id="address"
                placeholder="Enter your address"
                rows="4" required></textarea>

        <div id="error" class="error"></div>

        <button type="submit">Submit Registration</button>

        <button type="reset" class="reset">Clear Form</button>

    </form>

</div>

<script src="validation.js"></script>

</body>
</html>
