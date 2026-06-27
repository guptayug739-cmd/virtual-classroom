<?php
session_start();

if ( $_SESSION[ "fidx" ] == "" || $_SESSION[ "fidx" ] == NULL ) {
    header( 'Location:facultylogin' );
}

$userid = $_SESSION[ "fidx" ];
$fname = $_SESSION[ "fname" ];
?>
<?php include('fhead.php'); ?>

<div class="admin-content">
    <div class="manage-header">
        <h2><i class="fa fa-book-open"></i> Manage Course Content</h2>
        <p>Organize course materials by modules</p>
    </div>

    <div class="manage-actions">
        <button class="btn-add" onclick="showAddModule()">
            <i class="fa fa-plus"></i> Add Module
        </button>
    </div>

    <?php
    include('database.php');
    
    $checkTable = mysqli_query($connect, "SHOW TABLES LIKE 'course_modules'");
    if(mysqli_num_rows($checkTable) == 0) {
        mysqli_query($connect, "CREATE TABLE course_modules (
            id INT AUTO_INCREMENT PRIMARY KEY,
            module_name VARCHAR(200),
            module_order INT,
            description TEXT,
            created_at DATETIME
        )");
    }
    
    $checkTable2 = mysqli_query($connect, "SHOW TABLES LIKE 'course_content'");
    if(mysqli_num_rows($checkTable2) == 0) {
        mysqli_query($connect, "CREATE TABLE course_content (
            id INT AUTO_INCREMENT PRIMARY KEY,
            module_id INT,
            content_title VARCHAR(200),
            content_type VARCHAR(50),
            file_url VARCHAR(500),
            description TEXT,
            created_at DATETIME
        )");
    }
    
    $checkData = mysqli_query($connect, "SELECT COUNT(*) as cnt FROM course_modules");
    $row = mysqli_fetch_array($checkData);
    if($row['cnt'] == 0) {
        mysqli_query($connect, "INSERT INTO course_modules (module_name, module_order, description, created_at) VALUES 
            ('Introduction to Programming', 1, 'Learn the basics of programming with Python including variables, data types, and control structures.', NOW()),
            ('Web Development Fundamentals', 2, 'HTML, CSS, and JavaScript basics for building modern websites.', NOW()),
            ('Database Management', 3, 'Introduction to SQL, database design, and data management concepts.', NOW()),
            ('Data Structures & Algorithms', 4, 'Essential data structures like arrays, linked lists, trees, and sorting algorithms.', NOW())
        ");
        
        mysqli_query($connect, "INSERT INTO course_content (module_id, content_title, content_type, file_url, description, created_at) VALUES 
            (1, 'Python Basics Guide', 'pdf', '#', 'Complete guide to Python programming fundamentals', NOW()),
            (1, 'Variables and Data Types', 'ppt', '#', 'Understanding variables, integers, strings, and lists in Python', NOW()),
            (1, 'Control Flow Statements', 'doc', '#', 'Learn about if-else, loops, and conditional statements', NOW()),
            (1, 'Introduction Video', 'mp4', '#', 'Video lecture on programming basics', NOW()),
            
            (2, 'HTML5 Reference Sheet', 'pdf', '#', 'Quick reference guide for HTML5 tags and attributes', NOW()),
            (2, 'CSS3 Styling Tutorial', 'ppt', '#', 'Complete CSS3 styling tutorial with examples', NOW()),
            (2, 'JavaScript Essentials', 'doc', '#', 'Core JavaScript concepts for beginners', NOW()),
            (2, 'Responsive Design Guide', 'link', 'https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout/Responsive_Design', 'Learn how to create responsive layouts', NOW()),
            
            (3, 'SQL Quick Reference', 'pdf', '#', 'SQL commands and syntax quick reference', NOW()),
            (3, 'Database Design Principles', 'ppt', '#', 'Learn how to design efficient databases', NOW()),
            (3, 'MySQL Tutorial', 'video', '#', 'Video tutorial on MySQL database management', NOW()),
            (3, 'ER Diagram Template', 'doc', '#', 'Entity Relationship diagram template for database design', NOW()),
            
            (4, 'Arrays and Lists', 'pdf', '#', 'Understanding arrays, lists, and their operations', NOW()),
            (4, 'Sorting Algorithms', 'ppt', '#', 'Bubble sort, quick sort, merge sort explained', NOW()),
            (4, 'Binary Trees Explained', 'doc', '#', 'Introduction to binary trees and tree traversals', NOW()),
            (4, 'Algorithm Complexity', 'link', 'https://www.geeksforgeeks.org/difference-between-pnp-and-np-problems/', 'Understanding Big O notation and complexity', NOW())
        ");
    }
    
    if(isset($_POST['add_module'])) {
        $module_name = mysqli_real_escape_string($connect, $_POST['module_name']);
        $module_desc = mysqli_real_escape_string($connect, $_POST['module_desc']);
        $max_order = mysqli_fetch_array(mysqli_query($connect, "SELECT MAX(module_order) as max FROM course_modules"))['max'] ?? 0;
        $sql = "INSERT INTO course_modules (module_name, module_order, description, created_at) VALUES ('$module_name', " . ($max_order + 1) . ", '$module_desc', NOW())";
        if(mysqli_query($connect, $sql)) {
            echo "<div class='alert alert-success'>Module added successfully!</div>";
        }
    }
    
    if(isset($_POST['add_content'])) {
        $module_id = $_POST['module_id'];
        $title = mysqli_real_escape_string($connect, $_POST['content_title']);
        $type = $_POST['content_type'];
        $url = mysqli_real_escape_string($connect, $_POST['file_url']);
        $desc = mysqli_real_escape_string($connect, $_POST['content_desc']);
        $sql = "INSERT INTO course_content (module_id, content_title, content_type, file_url, description, created_at) VALUES ($module_id, '$title', '$type', '$url', '$desc', NOW())";
        if(mysqli_query($connect, $sql)) {
            echo "<div class='alert alert-success'>Content added successfully!</div>";
        }
    }
    
    if(isset($_GET['delete_module'])) {
        $id = $_GET['delete_module'];
        mysqli_query($connect, "DELETE FROM course_content WHERE module_id=$id");
        mysqli_query($connect, "DELETE FROM course_modules WHERE id=$id");
        echo "<div class='alert alert-danger'>Module deleted successfully!</div>";
    }
    
    if(isset($_GET['delete_content'])) {
        $id = $_GET['delete_content'];
        mysqli_query($connect, "DELETE FROM course_content WHERE id=$id");
        echo "<div class='alert alert-danger'>Content deleted successfully!</div>";
    }
    
    $modules = mysqli_query($connect, "SELECT * FROM course_modules ORDER BY module_order");
    ?>

    <div class="add-module-form" id="addModuleForm" style="display: none;">
        <div class="form-card">
            <h3><i class="fa fa-folder-plus"></i> Add New Module</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Module Name</label>
                    <input type="text" name="module_name" class="form-control" placeholder="Enter module name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="module_desc" class="form-control" rows="3" placeholder="Brief description of this module"></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="hideAddModule()">Cancel</button>
                    <button type="submit" name="add_module" class="btn-submit">Add Module</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modules-list">
        <?php if(mysqli_num_rows($modules) > 0): ?>
            <?php while($module = mysqli_fetch_array($modules)): ?>
                <div class="module-item">
                    <div class="module-header-manage">
                        <div class="module-info">
                            <i class="fa fa-folder module-folder"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($module['module_name']); ?></h3>
                                <p><?php echo htmlspecialchars($module['description']); ?></p>
                            </div>
                        </div>
                        <div class="module-actions">
                            <button class="btn-add-content" onclick="showAddContent(<?php echo $module['id']; ?>)">
                                <i class="fa fa-plus"></i> Add Content
                            </button>
                            <a href="?delete_module=<?php echo $module['id']; ?>" class="btn-delete" onclick="return confirm('Delete this module and all its content?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    
                    <div class="add-content-form" id="addContent_<?php echo $module['id']; ?>" style="display: none;">
                        <form method="POST" class="content-form">
                            <input type="hidden" name="module_id" value="<?php echo $module['id']; ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Content Title</label>
                                    <input type="text" name="content_title" class="form-control" placeholder="Enter content title" required>
                                </div>
                                <div class="form-group">
                                    <label>Content Type</label>
                                    <select name="content_type" class="form-control" required>
                                        <option value="pdf">PDF</option>
                                        <option value="doc">Word Document</option>
                                        <option value="ppt">PowerPoint</option>
                                        <option value="xls">Excel</option>
                                        <option value="mp4">Video</option>
                                        <option value="mp3">Audio</option>
                                        <option value="image">Image</option>
                                        <option value="link">External Link</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>File URL / Link</label>
                                <input type="text" name="file_url" class="form-control" placeholder="Enter file URL or link" required>
                            </div>
                            <div class="form-group">
                                <label>Description (Optional)</label>
                                <textarea name="content_desc" class="form-control" rows="2" placeholder="Brief description"></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn-cancel" onclick="hideAddContent(<?php echo $module['id']; ?>)">Cancel</button>
                                <button type="submit" name="add_content" class="btn-submit">Add Content</button>
                            </div>
                        </form>
                    </div>
                    
                    <?php
                    $contents = mysqli_query($connect, "SELECT * FROM course_content WHERE module_id=".$module['id']);
                    if(mysqli_num_rows($contents) > 0):
                    ?>
                    <div class="content-items">
                        <?php while($content = mysqli_fetch_array($contents)): ?>
                            <div class="content-item-manage">
                                <div class="file-icon-small <?php echo getFileClass($content['content_type']); ?>">
                                    <i class="<?php echo getFileIcon($content['content_type']); ?>"></i>
                                </div>
                                <div class="content-info">
                                    <span class="content-title"><?php echo htmlspecialchars($content['content_title']); ?></span>
                                    <span class="content-type"><?php echo strtoupper($content['content_type']); ?></span>
                                </div>
                                <a href="?delete_content=<?php echo $content['id']; ?>" class="btn-delete-small" onclick="return confirm('Delete this content?')">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-folder-open"></i>
                <h3>No Modules Yet</h3>
                <p>Create your first module to start adding course content.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
function getFileIcon($type) {
    $icons = [
        'pdf' => 'fa fa-file-pdf',
        'doc' => 'fa fa-file-word',
        'ppt' => 'fa fa-file-powerpoint',
        'xls' => 'fa fa-file-excel',
        'mp4' => 'fa fa-file-video',
        'mp3' => 'fa fa-file-audio',
        'image' => 'fa fa-file-image',
        'link' => 'fa fa-link',
    ];
    return $icons[strtolower($type)] ?? 'fa fa-file';
}

function getFileClass($type) {
    $classes = [
        'pdf' => 'pdf',
        'doc' => 'doc',
        'ppt' => 'ppt',
        'xls' => 'xls',
        'mp4' => 'video',
        'mp3' => 'audio',
        'image' => 'image',
        'link' => 'link',
    ];
    return $classes[strtolower($type)] ?? 'default';
}
?>

<script>
function showAddModule() {
    document.getElementById('addModuleForm').style.display = 'block';
    document.getElementById('addModuleForm').scrollIntoView({ behavior: 'smooth' });
}

function hideAddModule() {
    document.getElementById('addModuleForm').style.display = 'none';
}

function showAddContent(moduleId) {
    document.getElementById('addContent_' + moduleId).style.display = 'block';
}

function hideAddContent(moduleId) {
    document.getElementById('addContent_' + moduleId).style.display = 'none';
}
</script>

<style>
.manage-header {
    margin-bottom: 25px;
}
.manage-header h2 {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 8px;
}
.manage-header h2 i {
    color: #f39c12;
    margin-right: 10px;
}
.manage-header p {
    color: #858796;
    margin: 0;
}

.manage-actions {
    margin-bottom: 25px;
}
.btn-add {
    background: linear-gradient(135deg, #f39c12, #d68910);
    color: #fff;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 0.95rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}
.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
}

.add-module-form {
    margin-bottom: 25px;
}
.form-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.form-card h3 {
    color: #2d3748;
    margin-bottom: 20px;
    font-size: 1.2rem;
}
.form-card h3 i {
    color: #f39c12;
    margin-right: 8px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    color: #2d3748;
    font-weight: 500;
    margin-bottom: 6px;
}
.form-group .form-control {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #e8f5e9;
    border-radius: 8px;
    font-size: 0.9rem;
}
.form-group .form-control:focus {
    outline: none;
    border-color: #f39c12;
}
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 15px;
}
.btn-cancel {
    background: #f8f9fc;
    color: #858796;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}
.btn-cancel:hover { background: #eee; }
.btn-submit {
    background: linear-gradient(135deg, #f39c12, #d68910);
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}
.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
}

.modules-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
.module-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden;
}
.module-header-manage {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fc 0%, #fff 100%);
}
.module-info {
    display: flex;
    align-items: center;
    gap: 15px;
}
.module-folder {
    font-size: 2rem;
    color: #f39c12;
}
.module-info h3 {
    color: #2d3748;
    font-size: 1.1rem;
    margin: 0 0 4px;
}
.module-info p {
    color: #858796;
    font-size: 0.85rem;
    margin: 0;
}
.module-actions {
    display: flex;
    gap: 10px;
}
.btn-add-content {
    background: #1cc88a;
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    font-size: 0.85rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
}
.btn-add-content:hover { background: #13855c; }
.btn-delete {
    background: #e74a3b;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}
.btn-delete:hover { background: #c0392b; }

.add-content-form {
    padding: 20px;
    background: #fff;
    border-top: 1px solid #eee;
}
.content-form {
    background: #f8f9fc;
    padding: 20px;
    border-radius: 10px;
}
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.content-items {
    padding: 15px 20px 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}
.content-item-manage {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 15px;
    background: #f8f9fc;
    border-radius: 8px;
}
.file-icon-small {
    width: 35px;
    height: 35px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.file-icon-small i { color: #fff; font-size: 1rem; }
.file-icon-small.pdf { background: linear-gradient(135deg, #e74a3b, #c0392b); }
.file-icon-small.doc { background: linear-gradient(135deg, #3498db, #2980b9); }
.file-icon-small.ppt { background: linear-gradient(135deg, #e67e22, #d35400); }
.file-icon-small.xls { background: linear-gradient(135deg, #27ae60, #1e8449); }
.file-icon-small.video { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
.file-icon-small.audio { background: linear-gradient(135deg, #1abc9c, #16a085); }
.file-icon-small.image { background: linear-gradient(135deg, #f39c12, #d68910); }
.file-icon-small.link { background: linear-gradient(135deg, #1cc88a, #13855c); }

.content-info {
    display: flex;
    flex-direction: column;
}
.content-title {
    color: #2d3748;
    font-size: 0.9rem;
    font-weight: 500;
}
.content-type {
    color: #858796;
    font-size: 0.75rem;
}
.btn-delete-small {
    background: none;
    border: none;
    color: #e74a3b;
    cursor: pointer;
    padding: 5px;
}
.btn-delete-small:hover { color: #c0392b; }

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
.empty-state i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}
.empty-state h3 { color: #2d3748; margin-bottom: 10px; }
.empty-state p { color: #858796; }

.alert {
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}
.alert-success { background: #e8f5e9; color: #1cc88a; border: 1px solid #c8e6c9; }
.alert-danger { background: #ffe0e0; color: #e74a3b; border: 1px solid #ffcdd2; }

@media (max-width: 768px) {
    .module-header-manage { flex-direction: column; gap: 15px; align-items: flex-start; }
    .form-row { grid-template-columns: 1fr; }
}
</style>

</main>

<footer style="background: #fff; padding: 20px 30px; margin-left: var(--sidebar-width); border-top: 1px solid #e3e6f0;">
    <p style="margin: 0; color: var(--secondary-color); font-size: 0.85rem;">
        This project is made by YUG GUPTA
    </p>
</footer>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>
