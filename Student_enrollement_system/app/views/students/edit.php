<?php include 'app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="bi bi-pencil-square"></i> Edit Student
                </h4>
            </div>
            <div class="card-body">
                <form action="index.php?action=edit&id=<?= $student->id ?>" method="POST" id="editStudentForm">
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
                                       value="<?= htmlspecialchars($student->full_name) ?>"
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
                                       value="<?= htmlspecialchars($student->email) ?>"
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
                                       value="<?= htmlspecialchars($student->phone) ?>"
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
                                    <option value="Male" <?= $student->gender == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= $student->gender == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= $student->gender == 'Other' ? 'selected' : '' ?>>Other</option>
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
                            <option value="Computer Science" <?= $student->course == 'Computer Science' ? 'selected' : '' ?>>Computer Science</option>
                            <option value="Business Administration" <?= $student->course == 'Business Administration' ? 'selected' : '' ?>>Business Administration</option>
                            <option value="Electrical Engineering" <?= $student->course == 'Electrical Engineering' ? 'selected' : '' ?>>Electrical Engineering</option>
                            <option value="Mechanical Engineering" <?= $student->course == 'Mechanical Engineering' ? 'selected' : '' ?>>Mechanical Engineering</option>
                            <option value="Civil Engineering" <?= $student->course == 'Civil Engineering' ? 'selected' : '' ?>>Civil Engineering</option>
                            <option value="Information Technology" <?= $student->course == 'Information Technology' ? 'selected' : '' ?>>Information Technology</option>
                            <option value="Data Science" <?= $student->course == 'Data Science' ? 'selected' : '' ?>>Data Science</option>
                            <option value="Artificial Intelligence" <?= $student->course == 'Artificial Intelligence' ? 'selected' : '' ?>>Artificial Intelligence</option>
                            <option value="Cybersecurity" <?= $student->course == 'Cybersecurity' ? 'selected' : '' ?>>Cybersecurity</option>
                            <option value="Software Engineering" <?= $student->course == 'Software Engineering' ? 'selected' : '' ?>>Software Engineering</option>
                            <option value="Computer Engineering" <?= $student->course == 'Computer Engineering' ? 'selected' : '' ?>>Computer Engineering</option>
                            <option value="Biomedical Engineering" <?= $student->course == 'Biomedical Engineering' ? 'selected' : '' ?>>Biomedical Engineering</option>
                            <option value="Chemical Engineering" <?= $student->course == 'Chemical Engineering' ? 'selected' : '' ?>>Chemical Engineering</option>
                            <option value="Aerospace Engineering" <?= $student->course == 'Aerospace Engineering' ? 'selected' : '' ?>>Aerospace Engineering</option>
                            <option value="Industrial Engineering" <?= $student->course == 'Industrial Engineering' ? 'selected' : '' ?>>Industrial Engineering</option>
                            <option value="Environmental Engineering" <?= $student->course == 'Environmental Engineering' ? 'selected' : '' ?>>Environmental Engineering</option>
                            <option value="Architecture" <?= $student->course == 'Architecture' ? 'selected' : '' ?>>Architecture</option>
                            <option value="Urban Planning" <?= $student->course == 'Urban Planning' ? 'selected' : '' ?>>Urban Planning</option>
                            <option value="Graphic Design" <?= $student->course == 'Graphic Design' ? 'selected' : '' ?>>Graphic Design</option>
                            <option value="Interior Design" <?= $student->course == 'Interior Design' ? 'selected' : '' ?>>Interior Design</option>
                            <option value="Fashion Design" <?= $student->course == 'Fashion Design' ? 'selected' : '' ?>>Fashion Design</option>
                            <option value="Fine Arts" <?= $student->course == 'Fine Arts' ? 'selected' : '' ?>>Fine Arts</option>
                            <option value="Music" <?= $student->course == 'Music' ? 'selected' : '' ?>>Music</option>
                            <option value="Theater" <?= $student->course == 'Theater' ? 'selected' : '' ?>>Theater</option>
                            <option value="Film Studies" <?= $student->course == 'Film Studies' ? 'selected' : '' ?>>Film Studies</option>
                            <option value="Journalism" <?= $student->course == 'Journalism' ? 'selected' : '' ?>>Journalism</option>
                            <option value="Communication" <?= $student->course == 'Communication' ? 'selected' : '' ?>>Communication</option>
                            <option value="Public Relations" <?= $student->course == 'Public Relations' ? 'selected' : '' ?>>Public Relations</option>
                            <option value="Marketing" <?= $student->course == 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                            <option value="Finance" <?= $student->course == 'Finance' ? 'selected' : '' ?>>Finance</option>
                            <option value="Accounting" <?= $student->course == 'Accounting' ? 'selected' : '' ?>>Accounting</option>
                            <option value="Economics" <?= $student->course == 'Economics' ? 'selected' : '' ?>>Economics</option>
                            <option value="International Business" <?= $student->course == 'International Business' ? 'selected' : '' ?>>International Business</option>
                            <option value="Human Resources" <?= $student->course == 'Human Resources' ? 'selected' : '' ?>>Human Resources</option>
                            <option value="Management" <?= $student->course == 'Management' ? 'selected' : '' ?>>Management</option>
                            <option value="Entrepreneurship" <?= $student->course == 'Entrepreneurship' ? 'selected' : '' ?>>Entrepreneurship</option>
                            <option value="Supply Chain Management" <?= $student->course == 'Supply Chain Management' ? 'selected' : '' ?>>Supply Chain Management</option>
                            <option value="Hospitality Management" <?= $student->course == 'Hospitality Management' ? 'selected' : '' ?>>Hospitality Management</option>
                            <option value="Tourism Management" <?= $student->course == 'Tourism Management' ? 'selected' : '' ?>>Tourism Management</option>
                            <option value="Event Management" <?= $student->course == 'Event Management' ? 'selected' : '' ?>>Event Management</option>
                            <option value="Sports Management" <?= $student->course == 'Sports Management' ? 'selected' : '' ?>>Sports Management</option>
                            <option value="Psychology" <?= $student->course == 'Psychology' ? 'selected' : '' ?>>Psychology</option>
                            <option value="Sociology" <?= $student->course == 'Sociology' ? 'selected' : '' ?>>Sociology</option>
                            <option value="Political Science" <?= $student->course == 'Political Science' ? 'selected' : '' ?>>Political Science</option>
                            <option value="International Relations" <?= $student->course == 'International Relations' ? 'selected' : '' ?>>International Relations</option>
                            <option value="History" <?= $student->course == 'History' ? 'selected' : '' ?>>History</option>
                            <option value="Philosophy" <?= $student->course == 'Philosophy' ? 'selected' : '' ?>>Philosophy</option>
                            <option value="Literature" <?= $student->course == 'Literature' ? 'selected' : '' ?>>Literature</option>
                            <option value="Linguistics" <?= $student->course == 'Linguistics' ? 'selected' : '' ?>>Linguistics</option>
                            <option value="Anthropology" <?= $student->course == 'Anthropology' ? 'selected' : '' ?>>Anthropology</option>
                            <option value="Archaeology" <?= $student->course == 'Archaeology' ? 'selected' : '' ?>>Archaeology</option>
                            <option value="Geography" <?= $student->course == 'Geography' ? 'selected' : '' ?>>Geography</option>
                            <option value="Biology" <?= $student->course == 'Biology' ? 'selected' : '' ?>>Biology</option>
                            <option value="Chemistry" <?= $student->course == 'Chemistry' ? 'selected' : '' ?>>Chemistry</option>
                            <option value="Physics" <?= $student->course == 'Physics' ? 'selected' : '' ?>>Physics</option>
                            <option value="Mathematics" <?= $student->course == 'Mathematics' ? 'selected' : '' ?>>Mathematics</option>
                            <option value="Statistics" <?= $student->course == 'Statistics' ? 'selected' : '' ?>>Statistics</option>
                            <option value="Geology" <?= $student->course == 'Geology' ? 'selected' : '' ?>>Geology</option>
                            <option value="Astronomy" <?= $student->course == 'Astronomy' ? 'selected' : '' ?>>Astronomy</option>
                            <option value="Environmental Science" <?= $student->course == 'Environmental Science' ? 'selected' : '' ?>>Environmental Science</option>
                            <option value="Marine Biology" <?= $student->course == 'Marine Biology' ? 'selected' : '' ?>>Marine Biology</option>
                            <option value="Zoology" <?= $student->course == 'Zoology' ? 'selected' : '' ?>>Zoology</option>
                            <option value="Botany" <?= $student->course == 'Botany' ? 'selected' : '' ?>>Botany</option>
                            <option value="Microbiology" <?= $student->course == 'Microbiology' ? 'selected' : '' ?>>Microbiology</option>
                            <option value="Genetics" <?= $student->course == 'Genetics' ? 'selected' : '' ?>>Genetics</option>
                            <option value="Biotechnology" <?= $student->course == 'Biotechnology' ? 'selected' : '' ?>>Biotechnology</option>
                            <option value="Pharmacy" <?= $student->course == 'Pharmacy' ? 'selected' : '' ?>>Pharmacy</option>
                            <option value="Nursing" <?= $student->course == 'Nursing' ? 'selected' : '' ?>>Nursing</option>
                            <option value="Medicine" <?= $student->course == 'Medicine' ? 'selected' : '' ?>>Medicine</option>
                            <option value="Dentistry" <?= $student->course == 'Dentistry' ? 'selected' : '' ?>>Dentistry</option>
                            <option value="Veterinary Science" <?= $student->course == 'Veterinary Science' ? 'selected' : '' ?>>Veterinary Science</option>
                            <option value="Physiotherapy" <?= $student->course == 'Physiotherapy' ? 'selected' : '' ?>>Physiotherapy</option>
                            <option value="Nutrition" <?= $student->course == 'Nutrition' ? 'selected' : '' ?>>Nutrition</option>
                            <option value="Public Health" <?= $student->course == 'Public Health' ? 'selected' : '' ?>>Public Health</option>
                            <option value="Health Administration" <?= $student->course == 'Health Administration' ? 'selected' : '' ?>>Health Administration</option>
                            <option value="Other" <?= $student->course == 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a course.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Registration Date</label>
                        <input type="text" 
                               class="form-control" 
                               value="<?= date('F j, Y g:i A', strtotime($student->registration_date)) ?>" 
                               readonly 
                               style="background-color: #f8f9fa;">
                        <small class="form-text text-muted">
                            Registration date cannot be changed.
                        </small>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                        <div>
                            <a href="index.php?action=delete&id=<?= $student->id ?>" 
                               class="btn btn-danger me-2"
                               onclick="return confirm('Are you sure you want to delete this student? This action cannot be undone.')">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle"></i> Update Student
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'app/views/templates/footer.php'; ?>