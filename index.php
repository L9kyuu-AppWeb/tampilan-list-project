<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laragon Projects - Enhanced</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrojFfKjJ/l7JtLzPqG6E7i/K2wS6w+05+0FfF/YQ6tG9+w/x8fJ5A7oB5eQ6g2iQ8P9A0dF/l9Y6tO6w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Custom scrollbar for webkit browsers */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>

<?php
// Handle PHP Info request via AJAX
if (isset($_GET['phpinfo']) && $_GET['phpinfo'] == '1') {
    ob_start();
    phpinfo();
    $phpinfo = ob_get_clean();
    
    // Extract only the body content and style it
    preg_match('/<body>(.*?)<\/body>/s', $phpinfo, $matches);
    if (isset($matches[1])) {
        echo '<style>
            .phpinfo table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            .phpinfo th, .phpinfo td { padding: 12px; text-align: left; border: 1px solid #ddd; }
            .phpinfo th { background: #f3f4f6; font-weight: 600; }
            .phpinfo tr:nth-child(even) { background: #f9fafb; }
            .phpinfo h2 { color: #1f2937; font-size: 1.5rem; font-weight: bold; margin: 30px 0 15px 0; border-bottom: 2px solid #3b82f6; padding-bottom: 10px; }
            .phpinfo .center { text-align: center; }
        </style>';
        echo '<div class="phpinfo">' . $matches[1] . '</div>';
    }
    exit; // Stop here for AJAX request
}

// Handle folder opening request
if (isset($_POST['open_folder'])) {
    $folder_path = $_POST['open_folder'];
    if (is_dir($folder_path)) {
        // Windows command to open folder
        $command = 'explorer "' . str_replace('/', '\\', $folder_path) . '"';
        pclose(popen("start /B " . $command, "r"));
    }
}
?>

<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-purple-50 font-sans antialiased min-h-screen">

    <div class="container mx-auto p-4 sm:p-8 pt-6 sm:pt-12">
        <!-- Header Card -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 shadow-2xl rounded-2xl p-6 mb-8 text-white">
            <div class="flex items-center justify-between mb-4">
                <h1 class="text-3xl sm:text-4xl font-extrabold flex items-center">
                    <i class="fas fa-server mr-3"></i>
                    Laragon Dashboard
                </h1>
                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2">
                    <i class="fas fa-circle text-green-400 animate-pulse mr-2"></i>
                    <span class="font-semibold">Online</span>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                    <p class="text-sm opacity-80 mb-1">Server Software</p>
                    <p class="font-bold text-lg"><?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                    <p class="text-sm opacity-80 mb-1">PHP Version</p>
                    <p class="font-bold text-lg"><?php echo phpversion(); ?></p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4">
                    <button onclick="showPhpInfo()" class="text-sm opacity-80 hover:opacity-100 transition-opacity flex items-center justify-center h-full cursor-pointer w-full">
                        <i class="fas fa-info-circle mr-2"></i>
                        View phpinfo()
                    </button>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="max-w-3xl mx-auto mb-8">
            <div class="relative">
                <input type="text" id="searchInput" placeholder="Search projects..." 
                       class="w-full px-6 py-4 pl-14 text-lg rounded-2xl border-2 border-gray-200 focus:border-blue-500 focus:outline-none shadow-lg transition-all duration-300">
                <i class="fas fa-search absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
            </div>
        </div>

        <h2 class="text-3xl sm:text-4xl font-extrabold text-center text-gray-800 mb-8">
            <i class="fas fa-folder-open mr-3 text-blue-600"></i>
            My Projects
        </h2>
        
        <div class="max-w-4xl mx-auto" id="projectsContainer">
            <?php
            $directory = 'D:\Server\laragon-8.0.1\www';
            if (is_dir($directory)) {
                $projects = array_diff(scandir($directory), ['.', '..']);
                if (empty($projects)) {
                    echo '<div class="text-center py-20">';
                    echo '<i class="fas fa-folder-open text-gray-300 text-8xl mb-6"></i>';
                    echo '<p class="text-gray-600 text-xl">No projects found. Start creating something amazing!</p>';
                    echo '</div>';
                } else {
                    $project_count = 0;
                    foreach ($projects as $project) {
                        if (is_dir($directory . DIRECTORY_SEPARATOR . $project)) {
                            $project_count++;
                            $project_url = 'http://localhost/' . $project;
                            $project_path = $directory . DIRECTORY_SEPARATOR . $project;
                            $poster_text = strtoupper(substr($project, 0, 2));
                            
                            // Random gradient colors for each project
                            $gradients = [
                                'from-blue-500 to-cyan-500',
                                'from-purple-500 to-pink-500',
                                'from-green-500 to-teal-500',
                                'from-orange-500 to-red-500',
                                'from-indigo-500 to-purple-500',
                                'from-yellow-500 to-orange-500'
                            ];
                            $gradient = $gradients[array_rand($gradients)];

                            echo '<div class="project-card bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden mb-6 transition-all duration-300 transform hover:-translate-y-1 border border-gray-100" data-project-name="' . strtolower($project) . '">';
                            echo '<div class="flex flex-col sm:flex-row">';
                            
                            // Poster
                            echo '<div class="flex-shrink-0 w-full sm:w-32 h-32 sm:h-auto bg-gradient-to-br ' . $gradient . ' flex items-center justify-center">';
                            echo '<span class="text-white font-bold text-4xl">' . htmlspecialchars($poster_text) . '</span>';
                            echo '</div>';

                            // Project Info
                            echo '<div class="flex-grow p-6">';
                            echo '<h3 class="text-2xl font-bold text-gray-800 mb-2 capitalize flex items-center">';
                            echo '<i class="fas fa-cube mr-2 text-blue-600"></i>';
                            echo str_replace('-', ' ', $project);
                            echo '</h3>';
                            echo '<p class="text-sm text-gray-500 mb-4 flex items-center">';
                            echo '<i class="fas fa-folder mr-2"></i>';
                            echo '<span class="truncate">' . htmlspecialchars($project_path) . '</span>';
                            echo '</p>';

                            // Action Buttons
                            echo '<div class="flex flex-wrap gap-3">';
                            
                            // Open Project Button
                            echo '<a href="' . $project_url . '" target="_blank" class="flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl font-medium hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg">';
                            echo '<i class="fas fa-external-link-alt mr-2"></i> Open Project';
                            echo '</a>';
                            
                            // Open Folder Button
                            echo '<button onclick="openFolder(\'' . addslashes($project_path) . '\')" class="flex items-center px-5 py-2.5 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-xl font-medium hover:from-purple-700 hover:to-purple-800 transition-all duration-200 shadow-md hover:shadow-lg">';
                            echo '<i class="fas fa-folder-open mr-2"></i> Open Folder';
                            echo '</button>';
                            
                            // Copy URL Button
                            echo '<button onclick="copyUrl(\'' . $project_url . '\')" class="flex items-center px-5 py-2.5 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-all duration-200 shadow-md hover:shadow-lg">';
                            echo '<i class="fas fa-copy mr-2"></i> Copy URL';
                            echo '</button>';
                            
                            echo '</div>'; // End buttons
                            echo '</div>'; // End project info
                            echo '</div>'; // End flex container
                            echo '</div>'; // End project card
                        }
                    }
                    
                    // Projects count
                    echo '<div class="text-center mt-8 text-gray-600">';
                    echo '<i class="fas fa-info-circle mr-2"></i>';
                    echo 'Total Projects: <span class="font-bold text-blue-600">' . $project_count . '</span>';
                    echo '</div>';
                }
            } else {
                echo '<div class="bg-red-50 border-2 border-red-200 rounded-2xl p-8 text-center">';
                echo '<i class="fas fa-exclamation-triangle text-red-500 text-6xl mb-4"></i>';
                echo '<p class="text-red-700 text-xl font-semibold mb-2">Directory Not Found!</p>';
                echo '<p class="text-red-600">Please check the path: <strong>' . htmlspecialchars($directory) . '</strong></p>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <!-- Modal PHP Info -->
    <div id="phpInfoModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full max-h-[90vh] overflow-hidden flex flex-col">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 flex items-center justify-between">
                <h2 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-info-circle mr-3"></i>
                    PHP Information
                </h2>
                <button onclick="closePhpInfo()" class="text-white hover:bg-white/20 rounded-full p-2 transition-all duration-200">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <!-- Modal Content -->
            <div class="flex-1 overflow-auto p-6" id="phpInfoContent">
                <div class="text-center py-10">
                    <i class="fas fa-spinner fa-spin text-blue-600 text-4xl mb-4"></i>
                    <p class="text-gray-600">Loading PHP Info...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Show PHP Info Modal
        function showPhpInfo() {
            const modal = document.getElementById('phpInfoModal');
            modal.classList.remove('hidden');
            
            // Fetch PHP info
            fetch('?phpinfo=1')
                .then(response => response.text())
                .then(data => {
                    document.getElementById('phpInfoContent').innerHTML = data;
                })
                .catch(error => {
                    document.getElementById('phpInfoContent').innerHTML = 
                        '<div class="text-center text-red-600"><i class="fas fa-exclamation-triangle text-4xl mb-4"></i><p>Failed to load PHP Info</p></div>';
                });
        }

        // Close PHP Info Modal
        function closePhpInfo() {
            document.getElementById('phpInfoModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.getElementById('phpInfoModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePhpInfo();
            }
        });

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const projectCards = document.querySelectorAll('.project-card');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            projectCards.forEach(card => {
                const projectName = card.getAttribute('data-project-name');
                if (projectName.includes(searchTerm)) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.3s';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Open folder in Windows Explorer
        function openFolder(path) {
            // Create a temporary form to POST the folder path
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'open_folder';
            input.value = path;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }

        // Copy URL to clipboard
        function copyUrl(url) {
            navigator.clipboard.writeText(url).then(() => {
                // Show notification
                const notification = document.createElement('div');
                notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 flex items-center';
                notification.innerHTML = '<i class="fas fa-check-circle mr-2"></i> URL copied to clipboard!';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'fadeOut 0.3s';
                    setTimeout(() => notification.remove(), 300);
                }, 2000);
            }).catch(err => {
                alert('Failed to copy URL: ' + err);
            });
        }

        // Add fade in animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>

</body>

</html>