<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Students List';
$current_page = 'students';

$search = trim($_GET['search'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$where = '1=1';
$params = [];
if ($search) {
    $where .= ' AND (name LIKE ? OR roll_no LIKE ? OR email LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$total = $db->getOne("SELECT COUNT(*) as count FROM students WHERE $where", $params)['count'] ?? 0;
$total_pages = ceil($total / $limit);

$students = $db->getAll("
    SELECT s.*, c.name as class_name 
    FROM students s 
    LEFT JOIN classes c ON s.class_id = c.id 
    WHERE $where 
    ORDER BY s.name 
    LIMIT ? OFFSET ?
", array_merge($params, [$limit, $offset]));
?>
<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people me-2 text-primary"></i>Students (<?php echo $total; ?>)</h2>
    <a href="add-students.php" class="btn btn-primary btn-lg">
        <i class="bi bi-plus-circle me-2"></i>Add Student
    </a>
</div>

<div class="card shadow">
    <div class="card-header bg-light border-0 pb-0">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control table-search" name="search" placeholder="Search by name, roll no, email..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-outline-secondary">Search</button>
                <?php if ($search): ?>
                <a href="students-list.php" class="btn btn-secondary ms-2">Clear</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Roll No</th>
                        <th>Class</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-1 d-block mb-3 opacity-50"></i>
                            <h5>No students found</h5>
                            <?php if ($search): ?>
                            <p>Try adjusting your search or <a href="students-list.php">view all</a></p>
                            <?php else: ?>
                            <a href="add-students.php" class="btn btn-primary">Add first student</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($students as $student): ?>
                    <tr>
                        <td class="fw-semibold"><?php echo $student['id']; ?></td>
                        <td><div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <?php echo strtoupper(substr($student['name'], 0, 2)); ?>
                        </div></td>
                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                        <td><span class="badge bg-info"><?php echo htmlspecialchars($student['roll_no']); ?></span></td>
                        <td><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($student['email'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($student['phone'] ?: '-'); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="edit-student.php?id=<?php echo $student['id']; ?>" class="btn btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="student-results.php?id=<?php echo $student['id']; ?>" class="btn btn-outline-info" title="Results">
                                    <i class="bi bi-clipboard-data"></i>
                                </a>
                                <button class="btn btn-outline-danger" onclick="deleteStudent(<?php echo $student['id']; ?>)" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($total_pages > 1): ?>
        <nav class="card-footer bg-transparent border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="text-muted small">
                    Showing <?php echo min(($offset + 1), $total); ?> to <?php echo min($offset + $limit, $total); ?> of <?php echo $total; ?> students
                </div>
                <ul class="pagination pagination-sm mb-0">
                    <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Previous</a>
                    </li>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">Next</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        <?php endif; ?>
    </div>
</div>

<script>
function deleteStudent(id) {
    if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
        fetch('delete-student.php?id=' + id, {method: 'DELETE'})
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
    }
}
</script>

<?php include 'includes/footer.php'; ?>

