<?php
session_start();

if ( $_SESSION[ "sidx" ] == "" || $_SESSION[ "sidx" ] == NULL ) {
    header( 'Location:studentlogin' );
}

$userid = $_SESSION[ "sidx" ];
$userfname = $_SESSION[ "fname" ];
$userlname = $_SESSION[ "lname" ];
?>
<?php include('studenthead.php'); ?>

<div class="admin-content">
    <div class="course-header">
        <h2><i class="fa fa-book-open"></i> Course Content</h2>
        <p>Browse all course materials organized by modules</p>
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
    
    $modules = mysqli_query($connect, "SELECT * FROM course_modules ORDER BY module_order");
    $hasModules = mysqli_num_rows($modules) > 0;
    ?>

    <div class="course-container">
        <?php if($hasModules): ?>
            <?php while($module = mysqli_fetch_array($modules)): ?>
                <div class="module-card">
                    <div class="module-header" onclick="toggleModule(this)">
                        <div class="module-info">
                            <i class="fa fa-folder module-folder-icon"></i>
                            <div>
                                <h3><?php echo htmlspecialchars($module['module_name']); ?></h3>
                                <p><?php echo htmlspecialchars($module['description']); ?></p>
                            </div>
                        </div>
                        <div class="module-actions">
                            <span class="content-count">
                                <?php
                                $count = mysqli_fetch_array(mysqli_query($connect, "SELECT COUNT(*) as cnt FROM course_content WHERE module_id=".$module['id']));
                                echo $count['cnt']; ?> items
                            </span>
                            <i class="fa fa-chevron-down module-toggle-icon"></i>
                        </div>
                    </div>
                    <div class="module-content">
                        <?php
                        $contents = mysqli_query($connect, "SELECT * FROM course_content WHERE module_id=".$module['id']);
                        if(mysqli_num_rows($contents) > 0):
                        ?>
                        <div class="content-list">
                            <?php while($content = mysqli_fetch_array($contents)): ?>
                                <a href="<?php echo htmlspecialchars($content['file_url']); ?>" class="content-item" target="_blank">
                                    <div class="file-icon <?php echo getFileIconClass($content['content_type']); ?>">
                                        <i class="<?php echo getFileIcon($content['content_type']); ?>"></i>
                                    </div>
                                    <div class="content-details">
                                        <h4><?php echo htmlspecialchars($content['content_title']); ?></h4>
                                        <span class="file-type"><?php echo strtoupper($content['content_type']); ?></span>
                                    </div>
                                    <div class="content-actions">
                                        <i class="fa fa-download"></i>
                                    </div>
                                </a>
                            <?php endwhile; ?>
                        </div>
                        <?php else: ?>
                        <p class="no-content">No content in this module yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fa fa-folder-open"></i>
                <h3>No Modules Available</h3>
                <p>Course modules will appear here once added by faculty.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
function getFileIcon($type) {
    $icons = [
        'pdf' => 'fa fa-file-pdf',
        'doc' => 'fa fa-file-word',
        'docx' => 'fa fa-file-word',
        'ppt' => 'fa fa-file-powerpoint',
        'pptx' => 'fa fa-file-powerpoint',
        'xls' => 'fa fa-file-excel',
        'xlsx' => 'fa fa-file-excel',
        'mp4' => 'fa fa-file-video',
        'mp3' => 'fa fa-file-audio',
        'jpg' => 'fa fa-file-image',
        'jpeg' => 'fa fa-file-image',
        'png' => 'fa fa-file-image',
        'gif' => 'fa fa-file-image',
        'zip' => 'fa fa-file-archive',
        'rar' => 'fa fa-file-archive',
        'txt' => 'fa fa-file-alt',
        'link' => 'fa fa-link',
        'video' => 'fa fa-play-circle',
    ];
    return $icons[strtolower($type)] ?? 'fa fa-file';
}

function getFileIconClass($type) {
    $classes = [
        'pdf' => 'pdf',
        'doc' => 'doc',
        'docx' => 'doc',
        'ppt' => 'ppt',
        'pptx' => 'ppt',
        'xls' => 'xls',
        'xlsx' => 'xls',
        'mp4' => 'video',
        'mp3' => 'audio',
        'jpg' => 'image',
        'jpeg' => 'image',
        'png' => 'image',
        'gif' => 'image',
        'zip' => 'archive',
        'rar' => 'archive',
        'txt' => 'text',
        'link' => 'link',
        'video' => 'video',
    ];
    return $classes[strtolower($type)] ?? 'default';
}
?>

<script>
function toggleModule(header) {
    const content = header.nextElementSibling;
    const icon = header.querySelector('.module-toggle-icon');
    content.classList.toggle('active');
    icon.classList.toggle('rotated');
}
</script>

<style>
.course-header {
    margin-bottom: 30px;
}
.course-header h2 {
    color: #2d3748;
    font-size: 1.8rem;
    margin-bottom: 8px;
}
.course-header h2 i {
    color: #1cc88a;
    margin-right: 10px;
}
.course-header p {
    color: #858796;
    margin: 0;
}

.course-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.module-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: box-shadow 0.3s ease;
}
.module-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.12);
}

.module-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    cursor: pointer;
    background: linear-gradient(135deg, #f8f9fc 0%, #fff 100%);
    transition: background 0.3s ease;
}
.module-header:hover {
    background: linear-gradient(135deg, #e8f5e9 0%, #f0f0f0 100%);
}

.module-info {
    display: flex;
    align-items: center;
    gap: 15px;
}
.module-folder-icon {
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
    align-items: center;
    gap: 15px;
}
.content-count {
    background: #e8f5e9;
    color: #1cc88a;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}
.module-toggle-icon {
    color: #858796;
    transition: transform 0.3s ease;
    font-size: 1rem;
}
.module-toggle-icon.rotated {
    transform: rotate(180deg);
}

.module-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease;
    background: #fff;
}
.module-content.active {
    max-height: 1000px;
}

.content-list {
    padding: 15px 25px 25px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.content-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fc;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}
.content-item:hover {
    background: #fff;
    border-color: #1cc88a;
    transform: translateX(5px);
    text-decoration: none;
}

.file-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin-right: 15px;
}
.file-icon i {
    color: #fff;
}

.file-icon.pdf { background: linear-gradient(135deg, #e74a3b, #c0392b); }
.file-icon.doc { background: linear-gradient(135deg, #3498db, #2980b9); }
.file-icon.ppt { background: linear-gradient(135deg, #e67e22, #d35400); }
.file-icon.xls { background: linear-gradient(135deg, #27ae60, #1e8449); }
.file-icon.video { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
.file-icon.audio { background: linear-gradient(135deg, #1abc9c, #16a085); }
.file-icon.image { background: linear-gradient(135deg, #f39c12, #d68910); }
.file-icon.archive { background: linear-gradient(135deg, #34495e, #2c3e50); }
.file-icon.text { background: linear-gradient(135deg, #95a5a6, #7f8c8d); }
.file-icon.link { background: linear-gradient(135deg, #1cc88a, #13855c); }
.file-icon.default { background: linear-gradient(135deg, #858796, #6c757d); }

.content-details {
    flex: 1;
}
.content-details h4 {
    color: #2d3748;
    font-size: 0.95rem;
    margin: 0 0 4px;
}
.file-type {
    font-size: 0.75rem;
    color: #858796;
    background: rgba(0,0,0,0.05);
    padding: 2px 8px;
    border-radius: 4px;
}

.content-actions {
    color: #858796;
    font-size: 1rem;
    transition: color 0.3s ease;
}
.content-item:hover .content-actions {
    color: #1cc88a;
}

.no-content {
    padding: 20px 25px;
    color: #858796;
    font-style: italic;
    text-align: center;
}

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
.empty-state h3 {
    color: #2d3748;
    margin-bottom: 10px;
}
.empty-state p {
    color: #858796;
}

@media (max-width: 768px) {
    .module-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    .module-actions {
        width: 100%;
        justify-content: space-between;
    }
    .content-item {
        flex-wrap: wrap;
    }
}
</style>

</main>

<footer style="background: #fff; padding: 20px 30px; margin-left: var(--sidebar-width); border-top: 1px solid #e3e6f0; transition: margin-left 0.3s ease;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <p style="margin: 0; color: var(--secondary-color); font-size: 0.85rem;">
            This project is made by YUG GUPTA
        </p>
    </div>
</footer>

<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

<style>
@media (max-width: 768px) {
    footer { margin-left: 0 !important; }
}
</style>

</body>
</html>
