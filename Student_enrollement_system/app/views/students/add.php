<?php include 'app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="bi bi-person-plus"></i> Add New Student
                </h4>
            </div>
            <div class="card-body">
                <form action="index.php?action=add" method="POST" id="addStudentForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">
                                    Full Name <span class="text-danger">*</span>
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="full_name" 
                                       name="full_name" 
                                       required
                                       minlength="2"
                                       maxlength="100"
                                       placeholder="Enter full name">
                                <div class="invalid-feedback">
                                    Please provide a valid full name (2-100 characters).
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email Address <span class="text-danger">*</span>
                                </label>
                                <input type="email" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       required
                                       placeholder="student@example.com">
                                <div class="invalid-feedback">
                                    Please provide a valid email address.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">
                                    Phone Number
                                </label>
                                <input type="tel" 
                                       class="form-control" 
                                       id="phone" 
                                       name="phone" 
                                       placeholder="123-456-7890"
                                       pattern="[0-9\-]+"
                                       minlength="10"
                                       maxlength="20">
                                <div class="invalid-feedback">
                                    Please provide a valid phone number (10 digits minimum) or leave blank.
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gender" class="form-label">
                                    Gender <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please select a gender.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="course" class="form-label">
                            Course <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="course" name="course" required>
                            <option value="">Select Course</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Business Administration">Business Administration</option>
                            <option value="Electrical Engineering">Electrical Engineering</option>
                            <option value="Mechanical Engineering">Mechanical Engineering</option>
                            <option value="Civil Engineering">Civil Engineering</option>
                            <option value="Information Technology">Information Technology</option>
                            <option value="Data Science">Data Science</option>
                            <option value="Artificial Intelligence">Artificial Intelligence</option>
                            <option value="Cybersecurity">Cybersecurity</option>
                            <option value="Software Engineering">Software Engineering</option>
                            <option value="Computer Engineering">Computer Engineering</option>
                            <option value="Biomedical Engineering">Biomedical Engineering</option>
                            <option value="Chemical Engineering">Chemical Engineering</option>
                            <option value="Aerospace Engineering">Aerospace Engineering</option>
                            <option value="Industrial Engineering">Industrial Engineering</option>
                            <option value="Environmental Engineering">Environmental Engineering</option>
                            <option value="Architecture">Architecture</option>
                            <option value="Urban Planning">Urban Planning</option>
                            <option value="Graphic Design">Graphic Design</option>
                            <option value="Interior Design">Interior Design</option>
                            <option value="Fashion Design">Fashion Design</option>
                            <option value="Fine Arts">Fine Arts</option>
                            <option value="Music">Music</option>
                            <option value="Theater">Theater</option>
                            <option value="Film Studies">Film Studies</option>
                            <option value="Journalism">Journalism</option>
                            <option value="Communication">Communication</option>
                            <option value="Public Relations">Public Relations</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Finance">Finance</option>
                            <option value="Accounting">Accounting</option>
                            <option value="Economics">Economics</option>
                            <option value="International Business">International Business</option>
                            <option value="Human Resources">Human Resources</option>
                            <option value="Management">Management</option>
                            <option value="Entrepreneurship">Entrepreneurship</option>
                            <option value="Supply Chain Management">Supply Chain Management</option>
                            <option value="Hospitality Management">Hospitality Management</option>
                            <option value="Tourism Management">Tourism Management</option>
                            <option value="Event Management">Event Management</option>
                            <option value="Sports Management">Sports Management</option>
                            <option value="Psychology">Psychology</option>
                            <option value="Sociology">Sociology</option>
                            <option value="Political Science">Political Science</option>
                            <option value="International Relations">International Relations</option>
                            <option value="History">History</option>
                            <option value="Philosophy">Philosophy</option>
                            <option value="Literature">Literature</option>
                            <option value="Linguistics">Linguistics</option>
                            <option value="Anthropology">Anthropology</option>
                            <option value="Archaeology">Archaeology</option>
                            <option value="Geography">Geography</option>
                            <option value="Biology">Biology</option>
                            <option value="Chemistry">Chemistry</option>
                            <option value="Physics">Physics</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Statistics">Statistics</option>
                            <option value="Geology">Geology</option>
                            <option value="Astronomy">Astronomy</option>
                            <option value="Environmental Science">Environmental Science</option>
                            <option value="Marine Biology">Marine Biology</option>
                            <option value="Zoology">Zoology</option>
                            <option value="Botany">Botany</option>
                            <option value="Microbiology">Microbiology</option>
                            <option value="Genetics">Genetics</option>
                            <option value="Biotechnology">Biotechnology</option>
                            <option value="Pharmacy">Pharmacy</option>
                            <option value="Nursing">Nursing</option>
                            <option value="Medicine">Medicine</option>
                            <option value="Dentistry">Dentistry</option>
                            <option value="Veterinary Science">Veterinary Science</option>
                            <option value="Physiotherapy">Physiotherapy</option>
                            <option value="Nutrition">Nutrition</option>
                            <option value="Public Health">Public Health</option>
                            <option value="Health Administration">Health Administration</option>
                            <option value="Other">Other</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a course.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Registration Date</label>
                        <input type="text" 
                               class="form-control" 
                               value="<?= date('F j, Y') ?>" 
                               readonly 
                               style="background-color: #f8f9fa;">
                        <small class="form-text text-muted">
                            Registration date is automatically set to today's date.
                        </small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-person-plus"></i> Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/templates/footer.php'; ?>