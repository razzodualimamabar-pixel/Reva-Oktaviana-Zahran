<?php
/**
 * File Organizer - Merapikan struktur file proyek
 */

class FileOrganizer {
    private $baseDir;
    
    public function __construct($baseDir) {
        $this->baseDir = $baseDir;
    }
    
    public function createDirectoryStructure() {
        $directories = [
            'includes',      // File include/require
            'utils',         // Utility functions
            'admin/pages',   // Halaman admin
            'siswa/pages',   // Halaman siswa
            'guru/pages',    // Halaman guru
            'assets/css',    // CSS files
            'assets/js',     // JavaScript files
            'assets/images', // Image assets
            'setup',         // Setup files
            'debug',         // Debug files
            'docs'           // Documentation
        ];
        
        foreach ($directories as $dir) {
            $fullPath = $this->baseDir . '/' . $dir;
            if (!is_dir($fullPath)) {
                mkdir($fullPath, 0755, true);
                echo "✓ Created directory: $dir<br>";
            }
        }
    }
    
    public function getFileCategories() {
        return [
            'admin_files' => [
                'admin_articles.php' => 'admin/pages/',
                'admin_categories.php' => 'admin/pages/',
                'admin_reports.php' => 'admin/pages/',
                'admin_users.php' => 'admin/pages/',
                'admin_panel.php' => 'admin/',
                'admin.php' => 'admin/'
            ],
            'siswa_files' => [
                'siswa_articles.php' => 'siswa/pages/',
                'siswa_create.php' => 'siswa/pages/',
                'siswa_edit.php' => 'siswa/pages/',
                'siswa_panel.php' => 'siswa/',
                'siswa.php' => 'siswa/'
            ],
            'guru_files' => [
                'guru_articles.php' => 'guru/pages/',
                'guru_create.php' => 'guru/pages/',
                'guru_moderate.php' => 'guru/pages/',
                'guru_panel.php' => 'guru/',
                'guru.php' => 'guru/'
            ],
            'setup_files' => [
                'setup.php' => 'setup/',
                'fix_admin_pages.php' => 'setup/', // Akan dihapus setelah dipindah
                'fix_database.php' => 'setup/',
                'update_database_structure.php' => 'setup/',
                'update_users_table.php' => 'setup/',
                'update_comments_table.php' => 'setup/'
            ],
            'debug_files' => [
                'debug.php' => 'debug/',
                'debug_admin.php' => 'debug/',
                'debug_images.php' => 'debug/',
                'debug_login.php' => 'debug/',
                'debug_upload.php' => 'debug/',
                'test_admin_simple.php' => 'debug/',
                'test_comment.php' => 'debug/',
                'test_db.php' => 'debug/',
                'test_upload.php' => 'debug/',
                'simple_test.php' => 'debug/',
                'quick_check.php' => 'debug/',
                'system_info.php' => 'debug/'
            ],
            'utility_files' => [
                'comment_handler.php' => 'utils/',
                'like_handler.php' => 'utils/',
                'get_dashboard_url.php' => 'utils/',
                'check_role_restriction.php' => 'utils/',
                'check_articles.php' => 'utils/',
                'check_upload_issue.php' => 'utils/'
            ],
            'fix_files' => [
                'fix_all_images.php' => 'utils/',
                'fix_articles_table.php' => 'utils/',
                'fix_comments.php' => 'utils/',
                'fix_comments_simple.php' => 'utils/',
                'fix_images.php' => 'utils/',
                'fix_images_now.php' => 'utils/',
                'clean_images.php' => 'utils/',
                'reset_images.php' => 'utils/',
                'reset_article_images.php' => 'utils/'
            ],
            'sample_data_files' => [
                'add_default_images.php' => 'setup/',
                'add_sample_images.php' => 'setup/',
                'insert_sample_articles.php' => 'setup/',
                'create_test_user.php' => 'setup/'
            ],
            'docs' => [
                '*.md' => 'docs/'
            ]
        ];
    }
    
    public function showReorganizationPlan() {
        echo "<h2>📋 Rencana Reorganisasi File</h2>";
        
        $categories = $this->getFileCategories();
        
        foreach ($categories as $categoryName => $files) {
            echo "<h3>" . ucfirst(str_replace('_', ' ', $categoryName)) . "</h3>";
            echo "<ul>";
            foreach ($files as $file => $destination) {
                if ($file === '*.md') {
                    echo "<li>Semua file .md → $destination</li>";
                } else {
                    echo "<li>$file → $destination</li>";
                }
            }
            echo "</ul>";
        }
        
        echo "<h3>Files to Keep in Root</h3>";
        $keepInRoot = [
            'index.php', 'welcome.php', 'config.php', 'style.css',
            'auth_login.php', 'register.php', 'logout.php',
            'dashboard.php', 'dashboard_user.php',
            'articles.php', 'article.php', 'article_public.php',
            'categories.php', 'search.php', 'read.php',
            'create_article.php', 'my_articles.php',
            'moderation.php', 'reports.php'
        ];
        
        echo "<ul>";
        foreach ($keepInRoot as $file) {
            echo "<li>$file (tetap di root)</li>";
        }
        echo "</ul>";
    }
    
    public function getObsoleteFiles() {
        return [
            'fix_admin_pages.php', // Sudah digabung ke database_setup.php
            'admin_articles_simple.php', // Duplikat
            'admin_categories_simple.php', // Duplikat
            'admin_reports_simple.php', // Duplikat
            'setup_comments.php', // Sudah ada di database_setup.php
            'setup_likes.php' // Sudah ada di database_setup.php
        ];
    }
    
    public function showCleanupPlan() {
        echo "<h2>🧹 File yang Akan Dihapus (Obsolete)</h2>";
        
        $obsoleteFiles = $this->getObsoleteFiles();
        echo "<ul>";
        foreach ($obsoleteFiles as $file) {
            echo "<li>$file</li>";
        }
        echo "</ul>";
        
        echo "<p><strong>Alasan:</strong></p>";
        echo "<ul>";
        echo "<li>fix_admin_pages.php → Sudah digabung ke setup/database_setup.php</li>";
        echo "<li>*_simple.php → Duplikat dari file utama</li>";
        echo "<li>setup_*.php → Sudah terintegrasi di database_setup.php</li>";
        echo "</ul>";
    }
}

// Jalankan jika diakses langsung
if (basename($_SERVER['PHP_SELF']) == 'file_organizer.php') {
    $organizer = new FileOrganizer('/Applications/XAMPP/xamppfiles/htdocs/revaujikom');
    
    echo "<h1>🗂️ File Organization Plan</h1>";
    
    $organizer->createDirectoryStructure();
    echo "<br>";
    
    $organizer->showReorganizationPlan();
    echo "<br>";
    
    $organizer->showCleanupPlan();
    
    echo "<div style='background: #f0f9ff; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>📝 Langkah Selanjutnya:</h3>";
    echo "<ol>";
    echo "<li>Review rencana reorganisasi di atas</li>";
    echo "<li>Backup proyek sebelum melakukan perubahan</li>";
    echo "<li>Jalankan script reorganisasi</li>";
    echo "<li>Update path di file yang menggunakan include/require</li>";
    echo "<li>Test semua fungsi setelah reorganisasi</li>";
    echo "</ol>";
    echo "</div>";
}
?>