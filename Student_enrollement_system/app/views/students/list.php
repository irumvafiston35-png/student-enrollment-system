<?php require_once 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1><i class="bi bi-people"></i> Student List</h1>
        <p class="text-muted mb-0">Total Students: <strong><?= $student_count ?></strong></p>
    </div>
    <?php if (Auth::isAdmin()): ?>
    <a href="index.php?action=add" class="btn btn-success">
        <i class="bi bi-person-plus"></i> Add New Student
    </a>
    <?php endif; ?>
</div>

<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="bi bi-search"></i> Search & Filter</h5>
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" id="searchForm">
            <input type="hidden" name="action" value="list">
            <input type="hidden" name="page" value="1">
            
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="keywords" class="form-label">Search Students</label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="keywords" 
                               name="keywords" 
                               value="<?= isset($_GET['keywords']) ? htmlspecialchars($_GET['keywords']) : '' ?>"
                               placeholder="Search by name, email, phone, or course...">
                        <button class="btn btn-outline-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label for="course_filter" class="form-label">Filter by Course</label>
                    <select class="form-select" id="course_filter" name="course_filter">
                        <option value="">All Courses</option>
                        <?php foreach ($distinct_courses as $course): ?>
                            <option value="<?= htmlspecialchars($course) ?>" 
                                <?= (isset($_GET['course_filter']) && $_GET['course_filter'] == $course) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($course) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label for="gender_filter" class="form-label">Filter by Gender</label>
                    <select class="form-select" id="gender_filter" name="gender_filter">
                        <option value="">All Genders</option>
                        <option value="Male" <?= (isset($_GET['gender_filter']) && $_GET['gender_filter'] == 'Male') ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= (isset($_GET['gender_filter']) && $_GET['gender_filter'] == 'Female') ? 'selected' : '' ?>>Female</option>
                        <option value="Other" <?= (isset($_GET['gender_filter']) && $_GET['gender_filter'] == 'Other') ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label for="records_per_page" class="form-label">Records per page</label>
                    <select class="form-select" id="records_per_page" name="records_per_page">
                        <option value="5" <?= $records_per_page == 5 ? 'selected' : '' ?>>5</option>
                        <option value="10" <?= $records_per_page == 10 ? 'selected' : '' ?>>10</option>
                        <option value="20" <?= $records_per_page == 20 ? 'selected' : '' ?>>20</option>
                        <option value="50" <?= $records_per_page == 50 ? 'selected' : '' ?>>50</option>
                    </select>
                </div>
            </div>
            
            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="d-flex justify-content-between">
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel"></i> Apply Filters
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i> Reset
                            </a>
                        </div>
                        
                        <div class="align-self-center">
                            <?php if (isset($total_rows)): ?>
                                <span class="text-muted">
                                    Showing <?= count($students) ?> of <?= $total_rows ?> students
                                    <?php if ($total_pages > 1): ?>
                                        (Page <?= $current_page ?> of <?= $total_pages ?>)
                                    <?php endif; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $student_count ?></h4>
                        <p class="mb-0">Total Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php 
    $male_count = 0;
    $female_count = 0;
    $other_count = 0;
    
    foreach ($gender_stats as $stat) {
        if ($stat['gender'] == 'Male') $male_count = $stat['count'];
        if ($stat['gender'] == 'Female') $female_count = $stat['count'];
        if ($stat['gender'] == 'Other') $other_count = $stat['count'];
    }
    ?>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $male_count ?></h4>
                        <p class="mb-0">Male Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-gender-male display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $female_count ?></h4>
                        <p class="mb-0">Female Students</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-gender-female display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="mb-0"><?= $other_count ?></h4>
                        <p class="mb-0">Other</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-person display-6"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="bi bi-list-ul"></i> 
            <?php if ($search_mode): ?>
                Search Results 
                <small class="text-muted">(<?= $total_rows ?> students found)</small>
            <?php else: ?>
                All Students
            <?php endif; ?>
        </h5>
        
        <?php if ($search_mode): ?>
            <a href="index.php" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to All Students
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if (count($students) > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Course</th>
                            <th>Registration Date</th>
                            <?php if (Auth::isAdmin()): ?>
                            <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?= htmlspecialchars($student['id']) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($student['full_name']) ?></strong>
                                </td>
                                <td><?= htmlspecialchars($student['email']) ?></td>
                                <td><?= htmlspecialchars($student['phone']) ?></td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $student['gender'] == 'Male' ? 'primary' : 
                                        ($student['gender'] == 'Female' ? 'danger' : 'secondary') 
                                    ?>">
                                        <i class="bi bi-<?= 
                                            $student['gender'] == 'Male' ? 'gender-male' : 
                                            ($student['gender'] == 'Female' ? 'gender-female' : 'person') 
                                        ?>"></i>
                                        <?= htmlspecialchars($student['gender']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        <i class="bi bi-book"></i>
                                        <?= htmlspecialchars($student['course']) ?>
                                    </span>
                                </td>
                                <td><?= date('M j, Y g:i A', strtotime($student['registration_date'])) ?></td>
                                <?php if (Auth::isAdmin()): ?>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="index.php?action=edit&id=<?= $student['id'] ?>" 
                                           class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="index.php?action=delete&id=<?= $student['id'] ?>" 
                                           class="btn btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this student?')"
                                           title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= buildPaginationLink(1) ?>" aria-label="First">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= buildPaginationLink($current_page - 1) ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php
                    $start_page = max(1, $current_page - 2);
                    $end_page = min($total_pages, $current_page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++): 
                    ?>
                        <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                            <a class="page-link" href="<?= buildPaginationLink($i) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= buildPaginationLink($current_page + 1) ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                    <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= buildPaginationLink($total_pages) ?>" aria-label="Last">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                    </li>
                </ul>
                
                <div class="text-center mt-2">
                    <small class="text-muted">
                        Page <?= $current_page ?> of <?= $total_pages ?> 
                        | <?= $total_rows ?> total students
                    </small>
                </div>
            </nav>
            <?php endif; ?>

        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-search display-1 text-muted"></i>
                <h3 class="text-muted mt-3">
                    <?php if ($search_mode): ?>
                        No Students Found
                    <?php else: ?>
                        No Students Yet
                    <?php endif; ?>
                </h3>
                <p class="text-muted">
                    <?php if ($search_mode): ?>
                        No students match your search criteria. Try different keywords or filters.
                    <?php else: ?>
                        Get started by adding your first student.
                    <?php endif; ?>
                </p>
                <?php if ($search_mode): ?>
                    <a href="index.php" class="btn btn-primary">
                        <i class="bi bi-arrow-left"></i> Back to All Students
                    </a>
                <?php elseif (Auth::isAdmin()): ?>
                    <a href="index.php?action=add" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Add First Student
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Helper function to build pagination links with current filters
function buildPaginationLink($page) {
    $params = $_GET;
    $params['page'] = $page;
    $params['action'] = 'list';
    return 'index.php?' . http_build_query($params);
}
?>

<script>
// Enhanced search and filter functionality with pagination
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('searchForm');
    const keywordsInput = document.getElementById('keywords');
    const courseFilter = document.getElementById('course_filter');
    const genderFilter = document.getElementById('gender_filter');
    const recordsPerPage = document.getElementById('records_per_page');
    
    // Update records per page
    recordsPerPage.addEventListener('change', function() {
        searchForm.submit();
    });
    
    // Auto-submit when course or gender filter changes
    courseFilter.addEventListener('change', function() {
        genderFilter.value = '';
        searchForm.querySelector('input[name="page"]').value = 1;
        searchForm.submit();
    });
    
    genderFilter.addEventListener('change', function() {
        courseFilter.value = '';
        searchForm.querySelector('input[name="page"]').value = 1;
        searchForm.submit();
    });
    
    // Real-time search with debounce
    let searchTimeout;
    keywordsInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            courseFilter.value = '';
            genderFilter.value = '';
            searchForm.querySelector('input[name="page"]').value = 1;
            searchForm.submit();
        }, 800);
    });
    
    // Highlight search terms in results
    const urlParams = new URLSearchParams(window.location.search);
    const keywords = urlParams.get('keywords');
    
    if (keywords) {
        highlightSearchTerms(keywords);
    }
    
    function highlightSearchTerms(term) {
        const tables = document.querySelectorAll('table tbody');
        const searchTerm = term.toLowerCase();
        
        tables.forEach(table => {
            const rows = table.querySelectorAll('tr');
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                let found = false;
                
                cells.forEach(cell => {
                    // Skip the action column (index 7 if admin)
                    if (cell.cellIndex >= 7 && !row.querySelector('.btn-group')) {
                        return; 
                    }

                    const cellText = cell.textContent.toLowerCase();
                    if (cellText.includes(searchTerm)) {
                        found = true;
                        highlightText(cell, searchTerm);
                    }
                });
                
                if (found) {
                    row.style.backgroundColor = 'rgba(255, 243, 205, 0.3)';
                }
            });
        });
    }
    
    function highlightText(element, term) {
        const innerHTML = element.innerHTML;
        const index = innerHTML.toLowerCase().indexOf(term.toLowerCase());
        
        if (index >= 0) {
            // Only highlight the first instance in the cell to prevent recursive highlighting
            const pre = innerHTML.substring(0, index);
            const match = innerHTML.substring(index, index + term.length);
            const post = innerHTML.substring(index + term.length);

            // Check if the match is already inside a <mark> tag to prevent recursion
            if (pre.endsWith('</mark>')) {
                 element.innerHTML = innerHTML;
                 return;
            }

            element.innerHTML = pre + 
                '<mark class="bg-warning">' + 
                match + 
                '</mark>' + 
                post;
        }
    }
    
    // Add keyboard shortcut for search (Ctrl+F)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
            e.preventDefault();
            keywordsInput.focus();
            keywordsInput.select();
        }
    });
    
    // Smooth scroll to top when paginating
    const pageLinks = document.querySelectorAll('.pagination a');
    pageLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
            setTimeout(() => {
                window.location.href = this.href;
            }, 300);
        });
    });
});
</script>

<?php require_once 'app/views/templates/footer.php'; ?>