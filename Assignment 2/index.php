
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tarang | Cultural Fest Registration</title>

    <link rel="stylesheet" href="css/style.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

    
<!-- NAVBAR -->
<header class="navbar">
    <a href="#" class="logo">Tarang<span>.</span></a>

    <nav class="nav-links">
        <a href="#">Home</a>
        <a href="#events">Explore Events</a>
        <a href="#registration">Register</a>
    </nav>

    <a href="#registration" class="nav-button">Join the Fest!</a>
</header>



    <main>

        <!-- HERO SECTION -->
<section class="hero">

    <div class="hero-content">

        <span class="hero-label">
            ✦ THE CAMPUS CULTURAL CELEBRATION ✦
        </span>

        <h1>
            Let Your Talent
            <span>Take the Stage!</span>
        </h1>

        <p>
            From electrifying performances to creative expressions,
            Tarang is where passion meets celebration.
            Find your stage, showcase your talent and make memories!
        </p>

        <div class="hero-buttons">
            <a href="#registration" class="register-btn">
                Register Now ↗
            </a>

            <a href="#events" class="explore-btn">
                Explore Events ↓
            </a>
        </div>

        <div class="hero-note">
            <span>✦</span> Perform. Create. Collaborate. Celebrate.
        </div>

    </div>

    <div class="hero-art">

        <div class="art-circle"></div>

        <div class="art-card card-dance">
            <span>💃</span>
            <h3>Dance</h3>
            <p>Feel the rhythm</p>
        </div>

        <div class="art-card card-music">
            <span>🎤</span>
            <h3>Music</h3>
            <p>Find your voice</p>
        </div>

        <div class="art-card card-drama">
            <span>🎭</span>
            <h3>Drama</h3>
            <p>Own the stage</p>
        </div>

        <div class="art-sticker sticker-one">✦</div>
        <div class="art-sticker sticker-two">♪</div>
        <div class="art-sticker sticker-three">✺</div>

    </div>

</section>

<!-- EXPLORE EVENTS -->
<section class="events-section" id="events">

    <div class="events-heading">
        <span class="small-heading">FIND YOUR SPOTLIGHT</span>
        <h2>What's Your <span>Stage?</span></h2>
        <p>Choose your passion and be part of the celebration.</p>
    </div>

    <div class="event-cards">

        <div class="event-card dance-card">
            <span class="event-icon">💃</span>
            <h3>Dance</h3>
            <p>Classical, Western, Folk and Fusion.</p>
            <a href="#registration">Explore & Register ↗</a>
        </div>

        <div class="event-card music-card">
            <span class="event-icon">🎶</span>
            <h3>Singing & Music</h3>
            <p>Solo, Duet, Group Singing and Instrumental.</p>
            <a href="#registration">Explore & Register ↗</a>
        </div>

        <div class="event-card drama-card">
            <span class="event-icon">🎭</span>
            <h3>Drama & Theatre</h3>
            <p>Drama, Skit, Mime and Mono Acting.</p>
            <a href="#registration">Explore & Register ↗</a>
        </div>

        <div class="event-card media-card">
            <span class="event-icon">📸</span>
            <h3>Digital Media</h3>
            <p>Photography, Videography and Design.</p>
            <a href="#registration">Join the Team ↗</a>
        </div>

        <div class="event-card management-card">
            <span class="event-icon">🎪</span>
            <h3>Event Management</h3>
            <p>Coordination, Logistics and Backstage.</p>
            <a href="#registration">Join the Team ↗</a>
        </div>

        <div class="event-card special-card">
            <span class="event-icon">🌟</span>
            <h3>Special Acts</h3>
            <p>Comedy, Poetry and unique performances.</p>
            <a href="#registration">Explore & Register ↗</a>
        </div>

    </div>

</section>

<section class="intro-strip">

    <div>
        <h2>One Fest. Endless Expressions.</h2>
        <p>
            A celebration of art, talent, teamwork and creativity.
        </p>
    </div>

    <div class="intro-highlight">
        <span>✦</span> Your moment starts here!
    </div>

</section>

        <section id="registration" class="registration-section">

            <div class="section-heading">
                <h2>Tarang Registration</h2>
                <p>Fill in your details to be a part of the celebration!</p>
            </div>

            <form id="registrationForm" action="process.php" method="POST">

                <!-- PERSONAL INFORMATION -->
                <div class="form-card">

                    <h3>01. Personal Information</h3>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="fullname" required
                                   placeholder="Enter your full name">
                        </div>

                        <div class="form-group">
                            <label>USN *</label>
                            <input type="text" name="usn" required
                                   placeholder="Enter your USN">
                        </div>

                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" required
                                   placeholder="Enter your email">
                        </div>

                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" required
                                   pattern="[0-9]{10}" maxlength="10"
                                   placeholder="10-digit mobile number">
                        </div>

                        <div class="form-group">
                            <label>College Name *</label>
                            <input type="text" name="college" required
                                   placeholder="Enter your college">
                        </div>

                        <div class="form-group">
                            <label>Department *</label>
                            <select name="department" required>
                                <option value="">Select Department</option>
                                <option>CSE</option>
                                <option>ISE</option>
                                <option>ECE</option>
                                <option>EEE</option>
                                <option>Mechanical</option>
                                <option>Civil</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Year of Study *</label>
                            <select name="year" required>
                                <option value="">Select Year</option>
                                <option>1st Year</option>
                                <option>2nd Year</option>
                                <option>3rd Year</option>
                                <option>4th Year</option>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- REGISTRATION TYPE -->
                <div class="form-card">

                    <h3>02. Registration Type</h3>

                    <p class="helper-text">
                        How would you like to participate in Tarang?
                    </p>

                    <div class="choice-group">

                        <label class="choice">
                            <input type="radio" name="registration_type"
                                   value="Performer" required>
                            <span>Performer</span>
                        </label>

                        <label class="choice">
                            <input type="radio" name="registration_type"
                                   value="Organizing Team">
                            <span>Organizing Team</span>
                        </label>

                        <label class="choice">
                            <input type="radio" name="registration_type"
                                   value="Both">
                            <span>Both</span>
                        </label>

                    </div>
                </div>


                <!-- CULTURAL EVENTS -->
                <div class="form-card conditional-section" id="performerSection">

                    <h3>03. Cultural Event Participation</h3>

                    <p class="helper-text">
                        Select all the events you wish to participate in.
                    </p>

                    <h4>Dance</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="events[]" value="Classical Dance"> Classical Dance</label>
                        <label><input type="checkbox" name="events[]" value="Western Dance"> Western Dance</label>
                        <label><input type="checkbox" name="events[]" value="Folk Dance"> Folk Dance</label>
                        <label><input type="checkbox" name="events[]" value="Fusion Dance"> Fusion Dance</label>
                    </div>

                    <h4>Singing / Music</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="events[]" value="Solo Singing"> Solo Singing</label>
                        <label><input type="checkbox" name="events[]" value="Duet Singing"> Duet Singing</label>
                        <label><input type="checkbox" name="events[]" value="Group Singing"> Group Singing</label>
                        <label><input type="checkbox" name="events[]" value="Instrumental"> Instrumental</label>
                    </div>

                    <h4>Drama / Theatre</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="events[]" value="Drama"> Drama</label>
                        <label><input type="checkbox" name="events[]" value="Skit"> Skit</label>
                        <label><input type="checkbox" name="events[]" value="Mime"> Mime</label>
                        <label><input type="checkbox" name="events[]" value="Mono Acting"> Mono Acting</label>
                    </div>

                    <h4>Special Performances</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="events[]" value="Stand-up Comedy"> Stand-up Comedy</label>
                        <label><input type="checkbox" name="events[]" value="Poetry"> Poetry</label>
                        <label><input type="checkbox" name="events[]" value="Other"> Other</label>
                    </div>

                    <div class="form-grid extra-fields">

                        <div class="form-group">
                            <label>Participation Type</label>
                            <select name="participation_type">
                                <option value="">Select Type</option>
                                <option>Individual</option>
                                <option>Group</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Team Name (if applicable)</label>
                            <input type="text" name="team_name"
                                   placeholder="Enter team name">
                        </div>

                        <div class="form-group">
                            <label>Number of Participants</label>
                            <input type="number" name="participants"
                                   min="1" placeholder="Enter number">
                        </div>

                        <div class="form-group">
                            <label>Team Member Names</label>
                            <textarea name="team_members"
                                      placeholder="Enter names separated by commas"></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label>Performance Description</label>
                            <textarea name="performance_description"
                                      placeholder="Briefly describe your performance"></textarea>
                        </div>

                    </div>
                </div>

                <!-- ORGANIZING TEAM -->
                <div class="form-card conditional-section" id="organizerSection">

                    <h3>04. Organizing Team Application</h3>

                    <p class="helper-text">
                        Select the team(s) you would like to join.
                    </p>

                    <h4>Digital Media Team</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="teams[]" value="Photography"> Photography</label>
                        <label><input type="checkbox" name="teams[]" value="Videography"> Videography</label>
                        <label><input type="checkbox" name="teams[]" value="Graphic Design"> Graphic Design</label>
                        <label><input type="checkbox" name="teams[]" value="Social Media"> Social Media</label>
                    </div>

                    <h4>Event Management Team</h4>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="teams[]" value="Stage Coordination"> Stage Coordination</label>
                        <label><input type="checkbox" name="teams[]" value="Logistics"> Logistics</label>
                        <label><input type="checkbox" name="teams[]" value="Registration Desk"> Registration Desk</label>
                        <label><input type="checkbox" name="teams[]" value="Backstage Management"> Backstage Management</label>
                    </div>

                    <div class="form-grid extra-fields">

                        <div class="form-group">
                            <label>Previous Experience</label>
                            <textarea name="experience"
                                      placeholder="Mention any previous experience"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Relevant Skills</label>
                            <textarea name="skills"
                                      placeholder="Mention your relevant skills"></textarea>
                        </div>

                        <div class="form-group full-width">
                            <label>Availability</label>
                            <select name="availability">
                                <option value="">Select Availability</option>
                                <option>Full Time</option>
                                <option>Part Time</option>
                                <option>Weekends Only</option>
                            </select>
                        </div>

                    </div>
                </div>

                <!-- DECLARATION -->
                <div class="form-card">

                    <h3>05. Declaration</h3>

                    <label class="declaration">
                        <input type="checkbox" name="declaration"
                               value="Agreed" required>
                        I confirm that the information provided is correct.
                    </label>

                    <label class="declaration">
                        <input type="checkbox" name="guidelines"
                               value="Accepted" required>
                        I agree to follow all Tarang rules and guidelines.
                    </label>

                    <button type="submit" class="submit-btn">
                        Submit Registration
                    </button>

                    <button type="reset" class="reset-btn">
                        Reset Form
                    </button>

                </div>

            </form>

        </section>

    </main>

    <footer>
        <p>© 2026 Taranga | Celebrate. Perform. Organize.</p>
    </footer>

    <script src="js/script.js"></script>

</body>
</html>
