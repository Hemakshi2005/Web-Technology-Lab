
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>

    <link rel="stylesheet" href="style.css">

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

    <div class="form-container">

        <div class="form-header">
            <h1>Student Registration</h1>
            <p>Fill in the details below to complete your registration.</p>
        </div>

        <form id="registrationForm" action="process.php" method="POST">

            <h3>Personal Information</h3>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" id="fullname"
                       placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" id="email"
                       placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" id="phone"
                       placeholder="Enter your phone number"
                       pattern="[0-9]{10}" required>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" id="dob" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" id="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Female">Female</option>
                    <option value="Male">Male</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <h3>Educational Information</h3>

            <div class="form-group">
                <label>College Name</label>
                <input type="text" name="college"
                       placeholder="Enter your college name" required>
            </div>

            <div class="form-group">
                <label>Course</label>
                <select name="course" required>
                    <option value="">Select Course</option>
                    <option value="Computer Science Engineering">
                        Computer Science Engineering
                    </option>
                    <option value="Information Science Engineering">
                        Information Science Engineering
                    </option>
                    <option value="Electronics and Communication">
                        Electronics and Communication
                    </option>
                    <option value="Mechanical Engineering">
                        Mechanical Engineering
                    </option>
                    <option value="Civil Engineering">
                        Civil Engineering
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Year of Study</label>
                <select name="year" required>
                    <option value="">Select Year</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="4"
                          placeholder="Enter your address"
                          required></textarea>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="declaration"
                           value="Accepted" required>
                    I confirm that the information provided is correct.
                </label>
            </div>

            <button type="submit" class="submit-btn">
                Submit Registration
            </button>

            <button type="reset" class="reset-btn">
                Clear Form
            </button>

        </form>

    </div>

    <script src="script.js"></script>

</body>
</html>
